<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
} else {
    header("Location: index.php");
    exit();
}

// 1. CAPTURAR FILTROS
$fecha_inicio = $_POST['f_inicio'] ?? date("Y-m-01");
$fecha_fin    = $_POST['f_fin'] ?? date("Y-m-d");
$f_area       = $_POST['f_area'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';
$f_territorio = $_POST['f_territorio'] ?? ''; 
$f_supervisor = $_POST['f_supervisor'] ?? '';

// 2. CONSTRUIR WHERE DINÁMICO
$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";

if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_cadena != '') { $where .= " AND holding = ?"; $params[] = $f_cadena; }
if ($f_territorio != '') { $where .= " AND territorio = ?"; $params[] = $f_territorio; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }

try {
    // CATÁLOGOS PARA SELECTS (Basados en la tabla exhibiciones)
    $catAreas = $pdo->query("SELECT DISTINCT area FROM exhibiciones WHERE area != '' ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
    $catCadenas = $pdo->query("SELECT DISTINCT holding FROM exhibiciones WHERE holding != '' ORDER BY holding")->fetchAll(PDO::FETCH_COLUMN);
    $catTerritorios = $pdo->query("SELECT DISTINCT territorio FROM exhibiciones WHERE territorio != '' ORDER BY territorio")->fetchAll(PDO::FETCH_COLUMN);
    $catSupervisores = $pdo->query("SELECT DISTINCT supervisor FROM exhibiciones WHERE supervisor != '' ORDER BY supervisor")->fetchAll(PDO::FETCH_COLUMN);

    // KPI: Total Exhibiciones
    $sqlTotal = $pdo->prepare("SELECT COUNT(id) as total FROM exhibiciones $where");
    $sqlTotal->execute($params);
    $total_exh = $sqlTotal->fetch()['total'];

    // Datos para Gráfico: Participación por tipo de exhibición
    $sqlGraf = $pdo->prepare("SELECT tipo_exhibicion, COUNT(id) as cantidad FROM exhibiciones $where GROUP BY tipo_exhibicion ORDER BY cantidad DESC");
    $sqlGraf->execute($params);
    $labels_exh = []; $data_exh = [];
    while($g = $sqlGraf->fetch(PDO::FETCH_ASSOC)){
        $labels_exh[] = $g['tipo_exhibicion'];
        $data_exh[] = $g['cantidad'];
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Consulta Exhibiciones - Match Control</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important; }
        .gradient-indigo { background: linear-gradient(45deg, #1a237e, #3f51b5); }
        .img-exh { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; }
        .chart-container { position: relative; height: 300px; }
        .btn-block { width: 100%; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px; width: 95%;">
        <h4 class="indigo-text text-darken-4 bold">Dashboard de Exhibiciones Adicionales</h4>

        <div class="card">
            <div class="card-content">
                <form method="POST" id="form_exhibiciones">
                    <div class="row">
                        <div class="input-field col s12 m3">
                            <input type="date" name="f_inicio" value="<?php echo $fecha_inicio; ?>">
                            <label class="active">Desde</label>
                        </div>
                        <div class="input-field col s12 m3">
                            <input type="date" name="f_fin" value="<?php echo $fecha_fin; ?>">
                            <label class="active">Hasta</label>
                        </div>
                        <div class="input-field col s12 m3">
                            <select name="f_area">
                                <option value="">Todas las Áreas</option>
                                <?php foreach($catAreas as $a) echo "<option value='$a' ".($f_area==$a?'selected':'').">$a</option>"; ?>
                            </select>
                            <label>Área</label>
                        </div>
                        <div class="input-field col s12 m3">
                            <select name="f_cadena">
                                <option value="">Todas las Cadenas</option>
                                <?php foreach($catCadenas as $c) echo "<option value='$c' ".($f_cadena==$c?'selected':'').">$c</option>"; ?>
                            </select>
                            <label>Cadena</label>
                        </div>
                        
                        <div class="col s12 m8">
                           <div class="row">
                               <div class="input-field col s12 m6">
                                    <select name="f_territorio">
                                        <option value="">Todas las Regiones</option>
                                        <?php foreach($catTerritorios as $t) echo "<option value='$t' ".($f_territorio==$t?'selected':'').">$t</option>"; ?>
                                    </select>
                                    <label>Región</label>
                               </div>
                               <div class="input-field col s12 m6">
                                    <select name="f_supervisor">
                                        <option value="">Todos los Supervisores</option>
                                        <?php foreach($catSupervisores as $s) echo "<option value='$s' ".($f_supervisor==$s?'selected':'').">$s</option>"; ?>
                                    </select>
                                    <label>Supervisor</label>
                               </div>
                           </div>
                        </div>

                        <div class="col s12 m4" style="margin-top:15px;">
                            <button type="submit" onclick="this.form.target='_self';" class="btn-large indigo darken-4 btn-block border-radius-30">
                                <i class="material-icons left">search</i> Filtrar
                            </button>
                            <div class="row">
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_exh_xls.php" onclick="this.form.target='_self';" class="btn green darken-2 btn-block border-radius-30">Excel</button>
                                </div>
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_exh_pdf.php" onclick="this.form.target='_blank';" class="btn orange darken-4 btn-block border-radius-30">PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col s12 m4">
                <div class="card gradient-indigo white-text center-align">
                    <div class="card-content">
                        <p>Total Exhibiciones</p>
                        <h2 class="bold"><?php echo $total_exh; ?></h2>
                        <i class="material-icons medium">stars</i>
                    </div>
                </div>
            </div>
            <div class="col s12 m8">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title bold">Tipos de Exhibición en Punto de Venta</span>
                        <div class="chart-container">
                            <canvas id="chartExh"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <table class="striped highlight responsive-table">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Fecha</th>
                                    <th>Tienda / Cadena</th>
                                    <th>Ubicación</th>
                                    <th>Observaciones</th>
                                    <th>Supervisor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sqlDetalle = $pdo->prepare("SELECT * FROM exhibiciones $where ORDER BY fecha DESC");
                                $sqlDetalle->execute($params);
                                while($ex = $sqlDetalle->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><img src="<?php echo $ex['foto']; ?>" class="img-exh materialboxed"></td>
                                    <td><?php echo date("d/m/y", strtotime($ex['fecha'])); ?></td>
                                    <td><b><?php echo $ex['tienda']; ?></b><br><small><?php echo $ex['holding']; ?></small></td>
                                    <td><span class="chip indigo lighten-5 indigo-text bold"><?php echo $ex['tipo_exhibicion']; ?></span></td>
                                    <td style="max-width:250px; font-size:0.9rem;"><?php echo $ex['comentarios']; ?></td>
                                    <td><?php echo $ex['supervisor']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));
        M.Materialbox.init(document.querySelectorAll('.materialboxed'));

        const ctx = document.getElementById('chartExh').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($labels_exh); ?>,
                datasets: [{
                    data: <?php echo json_encode($data_exh); ?>,
                    backgroundColor: ['#1a237e', '#303f9f', '#3f51b5', '#5c6bc0', '#7986cb', '#9fa8da', '#c5cae9']
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
            }
        });
    });
    </script>
</body>
</html>