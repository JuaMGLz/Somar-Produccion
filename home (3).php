<?php
// 1. Configuración de Entorno y Horario CDMX
date_default_timezone_set('America/Mexico_City');
ini_set('display_errors', 0); 

include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

$user->setUser($userSession->getCurrentUser());
$u_actual = $user->getUser();
$puesto_actual = strtolower($user->getPuesto()); // Convertimos a minúsculas para validar fácil
$hoy = date("Y-m-d");

// --- NUEVA LÓGICA: ¿El puesto requiere asistencia? ---
$requiereAsistencia = in_array($puesto_actual, ['promotor', 'supervisor']);

try {
    $pdo->exec("SET time_zone = '-06:00';");

    // 2. CONSULTA DE ASISTENCIA ACTIVA
    $sqlAsis = "SELECT tienda, fecha, hora_llegada FROM asistencia 
                WHERE username = ? 
                AND fecha = ? 
                AND activo = 1 
                ORDER BY id DESC LIMIT 1";
                
    $stmtAsis = $pdo->prepare($sqlAsis);
    $stmtAsis->execute([$u_actual, $hoy]);
    $asistenciaActiva = $stmtAsis->fetch(PDO::FETCH_ASSOC);

    // Ajuste para perfiles administrativos: Si no requiere asistencia, forzamos el "Activa"
    if(!$requiereAsistencia){
        $asistenciaActiva = [
            'tienda' => 'MODO ADMINISTRATIVO',
            'fecha' => $hoy,
            'hora_llegada' => date("H:i:s")
        ];
    }

    $nombre_tienda = "SIN TIENDA ACTIVA";
    $hora_entrada_display = "--:--";
    $inicio_iso = ""; 

    if($asistenciaActiva){
        $nombre_tienda = $asistenciaActiva['tienda'];
        $hora_entrada_display = date("h:i A", strtotime($asistenciaActiva['hora_llegada']));
        $inicio_iso = $asistenciaActiva['fecha'] . "T" . $asistenciaActiva['hora_llegada'];
    }

    // 3. Módulos por puesto
    $sqlMod = "SELECT nombre_reporte, nombre_php FROM reportes_marca_perfil WHERE puesto = ? ORDER BY nombre_reporte ASC";
    $stmtMod = $pdo->prepare($sqlMod);
    $stmtMod->execute([$user->getPuesto()]); // Usamos el puesto original de la sesión
    $modulos = $stmtMod->fetchAll(PDO::FETCH_ASSOC);

    $url_asistencia = "reporte_asistencia.php"; 
    foreach ($modulos as $m) {
        if (strpos(strtoupper($m['nombre_reporte']), 'ASISTENCIA') !== false) {
            $url_asistencia = $m['nombre_php'];
            break; 
        }
    }

} catch (PDOException $e) {
    die("Error técnico: " . $e->getMessage());
}

