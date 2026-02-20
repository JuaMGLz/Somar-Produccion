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
$f_territorio = $_POST['f_territorio'] ?? ''; 
$f_supervisor = $_POST['f_supervisor'] ?? '';
$f_categoria  = $_POST['f_categoria'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';

// 2. CONSTRUIR WHERE DINÁMICO
// Nota: La tabla precios debe tener estas columnas para que el filtro funcione.
$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";

if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_territorio != '') { $where .= " AND territorio = ?"; $params[] = $f_territorio; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }
if ($f_categoria != '') { $where .= " AND categoria = ?"; $params[] = $f_categoria; }
if ($f_cadena != '') { $where .= " AND holding = ?"; $params[] = $f_cadena; }

try {
    // CATÁLOGOS PARA FILTROS (Extraídos de la tabla precios)
    $catAreas = $pdo->query("SELECT DISTINCT area FROM precios WHERE area != '' ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
    $catTerritorios = $pdo->query("SELECT DISTINCT territorio FROM precios WHERE territorio != '' ORDER BY territorio")->fetchAll(PDO::FETCH_COLUMN);
    $catSupervisores = $pdo->query("SELECT DISTINCT supervisor FROM precios WHERE supervisor != '' ORDER BY supervisor")->fetchAll(PDO::FETCH_COLUMN);
    $catCategorias = $pdo->query("SELECT DISTINCT categoria FROM precios WHERE categoria != '' ORDER BY categoria")->fetchAll(PDO::FETCH_COLUMN);
    $catCadenas = $pdo->query("SELECT DISTINCT holding FROM precios WHERE holding != '' ORDER BY holding")->fetchAll(PDO::FETCH_COLUMN);

    // KPI: Precio Promedio
        $sqlProm = $pdo->prepare("SELECT AVG(precio) as promedio FROM precios $where AND marca = 'SOMAR'");
    $sqlProm->execute($params);
    $precio_promedio = $sqlProm->fetch()['promedio'] ?? 0;

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Análisis de Precios </title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important; }
        .bg-money { background: linear-gradient(45deg, #2e7d32, #66bb6a); }
        .chart-container { position: relative; height: 350px; }
        .bold { font-weight: 700; }
    </style>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px; width:95%;">
        <h4 class="green-text text-darken-4 bold">Dashboard de Precios</h4>

        <div class="card">
            <div class="card-content">
                <form method="POST" class="row">
                    <div class="input-field col s12 m3">
                        <input type="date" name="f_inicio" value="<?php echo $fecha_inicio; ?>">
                        <label class="active">Fecha Inicio</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <input type="date" name="f_fin" value="<?php echo $fecha_fin; ?>">
                        <label class="active">Fecha Fin</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <select name="f_area">
                            <option value="">Todas las Áreas</option>
                            <?php foreach($catAreas as $a) echo "<option value='$a' ".($f_area==$a?'selected':'').">$a</option>"; ?>
                        </select>
                        <label>Área</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <select name="f_territorio">
                            <option value="">Todas las Regiones</option>
                            <?php foreach($catTerritorios as $t) echo "<option value='$t' ".($f_territorio==$t?'selected':'').">$t</option>"; ?>
                        </select>
                        <label>Región</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <select name="f_supervisor">
                            <option value="">Todos los Supervisores</option>
                            <?php foreach($catSupervisores as $s) echo "<option value='$s' ".($f_supervisor==$s?'selected':'').">$s</option>"; ?>
                        </select>
                        <label>Supervisor</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <select name="f_categoria">
                            <option value="">Todas las Categorías</option>
                            <?php foreach($catCategorias as $cat) echo "<option value='$cat' ".($f_categoria==$cat?'selected':'').">$cat</option>"; ?>
                        </select>
                        <label>Categoría</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <select name="f_cadena">
                            <option value="">Todas las Cadenas</option>
                            <?php foreach($catCadenas as $cad) echo "<option value='$cad' ".($f_cadena==$cad?'selected':'').">$cad</option>"; ?>
                        </select>
                        <label>Cadena / Holding</label>
                    </div>
                    <div class="input-field col s12 m3">
                        <button type="submit" class="btn-large green darken-3 border-radius-30 btn-block" style="width:100%;">
                            <i class="material-icons left">sync</i> Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card bg-money white-text center-align">
                    <div class="card-content">
                        <p class="uppercase">Precio Promedio</p>
                        <h2 class="bold">$<?php echo number_format($precio_promedio, 2); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title bold">Comparativo vs Competencia</span>
                        <div class="chart-container">
                            <canvas id="chartPrecios"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Análisis por Producto </span>
                        <table class="striped responsive-table highlight">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th class="center">Promedio</th>
                                    <th class="center text-green">Min</th>
                                    <th class="center text-red">Max</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sqlDetalle = $pdo->prepare("SELECT sku, sku_desc, categoria, AVG(precio) as avg_p, MIN(precio) as min_p, MAX(precio) as max_p FROM precios $where AND marca = 'SOMAR' GROUP BY sku");
                                $sqlDetalle->execute($params);
                                while($d = $sqlDetalle->fetch(PDO::FETCH_ASSOC)){
                                    echo "<tr>
                                            <td>{$d['sku']}</td>
                                            <td>{$d['sku_desc']}</td>
                                            <td>{$d['categoria']}</td>
                                            <td class='center bold'>$".number_format($d['avg_p'],2)."</td>
                                            <td class='center green-text'>$".number_format($d['min_p'],2)."</td>
                                            <td class='center red-text'>$".number_format($d['max_p'],2)."</td>
                                          </tr>";
                                }
                                ?>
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
        // Inicializar Selects
        M.FormSelect.init(document.querySelectorAll('select'));

        <?php 
            // Datos para el gráfico
            $sqlComp = $pdo->prepare("SELECT marca, AVG(precio) as avg_precio FROM precios $where GROUP BY marca ORDER BY avg_precio DESC");
            $sqlComp->execute($params);
            $marcas = []; $precios = [];
            while($c = $sqlComp->fetch(PDO::FETCH_ASSOC)){
                $marcas[] = $c['marca'];
                $precios[] = round($c['avg_precio'], 2);
            }
        ?>

        const ctx = document.getElementById('chartPrecios').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($marcas); ?>,
                datasets: [{
                    label: 'Precio Promedio ($)',
                    data: <?php echo json_encode($precios); ?>,
                    backgroundColor: <?php echo json_encode(array_map(function($m){ return ($m == 'SOMAR' ? '#2e7d32' : '#bdbdbd'); }, $marcas)); ?>,
                    borderRadius: 5
                }]
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    });
    </script>
</body>
</html>