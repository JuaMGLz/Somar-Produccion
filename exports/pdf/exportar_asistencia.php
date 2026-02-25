<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

// 1. CAPTURAR FILTROS (Igual que en consulta.php)
$fecha_inicio = $_POST['f_inicio'] ?? date("Y-m-01");
$fecha_fin    = $_POST['f_fin'] ?? date("Y-m-d");
$f_area       = $_POST['f_area'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';
$f_territorio = $_POST['f_territorio'] ?? ''; 
$f_supervisor = $_POST['f_supervisor'] ?? '';

// 2. CONSTRUIR WHERE
$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";

if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_cadena != '') { $where .= " AND holding = ?"; $params[] = $f_cadena; }
if ($f_territorio != '') { $where .= " AND territorio = ?"; $params[] = $f_territorio; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }

// 3. EJECUTAR CONSULTA DETALLADA
$sql = "SELECT * FROM asistencia $where ORDER BY fecha ASC, hora_llegada ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// 4. CABECERAS PARA FORZAR DESCARGA
header("Content-Type: application/vnd.ms-excel; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// 5. SALIDA DE DATOS EN FORMATO TABLA (Excel lo interpreta automáticamente)
echo '<table border="1">';
echo '<tr>
        <th style="background-color: #0d47a1; color: white;">Fecha</th>
        <th style="background-color: #0d47a1; color: white;">Usuario</th>
        <th style="background-color: #0d47a1; color: white;">Tienda</th>
        <th style="background-color: #0d47a1; color: white;">Holding</th>
        <th style="background-color: #0d47a1; color: white;">Area</th>
        <th style="background-color: #0d47a1; color: white;">Territorio</th>
        <th style="background-color: #0d47a1; color: white;">Supervisor</th>
        <th style="background-color: #0d47a1; color: white;">Hora Entrada</th>
        <th style="background-color: #0d47a1; color: white;">Hora Salida</th>
        <th style="background-color: #0d47a1; color: white;">Estadia (min)</th>
        <th style="background-color: #0d47a1; color: white;">Coordenadas</th>
        <th style="background-color: #0d47a1; color: white;">Link Foto</th>
      </tr>';

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<tr>';
    echo '<td>' . $row['fecha'] . '</td>';
    echo '<td>' . utf8_decode($row['username']) . '</td>';
    echo '<td>' . utf8_decode($row['tienda']) . '</td>';
    echo '<td>' . utf8_decode($row['holding']) . '</td>';
    echo '<td>' . utf8_decode($row['area']) . '</td>';
    echo '<td>' . utf8_decode($row['territorio']) . '</td>';
    echo '<td>' . utf8_decode($row['supervisor']) . '</td>';
    echo '<td>' . $row['hora_llegada'] . '</td>';
    echo '<td>' . ($row['hora_salida'] ?? 'N/A') . '</td>';
    echo '<td>' . ($row['estadia'] ?? '0') . '</td>';
    echo '<td>' . $row['coordenada_llegada'] . '</td>';
    echo '<td>' . $row['foto_llegada'] . '</td>';
    echo '</tr>';
}
echo '</table>';
?>
