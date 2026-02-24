<?php
include_once 'includes/conexion.php';
include_once 'includes/user_session.php';
include_once 'includes/user.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
    $puesto_u = $user->getPuesto();
    $marca_u  = $user->getMarca();
} else {
    header("Location: index.php");
    exit();
}

$modulos = [];
$asistencia_activa = false;

try {
    // 1. Validar Asistencia del día
    $checkAsis = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
    $checkAsis->execute([$u_actual, date("Y-m-d")]);
    $asistencia_activa = $checkAsis->fetch(PDO::FETCH_ASSOC);

    // 2. Consultar módulos con el nombre correcto de la tabla
    $sqlModulos = $pdo->prepare("SELECT * FROM reportes_marca_perfil WHERE puesto = ? AND marca = ? ORDER BY id ASC");
    $sqlModulos->execute([$puesto_u, $marca_u]);
    $modulos = $sqlModulos->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_db = "Error: " . $e->getMessage();
}

// Función para asignar Iconos y Colores según el nombre del reporte
function getEstilo($nombre) {
    $n = strtoupper($nombre);
    if (strpos($n, 'ASISTENCIA') !== false) return ['i' => 'assignment_ind', 'c' => 'red darken-1'];
    if (strpos($n, 'INVENTARIO') !== false) return ['i' => 'inventory_2', 'c' => 'cyan darken-1'];
    if (strpos($n, 'PRECIO') !== false)     return ['i' => 'monetization_on', 'c' => 'green darken-1'];
    if (strpos($n, 'PROMOCION') !== false)  return ['i' => 'loyalty', 'c' => 'purple darken-1'];
    if (strpos($n, 'EXHIBICION') !== false) return ['i' => 'stars', 'c' => 'pink darken-2'];
    if (strpos($n, 'SOS') !== false)        return ['i' => 'equalizer', 'c' => 'orange darken-2'];
    if (strpos($n, 'AGOTADO') !== false)    return ['i' => 'shopping_cart', 'c' => 'deep-orange darken-1'];
    if (strpos($n, 'COMPETENCIA') !== false) return ['i' => 'visibility', 'c' => 'brown darken-2'];
    if (strpos($n, 'ANAQUEL') !== false)    return ['i' => 'photo_camera', 'c' => 'indigo darken-2'];
    if (strpos($n, 'CONSULTA') !== false || strpos($n, 'DASH') !== false) return ['i' => 'dashboard', 'c' => 'teal darken-2'];
    if (strpos($n, 'EXHIBICION') !== false) return ['i' => 'stars', 'c' => 'pink darken-2'];
    
    return ['i' => 'insert_drive_file', 'c' => 'blue-grey darken-2'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; padding: 20px; }
        .card-mod { 
            height: 120px; border-radius: 15px; display: flex; flex-direction: column; 
            justify-content: center; align-items: center; color: white; transition: 0.3s; 
            text-decoration: none; text-align: center;
        }
        .card-mod:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card-mod i { font-size: 35px; margin-bottom: 8px; }
        .card-mod span { font-size: 0.75rem; font-weight: bold; text-transform: uppercase; padding: 0 10px; }
        .locked { opacity: 0.3; filter: grayscale(1); pointer-events: none; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="width: 100%;">
        <div class="row" style="margin-top: 20px;">
            <div class="col s12">
                <h5 class="bold">Hola, <?php echo $user->getNombre(); ?></h5>
                <?php if(isset($error_db)) echo "<p class='red-text'>$error_db</p>"; ?>
            </div>
        </div>

        <div class="menu-grid">
            <?php foreach ($modulos as $mod): 
                $estilo = getEstilo($mod['nombre_reporte']);
                $es_asis = (strpos(strtoupper($mod['nombre_reporte']), 'ASISTENCIA') !== false);
                // Bloquea si no hay asistencia abierta, excepto el botón de asistencia
                //$bloqueo = (!$asistencia_activa && !$es_asis) ? 'locked' : '';
            ?>
                <a href="<?php echo $mod['nombre_php']; ?>" class="card-mod <?php echo $estilo['c']; ?> <?php echo $bloqueo; ?> z-depth-1">
                    <i class="material-icons"><?php echo $estilo['i']; ?></i>
                    <span><?php echo $mod['nombre_reporte']; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>