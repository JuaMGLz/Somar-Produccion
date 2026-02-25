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

// 1. CAPTURAR FILTROS
$fecha_inicio = $_POST['f_inicio'] ?? date("Y-m-01");
$fecha_fin    = $_POST['f_fin'] ?? date("Y-m-d");
$f_area       = $_POST['f_area'] ?? '';
$f_supervisor = $_POST['f_supervisor'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';
$f_usuario    = $_POST['f_usuario'] ?? '';

// 2. CONSTRUIR WHERE DINÁMICO (ASISTENCIA)
$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";
if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }
if ($f_cadena != '') { $where .= " AND holding = ?"; $params[] = $f_cadena; }
if ($f_usuario != '') { $where .= " AND username = ?"; $params[] = $f_usuario; }

// 3. CONSTRUIR WHERE DINÁMICO (UNIVERSO)
$params_uni = [];
$where_uni = " WHERE 1=1 ";
if ($f_area != '') { $where_uni .= " AND area = ?"; $params_uni[] = $f_area; }
if ($f_supervisor != '') { $where_uni .= " AND supervisor = ?"; $params_uni[] = $f_supervisor; }
if ($f_cadena != '') { $where_uni .= " AND holding = ?"; $params_uni[] = $f_cadena; }
if ($f_usuario != '') { $where_uni .= " AND username = ?"; $params_uni[] = $f_usuario; }

