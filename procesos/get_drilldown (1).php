<?php
include_once '../includes/conexion.php';

$nivel = $_GET['nivel'] ?? 'area';
$f_ini = $_GET['f_ini'];
$f_fin = $_GET['f_fin'];
$valor_filtro = $_GET['valor'] ?? '';

function formatearTiempo($segundos) {
    if($segundos <= 0) return "00:00";
    $h = floor($segundos / 3600);
    $m = floor(($segundos % 3600) / 60);
    return sprintf('%02d:%02d', $h, $m) . " hrs";
}

try {
    if ($nivel == 'area') {
        // Obtenemos tiendas visitadas de 'asistencia' y universo de 'universo_tiendas' agrupado por área
        $sql = "SELECT 
                    ut.area as nombre, 
                    COUNT(DISTINCT ut.tienda) as universo_total,
                    COUNT(DISTINCT a.tienda) as tiendas_visitadas,
                    COUNT(a.id) as total_visitas,
                    SUM(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as segundos_totales, 
                    AVG(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as promedio_segundos
                FROM universo_tiendas ut
                LEFT JOIN asistencia a ON ut.tienda = a.tienda AND a.fecha BETWEEN ? AND ?
                GROUP BY ut.area 
                ORDER BY tiendas_visitadas DESC";
        $params = [$f_ini, $f_fin];
    } 
    elseif ($nivel == 'cadena') {
        $sql = "SELECT 
                    ut.holding as nombre, 
                    COUNT(DISTINCT ut.tienda) as universo_total,
                    COUNT(DISTINCT a.tienda) as tiendas_visitadas,
                    COUNT(a.id) as total_visitas,
                    SUM(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as segundos_totales, 
                    AVG(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as promedio_segundos
                FROM universo_tiendas ut
                LEFT JOIN asistencia a ON ut.tienda = a.tienda AND a.fecha BETWEEN ? AND ?
                WHERE ut.area = ?
                GROUP BY ut.holding 
                ORDER BY tiendas_visitadas DESC";
        $params = [$f_ini, $f_fin, $valor_filtro];
    } 
    elseif ($nivel == 'tienda') {
        $sql = "SELECT 
                    a.tienda as nombre, 
                    a.num_tienda,
                    COUNT(a.id) as total_visitas,
                    SUM(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as segundos_totales, 
                    AVG(TIMESTAMPDIFF(SECOND, a.hora_llegada, a.hora_salida)) as promedio_segundos
                FROM asistencia a
                WHERE a.fecha BETWEEN ? AND ? AND a.holding = ?
                GROUP BY a.tienda, a.num_tienda 
                ORDER BY total_visitas DESC";
        $params = [$f_ini, $f_fin, $valor_filtro];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<table class="striped highlight" style="font-size:0.75rem;">';
    echo '<thead class="grey lighten-3">
            <tr>
                <th>Nombre</th>
                <th class="center-align">T. Univ</th>
                <th class="center-align">T. Vis</th>
                <th class="center-align">% Cob</th>
                <th class="center-align">Visitas</th>
                <th class="right-align">Estadía</th>
            </tr>
          </thead>
          <tbody>';

    foreach ($data as $r) {
        $t_univ = (int)$r['universo_total'];
        $t_vis  = (int)$r['tiendas_visitadas'];
        $cob    = ($t_univ > 0) ? round(($t_vis / $t_univ) * 100, 1) : 0;
        
        $func = ($nivel == 'area') ? "cargarNivelCadena('".addslashes($r['nombre'])."')" : 
                (($nivel == 'cadena') ? "cargarNivelTienda('".addslashes($r['nombre'])."')" : "");
        $cursor = ($nivel != 'tienda') ? 'style="cursor:pointer;" onclick="'.$func.'"' : '';

        echo "<tr $cursor>";
        echo "<td><b class='blue-text'>".($r['nombre'] ?: 'N/A')."</b></td>";
        
        if ($nivel != 'tienda') {
            echo "<td class='center-align'>$t_univ</td>";
            echo "<td class='center-align'>$t_vis</td>";
            echo "<td class='center-align'><span class='badge blue white-text' style='float:none; border-radius:8px;'>$cob%</span></td>";
        } else {
            echo "<td colspan='3' class='center-align grey-text'>ID: ".$r['num_tienda']."</td>";
        }

        echo "<td class='center-align'>".$r['total_visitas']."</td>";
        echo "<td class='right-align'>
                <b>".formatearTiempo($r['segundos_totales'])."</b><br>
                <small class='grey-text'>Prom: ".formatearTiempo($r['promedio_segundos'])."</small>
              </td>";
        echo "</tr>";
    }
    echo '</tbody></table>';

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}