function getEstilo($nombre) {
    $n = strtoupper($nombre);
    if (strpos($n, 'RECEPCION') !== false)  return ['i' => 'inventory_2', 'c' => 'purple darken-4'];
    if (strpos($n, 'CANJE') !== false)      return ['i' => 'card_giftcard', 'c' => 'deep-orange darken-4'];
    if (strpos($n, 'VENTA') !== false)      return ['i' => 'point_of_sale', 'c' => 'teal darken-4'];
    if (strpos($n, 'COMO VOY') !== false)   return ['i' => 'trending_up', 'c' => 'blue-grey darken-3'];
    if (strpos($n, 'ANAQUEL') !== false)    return ['i' => 'camera_roll', 'c' => 'indigo darken-4'];
    if (strpos($n, 'MIXEO') !== false)      return ['i' => 'blender', 'c' => 'deep-purple darken-4'];
    if (strpos($n, 'ROLL BACK') !== false)  return ['i' => 'replay', 'c' => 'orange darken-4'];
    if (strpos($n, 'INVENTARIO') !== false) return ['i' => 'fact_check', 'c' => 'teal darken-2'];
    if (strpos($n, 'EXHIBICION') !== false) return ['i' => 'stars', 'c' => 'blue darken-4'];
    return ['i' => 'assignment', 'c' => 'grey darken-3'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .card-modulo { border-radius: 15px; border: none; transition: 0.3s; }
        .card-modulo:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
        .icon-bg { padding: 25px; border-radius: 15px 15px 0 0; display: flex; justify-content: center; }
        .status-card { border-radius: 15px; margin-bottom: 25px; border: none; }
        .timer-val { font-family: 'Courier New', Courier, monospace; font-weight: bold; font-size: 1.5rem; letter-spacing: 1px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12">
                <?php if($asistenciaActiva && ($requiereAsistencia || $puesto_actual != 'promotor')): ?>
                    <div class="card horizontal status-card blue-grey darken-4 white-text z-depth-3">
                        <div class="card-image <?php echo ($requiereAsistencia) ? 'blue darken-4' : 'teal darken-4'; ?> center-align" style="display: flex; align-items: center; padding: 0 20px;">
                            <i class="material-icons medium"><?php echo ($requiereAsistencia) ? 'storefront' : 'admin_panel_settings'; ?></i>
                        </div>
                        <div class="card-stacked">
                            <div class="card-content">
                                <span class="blue-text text-lighten-4" style="font-size: 0.7rem; text-transform: uppercase;">Sesión Activa:</span>
                                <h6 style="margin: 0; font-weight: bold;"><?php echo htmlspecialchars($nombre_tienda); ?></h6>
                                
                                <div style="margin-top: 10px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                                    <?php if($requiereAsistencia): ?>
                                    <div style="display: flex; align-items: center;">
                                        <i class="material-icons tiny blue-text" style="margin-right: 5px;">login</i> 
                                        <span style="font-size: 0.85rem;">Entrada: <b><?php echo $hora_entrada_display; ?></b></span>
                                    </div>
                                    <div style="display: flex; align-items: center;">
                                        <i class="material-icons tiny orange-text" style="margin-right: 5px;">timer</i> 
                                        <span id="cronometro" class="timer-val">00:00:00</span>
                                    </div>
                                    <?php else: ?>
                                    <span class="teal-text text-lighten-3">Perfil Administrativo - Acceso Total</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif($requiereAsistencia && !$asistenciaActiva): ?>
                    <div class="card-panel red darken-4 white-text center status-card z-depth-2">
                        <i class="material-icons medium">location_off</i>
                        <h5>SIN TIENDA ACTIVA</h5>
                        <p>No has registrado entrada el día de hoy.</p>
                        <a href="<?php echo $url_asistencia; ?>" class="btn white black-text waves-effect border-radius-30" style="font-weight: bold;">HACER CHECK-IN</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <?php foreach($modulos as $m): 
                $estilo = getEstilo($m['nombre_reporte']);
                // Bloqueo solo aplica si el puesto requiere asistencia y no la tiene
                $estaBloqueado = ($requiereAsistencia && !$asistenciaActiva);
                $inlineStyle = ($estaBloqueado) ? 'opacity: 0.3; pointer-events: none;' : '';
            ?>
                <div class="col s6 m4">
                    <a href="<?php echo $m['nombre_php']; ?>" style="<?php echo $inlineStyle; ?>">
                        <div class="card card-modulo z-depth-1">
                            <div class="icon-bg <?php echo $estilo['c']; ?>">
                                <i class="material-icons white-text medium"><?php echo $estilo['i']; ?></i>
                            </div>
                            <div class="card-content center" style="padding: 12px;">
                                <span class="grey-text text-darken-4" style="font-size: 0.75rem; font-weight: bold; text-transform: uppercase;">
                                    <?php echo htmlspecialchars($m['nombre_reporte']); ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>

    <script>
        <?php if($asistenciaActiva && $requiereAsistencia): ?>
        function actualizarReloj() {
            const horaEntrada = new Date("<?php echo $inicio_iso; ?>");
            const ahora = new Date();
            let diff = ahora - horaEntrada;
            if (diff < 0) diff = 0;

            let totalSegundos = Math.floor(diff / 1000);
            let horas = Math.floor(totalSegundos / 3600);
            let minutos = Math.floor((totalSegundos % 3600) / 60);
            let segundos = totalSegundos % 60;

            const display = 
                (horas < 10 ? "0" + horas : horas) + ":" + 
                (minutos < 10 ? "0" + minutos : minutos) + ":" + 
                (segundos < 10 ? "0" + segundos : segundos);
            
            const el = document.getElementById("cronometro");
            if(el) el.innerText = display;
        }
        setInterval(actualizarReloj, 1000);
        actualizarReloj();
        <?php endif; ?>
    </script>
</body>
</html>