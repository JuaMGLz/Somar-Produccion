<?php
date_default_timezone_set('America/Mexico_City');
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();
if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
} else { header("Location: index.php"); exit(); }

// 1. FILTROS
$fecha_inicio = $_POST['f_inicio'] ?? date("Y-m-01");
$fecha_fin    = $_POST['f_fin'] ?? date("Y-m-d");
$f_area       = $_POST['f_area'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';
$f_supervisor = $_POST['f_supervisor'] ?? '';

// Definimos la URL base de tus evidencias
$url_base_fotos = "https://rhmarketin.com/somar/evidencias/";

$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";

if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_cadena != '') { $where .= " AND cadena = ?"; $params[] = $f_cadena; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }

try {
    // KPIs, Gráficas y Auditoría
    $sqlKPI = $pdo->prepare("SELECT SUM(monto_venta_marca) as total_marca, COUNT(id) as total_tickets FROM reporte_ventas $where");
    $sqlKPI->execute($params);
    $kpis = $sqlKPI->fetch(PDO::FETCH_ASSOC);

    $sqlPromo = "SELECT nombre_promotor, SUM(monto_venta_marca) as venta FROM reporte_ventas $where GROUP BY username ORDER BY venta DESC";
    $stmtP = $pdo->prepare($sqlPromo); $stmtP->execute($params);
    $labels_p = []; $data_v = []; $data_meta = [];
    while($row = $stmtP->fetch(PDO::FETCH_ASSOC)){
        $labels_p[] = $row['nombre_promotor']; $data_v[] = (float)$row['venta']; $data_meta[] = 18000;
    }

    $sqlDet = "SELECT * FROM reporte_ventas $where ORDER BY fecha DESC";
    $stmtD = $pdo->prepare($sqlDet); $stmtD->execute($params);
    $auditoria = $stmtD->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05)!important; }
        .bold { font-weight: 700; }
        .chart-container { position: relative; height: 350px; }
        .img-ticket { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 1px solid #ddd; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>
    
    <div class="container" style="width: 95%; margin-top: 20px;">
        <h4 class="green-text text-darken-4 bold">Consulta de Ventas</h4>

        <div class="row">
            <div class="col s12 m8">
                <div class="card"><div class="card-content">
                    <span class="card-title bold">Ventas vs Objetivo Mensual ($18,000)</span>
                    <div class="chart-container"><canvas id="chartMeta"></canvas></div>
                </div></div>
            </div>
            <div class="col s12 m4">
                <div class="card green darken-3 white-text center-align">
                    <div class="card-content">
                        <p class="bold">VENTA ACUMULADA</p>
                        <h2 class="bold">$<?php echo number_format($kpis['total_marca'], 2); ?></h2>
                        <p>Total de Tickets: <?php echo $kpis['total_tickets']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card"><div class="card-content">
                    <span class="card-title bold">Bitácora de Ventas</span>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <table class="striped highlight">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tienda</th>
                                    <th>Supervisor</th>
                                    <th>Productos</th>
                                    <th>Monto Marca</th>
                                    <th>Foto Ticket</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($auditoria as $v): ?>
                                <tr>
                                    <td><?php echo $v['fecha']; ?></td>
                                    <td><?php echo $v['tienda']; ?></td>
                                    <td><?php echo $v['supervisor']; ?></td>
                                    <td style="font-size: 0.8rem; max-width: 200px;"><?php echo $v['detalle_productos']; ?></td>
                                    <td class="bold green-text">$<?php echo number_format($v['monto_venta_marca'], 2); ?></td>
                                    <td>
                                        <img src="<?php echo $url_base_fotos . $v['foto_ticket']; ?>" 
                                             class="img-ticket materialboxed" 
                                             onerror="this.src='dist/img/no-image.png'">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div></div>
            </div>
        </div>
    </div>

    

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.Materialbox.init(document.querySelectorAll('.materialboxed'));
            M.FormSelect.init(document.querySelectorAll('select'));

            new Chart(document.getElementById('chartMeta'), {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labels_p); ?>,
                    datasets: [
                        {
                            label: 'Venta Real ($)',
                            data: <?php echo json_encode($data_v); ?>,
                            backgroundColor: '#2e7d32',
                            borderRadius: 5
                        },
                        {
                            label: 'Objetivo ($18k)',
                            data: <?php echo json_encode($data_meta); ?>,
                            type: 'line',
                            borderColor: '#d32f2f',
                            borderDash: [5, 5],
                            pointRadius: 0,
                            fill: false
                        }
                    ]
                },
                options: { maintainAspectRatio: false }
            });
        });
    </script>
</body>
</html>