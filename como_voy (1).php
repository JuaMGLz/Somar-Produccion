<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());

$u_actual = $user->getUser();
$mes_actual = date('m');
$anio_actual = date('Y');
$objetivo_mensual = 18000;

try {
    // 1. Obtener el acumulado total del mes para el usuario
    $qTotal = $pdo->prepare("SELECT SUM(monto_venta_marca) as total_mes FROM reporte_ventas 
                             WHERE username = ? AND MONTH(fecha) = ? AND YEAR(fecha) = ?");
    $qTotal->execute([$u_actual, $mes_actual, $anio_actual]);
    $resTotal = $qTotal->fetch(PDO::FETCH_ASSOC);
    $total_acumulado = $resTotal['total_mes'] ?? 0;

    // 2. Obtener el detalle por tienda del mes actual
    $qTiendas = $pdo->prepare("SELECT tienda, SUM(monto_venta_marca) as venta_tienda, COUNT(id) as tickets 
                               FROM reporte_ventas 
                               WHERE username = ? AND MONTH(fecha) = ? AND YEAR(fecha) = ?
                               GROUP BY tienda ORDER BY venta_tienda DESC");
    $qTiendas->execute([$u_actual, $mes_actual, $anio_actual]);
    $detalle_tiendas = $qTiendas->fetchAll(PDO::FETCH_ASSOC);

    // Cálculos de avance
    $porcentaje_avance = ($total_acumulado / $objetivo_mensual) * 100;
    $faltante = $objetivo_mensual - $total_acumulado;
    if($faltante < 0) $faltante = 0;

} catch (PDOException $e) {
    die("Error en consulta: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .progress { height: 25px; border-radius: 15px; background-color: #cfd8dc; }
        .progress .determinate { border-radius: 15px; transition: width 1s; }
        .stat-card { padding: 15px; border-radius: 15px; color: white; margin-bottom: 10px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="width: 95%; margin-top:20px;">
        <h4 class="blue-text text-darken-4">Mi Progreso: <?php echo date('F'); ?></h4>
        
        <div class="row">
            <div class="col s12 m6">
                <div class="stat-card blue darken-3 z-depth-1">
                    <span style="font-size: 0.9rem;">VENTA ACUMULADA</span>
                    <h4 style="margin: 0;">$<?php echo number_format($total_acumulado, 2); ?></h4>
                </div>
            </div>
            <div class="col s12 m6">
                <div class="stat-card green darken-2 z-depth-1">
                    <span style="font-size: 0.9rem;">OBJETIVO MENSUAL</span>
                    <h4 style="margin: 0;">$<?php echo number_format($objetivo_mensual, 2); ?></h4>
                </div>
            </div>
        </div>

        <div class="card" style="border-radius: 15px;">
            <div class="card-content">
                <span class="card-title">Avance del Objetivo: <b><?php echo round($porcentaje_avance, 1); ?>%</b></span>
                <div class="progress">
                    <div class="determinate <?php echo ($porcentaje_avance >= 100) ? 'green' : 'orange'; ?>" 
                         style="width: <?php echo min($porcentaje_avance, 100); ?>%"></div>
                </div>
                <p class="grey-text" style="margin-top:10px;">
                    <?php if($porcentaje_avance < 100): ?>
                        Te faltan <b>$<?php echo number_format($faltante, 2); ?></b> para llegar a la meta.
                    <?php else: ?>
                        <span class="green-text"><b>¡Felicidades! Has superado el objetivo.</b></span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <div class="card" style="border-radius: 15px;">
            <div class="card-content">
                <span class="card-title"><i class="material-icons left">store</i> Ventas por Tienda</span>
                <table class="highlight">
                    <thead>
                        <tr>
                            <th>Tienda</th>
                            <th class="right-align">Tickets</th>
                            <th class="right-align">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($detalle_tiendas as $dt): ?>
                        <tr>
                            <td><?php echo $dt['tienda']; ?></td>
                            <td class="right-align"><?php echo $dt['tickets']; ?></td>
                            <td class="right-align"><b>$<?php echo number_format($dt['venta_tienda'], 2); ?></b></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($detalle_tiendas)): ?>
                            <tr><td colspan="3" class="center grey-text">Aún no hay ventas registradas este mes.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>