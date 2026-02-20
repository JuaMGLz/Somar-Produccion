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
    $catAreas = $pdo->query("SELECT DISTINCT area FROM promociones WHERE area != '' ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
    $catCadenas = $pdo->query("SELECT DISTINCT holding FROM promociones WHERE holding != '' ORDER BY holding")->fetchAll(PDO::FETCH_COLUMN);
    $catTerritorios = $pdo->query("SELECT DISTINCT territorio FROM promociones WHERE territorio != '' ORDER BY territorio")->fetchAll(PDO::FETCH_COLUMN);
    $catSupervisores = $pdo->query("SELECT DISTINCT supervisor FROM promociones WHERE supervisor != '' ORDER BY supervisor")->fetchAll(PDO::FETCH_COLUMN);

    // KPI: Total Promociones
    $sqlTotal = $pdo->prepare("SELECT COUNT(id) as total FROM promociones $where");
    $sqlTotal->execute($params);
    $total_promos = $sqlTotal->fetch()['total'];

    // Datos para Gráfico
    $sqlGraf = $pdo->prepare("SELECT tipo_promo, COUNT(id) as cantidad FROM promociones $where GROUP BY tipo_promo ORDER BY cantidad DESC");
    $sqlGraf->execute($params);
    $labels_tipo = []; $data_tipo = [];
    while($g = $sqlGraf->fetch(PDO::FETCH_ASSOC)){
        $labels_tipo[] = $g['tipo_promo'];
        $data_tipo[] = $g['cantidad'];
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Consulta Promociones - Match Control</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important; }
        .gradient-purple { background: linear-gradient(45deg, #4527a0, #7b1fa2); }
        .img-promo { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; cursor: pointer; }
        .chart-container { position: relative; height: 300px; }
        .btn-block { width: 100%; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px; width: 95%;">
        <h4 class="purple-text text-darken-4 bold">Monitoreo de Promociones</h4>

        <div class="card">
            <div class="card-content">
                <form method="POST" id="form_filtros">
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
                        <div class="input-field col s12 m4">
                            <select name="f_territorio">
                                <option value="">Todas las Regiones</option>
                                <?php foreach($catTerritorios as $t) echo "<option value='$t' ".($f_territorio==$t?'selected':'').">$t</option>"; ?>
                            </select>
                            <label>Región</label>
                        </div>
                        <div class="input-field col s12 m4">
                            <select name="f_supervisor">
                                <option value="">Todos los Supervisores</option>
                                <?php foreach($catSupervisores as $s) echo "<option value='$s' ".($f_supervisor==$s?'selected':'').">$s</option>"; ?>
                            </select>
                            <label>Supervisor</label>
                        </div>
                        
                        <div class="col s12 m4" style="margin-top: 20px;">
                            <div class="row">
                                <div class="col s12">
                                    <button type="submit" onclick="this.form.target='_self';" class="btn purple darken-3 btn-block border-radius-30">
                                        <i class="material-icons left">filter_list</i> Filtrar
                                    </button>
                                </div>
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_promos_xls.php" onclick="this.form.target='_self';" class="btn green darken-2 btn-block border-radius-30">
                                        <i class="material-icons left">description</i> Excel
                                    </button>
                                </div>
                                <div class="col s6">
                                    <button type="submit" formaction="exportar_promos_pdf.php" onclick="this.form.target='_blank';" class="btn orange darken-3 btn-block border-radius-30">
                                        <i class="material-icons left">picture_as_pdf</i> PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col s12 m4">
                <div class="card gradient-purple white-text center-align">
                    <div class="card-content">
                        <p>Total Promociones</p>
                        <h2 class="bold"><?php echo $total_promos; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col s12 m8">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title bold">Tipos de Promociones Detectadas</span>
                        <div class="chart-container">
                            <canvas id="chartPromos"></canvas>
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
                                    <th>Foto</th>
                                    <th>Fecha</th>
                                    <th>Tienda</th>
                                    <th>Tipo</th>
                                    <th>Vigencia</th>
                                    <th>Supervisor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sqlDetalle = $pdo->prepare("SELECT * FROM promociones $where ORDER BY fecha DESC");
                                $sqlDetalle->execute($params);
                                while($d = $sqlDetalle->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><img src="<?php echo $d['foto']; ?>" class="img-promo materialboxed"></td>
                                    <td><?php echo $d['fecha']; ?></td>
                                    <td><b><?php echo $d['tienda']; ?></b><br><small><?php echo $d['holding']; ?></small></td>
                                    <td><span class="chip purple white-text"><?php echo $d['tipo_promo']; ?></span></td>
                                    <td><small>Inicio: <?php echo $d['vence_inicio']; ?><br>Fin: <?php echo $d['vence_fin']; ?></small></td>
                                    <td><?php echo $d['supervisor']; ?></td>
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

        const ctx = document.getElementById('chartPromos').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels_tipo); ?>,
                datasets: [{
                    label: 'Capturas',
                    data: <?php echo json_encode($data_tipo); ?>,
                    backgroundColor: '#7b1fa2',
                    borderRadius: 8
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    });
    </script>
</body>
</html>