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
    // CATÁLOGOS PARA SELECTS
    $catAreas = $pdo->query("SELECT DISTINCT area FROM competencia WHERE area != '' ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
    $catCadenas = $pdo->query("SELECT DISTINCT holding FROM competencia WHERE holding != '' ORDER BY holding")->fetchAll(PDO::FETCH_COLUMN);
    $catTerritorios = $pdo->query("SELECT DISTINCT territorio FROM competencia WHERE territorio != '' ORDER BY territorio")->fetchAll(PDO::FETCH_COLUMN);
    $catSupervisores = $pdo->query("SELECT DISTINCT supervisor FROM competencia WHERE supervisor != '' ORDER BY supervisor")->fetchAll(PDO::FETCH_COLUMN);

    // KPI: Total Hallazgos de Competencia
    $sqlTotal = $pdo->prepare("SELECT COUNT(id) as total FROM competencia $where");
    $sqlTotal->execute($params);
    $total_comp = $sqlTotal->fetch()['total'];

    // Datos para Gráfico: Marcas más activas
    $sqlGraf = $pdo->prepare("SELECT marca_competencia, COUNT(id) as cantidad FROM competencia $where GROUP BY marca_competencia ORDER BY cantidad DESC LIMIT 5");
    $sqlGraf->execute($params);
    $labels_marcas = []; $data_marcas = [];
    while($g = $sqlGraf->fetch(PDO::FETCH_ASSOC)){
        $labels_marcas[] = $g['marca_competencia'];
        $data_marcas[] = $g['cantidad'];
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Consulta Competencia - Match Control</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important; }
        .gradient-red { background: linear-gradient(45deg, #b71c1c, #f44336); }
        .img-comp { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 1px solid #ddd; }
        .chart-container { position: relative; height: 300px; }
        .btn-block { width: 100%; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px; width: 95%;">
        <h4 class="red-text text-darken-4 bold">Dashboard de Inteligencia de Competencia</h4>

        <div class="card">
            <div class="card-content">
                <form method="POST" id="form_competencia">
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
                            <button type="submit" onclick="this.form.target='_self';" class="btn-large red darken-4 btn-block border-radius-30">
                                <i class="material-icons left">search</i> Filtrar
                            </button>
                            <div class="row">
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_comp_xls.php" onclick="this.form.target='_self';" class="btn green darken-2 btn-block border-radius-30">Excel</button>
                                </div>
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_comp_pdf.php" onclick="this.form.target='_blank';" class="btn orange darken-4 btn-block border-radius-30">PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col s12 m4">
                <div class="card gradient-red white-text center-align">
                    <div class="card-content">
                        <p>Alertas de Competencia</p>
                        <h2 class="bold"><?php echo $total_comp; ?></h2>
                        <i class="material-icons medium">warning</i>
                    </div>
                </div>
            </div>
            <div class="col s12 m8">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title bold">Marcas con mayor Actividad (Top 5)</span>
                        <div class="chart-container">
                            <canvas id="chartComp"></canvas>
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
                                    <th>Evidencia</th>
                                    <th>Fecha</th>
                                    <th>Marca Competencia</th>
                                    <th>Tienda / Ciudad</th>
                                    <th>Actividad</th>
                                    <th>Comentarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sqlDetalle = $pdo->prepare("SELECT * FROM competencia $where ORDER BY fecha DESC");
                                $sqlDetalle->execute($params);
                                while($c = $sqlDetalle->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><img src="<?php echo $c['foto']; ?>" class="img-comp materialboxed"></td>
                                    <td><?php echo date("d/m/y", strtotime($c['fecha'])); ?></td>
                                    <td><b class="red-text"><?php echo $c['marca_competencia']; ?></b></td>
                                    <td><b><?php echo $c['tienda']; ?></b><br><small><?php echo $c['territorio']; ?></small></td>
                                    <td><span class="chip red lighten-5 red-text bold"><?php echo $c['tipo_actividad']; ?></span></td>
                                    <td style="max-width:250px; font-size:0.9rem;"><?php echo $c['comentarios']; ?></td>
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

        const ctx = document.getElementById('chartComp').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels_marcas); ?>,
                datasets: [{
                    label: 'Capturas de Competencia',
                    data: <?php echo json_encode($data_marcas); ?>,
                    backgroundColor: '#d32f2f',
                    borderRadius: 5
                }]
            },
            options: {
                maintainAspectRatio: false,
                indexAxis: 'y', // Gráfico horizontal para mejor lectura de nombres de marcas
                plugins: { legend: { display: false } }
            }
        });
    });
    </script>
</body>
</html>