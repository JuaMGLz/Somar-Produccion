<?php
require_once '../config/conexion.php';          // <-- Ruta con ../ porque estás en vistas/
require_once '../core/user_session.php';
require_once '../core/user.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
    $puesto_u = $user->getPuesto();
    $marca_u  = $user->getMarca();
} else {
    header("Location: ../index.php");  // <-- Redirige al login (raíz)
    exit();
}

$modulos = [];
$asistencia_activa = false;
$bloqueo = ""; 

try {
    $checkAsis = $pdo->prepare("SELECT * FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
    $checkAsis->execute([$u_actual, date("Y-m-d")]);
    $asistencia_activa = $checkAsis->fetch(PDO::FETCH_ASSOC);

    $sqlModulos = $pdo->prepare("SELECT * FROM reportes_marca_perfil WHERE puesto = ? AND marca = ? ORDER BY id ASC");
    $sqlModulos->execute([$puesto_u, $marca_u]);
    $modulos = $sqlModulos->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_db = "Error de base de datos: " . $e->getMessage();
}

function getEstilo($nombre) {
    $n = strtoupper($nombre);
    if (strpos($n, 'USUARIO') !== false)    return ['i' => 'manage_accounts', 'c' => 'blue darken-4'];
    if (strpos($n, 'TIENDA') !== false)     return ['i' => 'storefront', 'c' => 'orange darken-4'];
    if (strpos($n, 'PRODUCTO') !== false)   return ['i' => 'inventory', 'c' => 'teal darken-2'];
    if (strpos($n, 'SOPORTE') !== false)    return ['i' => 'contact_support', 'c' => 'green darken-2'];
    if (strpos($n, 'VELOCIDAD') !== false)  return ['i' => 'speed', 'c' => 'deep-purple darken-1'];
    if (strpos($n, 'ASISTENCIA') !== false) return ['i' => 'assignment_ind', 'c' => 'red darken-1'];
    if (strpos($n, 'INVENTARIO') !== false) return ['i' => 'inventory_2', 'c' => 'cyan darken-1'];
    if (strpos($n, 'PRECIO') !== false)      return ['i' => 'monetization_on', 'c' => 'green darken-1'];
    if (strpos($n, 'PROMOCION') !== false)  return ['i' => 'loyalty', 'c' => 'purple darken-1'];
    if (strpos($n, 'EXHIBICION') !== false) return ['i' => 'stars', 'c' => 'pink darken-2'];
    if (strpos($n, 'SOS') !== false)         return ['i' => 'equalizer', 'c' => 'orange darken-2'];
    if (strpos($n, 'AGOTADO') !== false)    return ['i' => 'shopping_cart', 'c' => 'deep-orange darken-1'];
    if (strpos($n, 'COMPETENCIA') !== false) return ['i' => 'visibility', 'c' => 'brown darken-2'];
    if (strpos($n, 'ANAQUEL') !== false)    return ['i' => 'photo_camera', 'c' => 'indigo darken-2'];
    if (strpos($n, 'CONSULTA') !== false || strpos($n, 'DASH') !== false) return ['i' => 'dashboard', 'c' => 'teal darken-2'];
    return ['i' => 'insert_drive_file', 'c' => 'blue-grey darken-2'];
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <?php include("../includes/head-content.php"); ?>
    <style>
        /* RESET CRÍTICO PARA ELIMINAR ESPACIO SUPERIOR */
        html, body { 
            margin: 0 !important; 
            padding: 0 !important; 
            top: 0 !important; 
        }
        
        header, .navbar-fixed {
            margin: 0 !important;
            padding: 0 !important;
            top: 0 !important;
        }

        body { font-family: 'Montserrat', sans-serif; }

        /* Ajuste de Grid */
        .menu-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); 
            gap: 15px; 
            padding: 20px; 
        }

        .card-mod { 
            height: 130px; 
            border-radius: 20px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            color: white; 
            transition: 0.3s; 
            text-decoration: none; 
            text-align: center;
        }

        .card-mod:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card-mod i { font-size: 40px; margin-bottom: 10px; }
        .card-mod span { font-size: 0.8rem; font-weight: bold; text-transform: uppercase; padding: 0 10px; line-height: 1.2; }
        .locked { opacity: 0.3; filter: grayscale(1); pointer-events: none; cursor: not-allowed; }
        .bold { font-weight: 700; }
        
        /* Ajuste del contenedor principal para que no empuje hacia abajo */
        .main-content { margin-top: 10px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("../includes/navigation.php"); ?>

    <main class="container main-content" style="width: 100%;">
        <div class="row" style="margin-bottom: 0;">
            <div class="col s12">
                <h5 class="bold">Hola, <?php echo $user->getNombre(); ?></h5>
                <p class="grey-text" style="margin-top: -5px;">Puesto: <?php echo $puesto_u; ?> | Marca: <?php echo $marca_u; ?></p>
                <?php if(isset($error_db)) echo "<p class='red-text'>$error_db</p>"; ?>
            </div>
        </div>

        <div class="menu-grid">
            <?php foreach ($modulos as $mod): 
                $estilo = getEstilo($mod['nombre_reporte']);
                $es_externo = (strpos($mod['nombre_php'], 'http') === 0);
                $target = $es_externo ? 'target="_blank"' : '';
                
                // Lógica de bloqueo (Descomenta si la necesitas)
                // $es_asis = (strpos(strtoupper($mod['nombre_reporte']), 'ASISTENCIA') !== false);
                // $es_control = ($puesto_u == 'Control'); 
                // $bloqueo = (!$asistencia_activa && !$es_asis && !$es_control) ? 'locked' : '';
            ?>
                <a href="<?php 
                    if ($es_externo) {
                        echo $mod['nombre_php'];
                    } else {
                        $path = ltrim($mod['nombre_php'], '/');
                        $base = basename($path);
                        $map = [
                            'asistencia.php' => '/Somar/vistas/campo/asistencia.php',
                            'salida.php' => '/Somar/vistas/campo/salida.php',
                            'reporte_ventas.php' => '/Somar/vistas/campo/reporte_ventas.php',
                            'ventas.php' => '/Somar/vistas/campo/ventas.php',
                            'reporte_exhibiciones.php' => '/Somar/vistas/campo/reporte_exhibiciones.php',
                            'exhibiciones.php' => '/Somar/vistas/campo/exhibiciones.php',
                            'inventarios.php' => '/Somar/vistas/campo/inventarios.php',
                            'competencia.php' => '/Somar/vistas/campo/competencia.php',
                            'como_voy.php' => '/Somar/vistas/consultas/como_voy.php'
                        ];
                        echo $map[$base] ?? ('/Somar/' . $path);
                    }
                ?>" 
                   <?php echo $target; ?> 
                   class="card-mod <?php echo $estilo['c']; ?> <?php echo $bloqueo; ?> z-depth-1">
                    <i class="material-icons"><?php echo $estilo['i']; ?></i>
                    <span><?php echo $mod['nombre_reporte']; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include("../includes/footer.php"); ?>
</body>
</html>