try {
    // CATÁLOGOS
    $catAreas = $pdo->query("SELECT DISTINCT area FROM asistencia WHERE area != '' ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
    $catSuper = $pdo->query("SELECT DISTINCT supervisor FROM asistencia WHERE supervisor != '' ORDER BY supervisor")->fetchAll(PDO::FETCH_COLUMN);
    $catUsers = $pdo->query("SELECT DISTINCT username FROM asistencia WHERE username != '' ORDER BY username")->fetchAll(PDO::FETCH_COLUMN);

    // --- KPIs ---
    $sqlTiendasVis = $pdo->prepare("SELECT COUNT(DISTINCT tienda) as total FROM asistencia $where");
    $sqlTiendasVis->execute($params);
    $tiendas_visitadas = $sqlTiendasVis->fetch()['total'] ?: 0;

    $sqlUni = $pdo->prepare("SELECT COUNT(DISTINCT tienda) as total FROM universo_tiendas $where_uni");
    $sqlUni->execute($params_uni);
    $total_universo_tiendas = $sqlUni->fetch()['total'] ?: 0;

    $cobertura_tiendas = ($total_universo_tiendas > 0) ? ($tiendas_visitadas / $total_universo_tiendas) * 100 : 0;
    
    $sqlVis = $pdo->prepare("SELECT COUNT(id) as total FROM asistencia $where");
    $sqlVis->execute($params);
    $total_checkins = $sqlVis->fetch()['total'];

    // --- GRÁFICAS POR CADENA ---
    $sqlCadenas = "SELECT ut.holding, COUNT(DISTINCT ut.tienda) as total_universo, 
                   (SELECT COUNT(DISTINCT a.tienda) FROM asistencia a $where AND a.holding = ut.holding) as total_visitadas,
                   (SELECT AVG(TIMESTAMPDIFF(MINUTE, a2.hora_llegada, a2.hora_salida)) FROM asistencia a2 $where AND a2.holding = ut.holding) as promedio_estadia
                   FROM universo_tiendas ut $where_uni GROUP BY ut.holding ORDER BY total_universo DESC";
    $stmtC = $pdo->prepare($sqlCadenas);
    $stmtC->execute(array_merge($params, $params, $params_uni));
    
    $labels_cadenas = []; $data_univ_c = []; $data_vis_c = []; $data_est_c = [];
    while($row = $stmtC->fetch(PDO::FETCH_ASSOC)){
        $labels_cadenas[] = $row['holding'] ?: 'S/D'; 
        $data_univ_c[] = (int)$row['total_universo']; 
        $data_vis_c[] = (int)$row['total_visitadas']; 
        $data_est_c[] = round($row['promedio_estadia'] ?: 0, 1);
    }

    // --- DATOS PROMOTORES ---
    $sqlPromos = "SELECT u.nombre as nombre_real, u.username as user_id,
                (SELECT COUNT(DISTINCT ut.tienda) FROM universo_tiendas ut WHERE ut.username = u.username) as universo_total,
                COUNT(DISTINCT a.tienda) as puntos_visitados, 
                COUNT(a.id) as checkins_totales, 
                AVG(TIMESTAMPDIFF(MINUTE, a.hora_llegada, a.hora_salida)) as promedio_estadia 
              FROM usuarios u
              LEFT JOIN asistencia a ON u.username = a.username AND a.fecha BETWEEN ? AND ?
              WHERE u.puesto = 'promotor' " . ($f_usuario != '' ? " AND u.username = ?" : "") . "
              GROUP BY u.username HAVING universo_total > 0 OR puntos_visitados > 0 ORDER BY puntos_visitados DESC";
    $stmtP = $pdo->prepare($sqlPromos);
    $p_promos = [$fecha_inicio, $fecha_fin];
    if($f_usuario != '') $p_promos[] = $f_usuario;
    $stmtP->execute($p_promos);
    
    $labels_promos = []; $data_univ_p = []; $data_vis_p = []; $data_checks_p = []; $data_est_p = [];
    while($row = $stmtP->fetch(PDO::FETCH_ASSOC)){
        $labels_promos[] = $row['nombre_real'] ?: $row['user_id']; 
        $data_univ_p[] = (int)$row['universo_total']; 
        $data_vis_p[] = (int)$row['puntos_visitados']; 
        $data_checks_p[] = (int)$row['checkins_totales']; 
        $data_est_p[] = round($row['promedio_estadia'] ?: 0, 1);
    }

    // --- TENDENCIA ---
    $resLine = $pdo->prepare("SELECT fecha, COUNT(id) as visitas FROM asistencia $where GROUP BY fecha ORDER BY fecha ASC");
    $resLine->execute($params);
    $fechas_grafica = []; $visitas_grafica = [];
    while($row = $resLine->fetch(PDO::FETCH_ASSOC)){ $fechas_grafica[] = date("d M", strtotime($row['fecha'])); $visitas_grafica[] = $row['visitas']; }

    // --- AUDITORÍA ---
    $sqlDetalle = "SELECT fecha, hora_llegada, territorio, holding, num_tienda, tienda, foto_llegada, foto_salida, coordenada_llegada, username, TIMESTAMPDIFF(MINUTE, hora_llegada, hora_salida) as estadia_min FROM asistencia $where ORDER BY fecha DESC LIMIT 1500";
    $stmtD = $pdo->prepare($sqlDetalle); $stmtD->execute($params);
    $auditoria = $stmtD->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05) !important; }
        .gradient-blue { background: linear-gradient(45deg, #0d47a1, #1976d2); cursor: pointer; }
        .bold { font-weight: 700; }
        .chart-container { position: relative; height: 400px; width: 100%; margin-bottom: 30px; }
        #map { height: 500px; border-radius: 15px; margin-bottom: 20px; z-index: 1; border: 1px solid #ddd; }
        thead { position: sticky; top: 0; background: #eee; z-index: 10; }
        .table-res { max-height: 500px; overflow-y: auto; border-radius: 10px; }
        .img-table { width: 65px; height: 65px; object-fit: cover; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>
    
    <div class="container" style="margin-top:20px; width: 95%;">
        <div class="card"><div class="card-content">
            <form method="POST" class="row" style="margin-bottom:0;">
                <div class="input-field col s12 m2"><input type="date" name="f_inicio" value="<?= $fecha_inicio; ?>"><label class="active">Desde</label></div>
                <div class="input-field col s12 m2"><input type="date" name="f_fin" value="<?= $fecha_fin; ?>"><label class="active">Hasta</label></div>
                <div class="input-field col s6 m2"><select name="f_supervisor"><option value="">Supervisor</option><?php foreach($catSuper as $s) echo "<option value='$s' ".($f_supervisor==$s?'selected':'').">$s</option>"; ?></select></div>
                <div class="input-field col s6 m2"><select name="f_usuario"><option value="">Usuario</option><?php foreach($catUsers as $u) echo "<option value='$u' ".($f_usuario==$u?'selected':'').">$u</option>"; ?></select></div>
                <div class="input-field col s12 m2"><button type="submit" class="btn blue darken-4 w-100 border-radius-30">ACTUALIZAR</button></div>
            </form>
        </div></div>

        <div class="row">
            <div class="col s12 m4" onclick="cargarNivelArea()"><div class="card gradient-blue white-text center-align"><div class="card-content"><p class="bold">TIENDAS VISITADAS <i class="material-icons right">open_in_new</i></p><h2 class="bold"><?= number_format($tiendas_visitadas); ?></h2><p>Meta: <?= number_format($total_universo_tiendas); ?></p></div></div></div>
            <div class="col s12 m4"><div class="card indigo darken-4 white-text center-align"><div class="card-content"><p class="bold">COBERTURA REAL</p><h2 class="bold"><?= round($cobertura_tiendas, 1); ?>%</h2></div></div></div>
            <div class="col s12 m4"><div class="card orange darken-4 white-text center-align"><div class="card-content"><p class="bold">CHECK-INS</p><h2 class="bold"><?= number_format($total_checkins); ?></h2></div></div></div>
        </div>

        <div id="seccion_drilldown" class="row" style="display:none;">
            <div class="col s12 m4"><div class="card"><div class="card-content"><span class="card-title bold indigo-text" style="font-size:1rem;">ÁREA</span><div id="cont_area" style="max-height:400px; overflow-y:auto;"></div></div></div></div>
            <div class="col s12 m4"><div class="card"><div class="card-content"><span class="card-title bold indigo-text" style="font-size:1rem;">CADENA</span><div id="cont_cadena" style="max-height:400px; overflow-y:auto;"></div></div></div></div>
            <div class="col s12 m4"><div class="card"><div class="card-content"><span class="card-title bold indigo-text" style="font-size:1rem;">TIENDAS</span><div id="cont_tienda" style="max-height:400px; overflow-y:auto;"></div></div></div></div>
        </div>

        <div class="row">
            <div class="col s12"><div class="card"><div class="card-content"><span class="card-title bold">Cobertura por Promotor (Univ vs Visita)</span><div class="chart-container"><canvas id="chartPromosCob"></canvas></div></div></div></div>
            <div class="col s12"><div class="card"><div class="card-content"><span class="card-title bold">Intensidad: Checks por Promotor</span><div class="chart-container"><canvas id="chartPromosChecks"></canvas></div></div></div></div>
        </div>

        <div class="row"><div class="col s12"><div class="card"><div class="card-content"><span class="card-title bold blue-text">Geolocalización por Promotor</span><div id="map"></div></div></div></div></div>

        <div class="row"><div class="col s12"><div class="card"><div class="card-content">
            <div class="table-res">
                <table class="striped highlight">
                    <thead><tr><th>Fecha</th><th>Hora</th><th>Supervisor</th><th>Tienda</th><th>Llegada</th><th>Salida</th><th>Estadía</th></tr></thead>
                    <tbody>
                        <?php foreach($auditoria as $a): ?>
                        <tr>
                            <td><?= $a['fecha']; ?></td>
                            <td class="bold blue-text"><?= date("H:i", strtotime($a['hora_llegada'])); ?></td>
                            <td><?= $a['territorio']; ?></td>
                            <td><b><?= $a['tienda']; ?></b></td>
                            <td><img src="<?= $a['foto_llegada']; ?>" class="img-table materialboxed" onerror="this.src='dist/img/no-image.png'"></td>
                            <td><img src="<?= $a['foto_salida']; ?>" class="img-table materialboxed" onerror="this.src='dist/img/no-image.png'"></td>
                            <td class="bold"><?= $a['estadia_min']; ?> min</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div></div></div></div>
    </div>

    <?php include("includes/footer.php"); ?>

    

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));
        M.Materialbox.init(document.querySelectorAll('.materialboxed'));

        const labels = <?= json_encode($labels_promos); ?>;
        const opt = { 
            maintainAspectRatio: false, 
            scales: { x: { ticks: { autoSkip: false, maxRotation: 45, minRotation: 45 } } } 
        };

        // Gráfica Cobertura
        new Chart(document.getElementById('chartPromosCob'), {
            type: 'bar',
            data: { labels: labels, datasets: [
                { label: 'Universo', data: <?= json_encode($data_univ_p); ?>, backgroundColor: '#CFD8DC' },
                { label: 'Visitadas', data: <?= json_encode($data_vis_p); ?>, backgroundColor: '#1E88E5' }
            ]}, options: opt
        });

        // Gráfica Checks (Círculo Cromático)
        const palette = labels.map((_, i) => `hsl(${(i * 360) / labels.length}, 70%, 50%)`);
        new Chart(document.getElementById('chartPromosChecks'), {
            type: 'bar',
            data: { labels: labels, datasets: [{ label: 'Check-ins', data: <?= json_encode($data_checks_p); ?>, backgroundColor: palette }]}, options: opt
        });

        // MAPA (Filtro 0,0)
        const map = L.map('map').setView([19.4326, -99.1332], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        const markers = [];
        const auditoria = <?= json_encode($auditoria); ?>;
        const userColors = {};

        auditoria.forEach(v => {
            if(v.coordenada_llegada && v.coordenada_llegada !== "0,0" && v.coordenada_llegada.includes(',')){
                const c = v.coordenada_llegada.split(',');
                const lat = parseFloat(c[0]);
                const lng = parseFloat(c[1]);

                if(lat !== 0 && lng !== 0){
                    if(!userColors[v.username]) { userColors[v.username] = `hsl(${(Object.keys(userColors).length * 137) % 360}, 70%, 50%)`; }
                    const marker = L.circleMarker([lat, lng], { radius: 9, fillColor: userColors[v.username], color: "#fff", weight: 2, fillOpacity: 0.9 })
                        .bindPopup(`<b>${v.tienda}</b><br>Usuario: ${v.username}`).addTo(map);
                    markers.push(marker);
                }
            }
        });
        if(markers.length > 0) map.fitBounds(new L.featureGroup(markers).getBounds());
    });

    // AJAX DRILL-DOWN
    function cargarNivelArea() { 
        $('#seccion_drilldown').fadeIn(); 
        $('#cont_area').html('Cargando...');
        $.get('procesos/get_drilldown.php', { nivel: 'area', f_ini: '<?= $fecha_inicio; ?>', f_fin: '<?= $fecha_fin; ?>' }, function(h) { $('#cont_area').html(h); }); 
    }
    function cargarNivelCadena(a) { 
        $('#cont_cadena').html('Cargando...');
        $.get('procesos/get_drilldown.php', { nivel: 'cadena', valor: a, f_ini: '<?= $fecha_inicio; ?>', f_fin: '<?= $fecha_fin; ?>' }, function(h) { $('#cont_cadena').html(h); }); 
    }
    function cargarNivelTienda(c) { 
        $('#cont_tienda').html('Cargando...');
        $.get('procesos/get_drilldown.php', { nivel: 'tienda', valor: c, f_ini: '<?= $fecha_inicio; ?>', f_fin: '<?= $fecha_fin; ?>' }, function(h) { $('#cont_tienda').html(h); }); 
    }
    </script>
</body>
</html>