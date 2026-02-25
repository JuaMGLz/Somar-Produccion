<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

// 1. CAPTURAR FILTROS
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

$stmt = $pdo->prepare("SELECT * FROM promociones $where ORDER BY fecha ASC");
$stmt->execute($params);

// 3. CABECERAS PARA CSV (Evita el error de "archivo dañado")
$filename = "Reporte_Promociones_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. CREAR EL ARCHIVO
$output = fopen('php://output', 'w');

// BOM para que Excel reconozca los acentos correctamente en Windows
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados
fputcsv($output, [
    'Fecha', 'Hora', 'Usuario', 'Tienda', 'Tipo Promo', 
    'Inicio', 'Fin', 'Comentarios', 'Supervisor', 'URL Foto', 
    'Area', 'Territorio', 'Holding'
]);

// Datos
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['fecha'],
        $row['hora'],
        $row['username'],
        $row['tienda'],
        $row['tipo_promo'],
        $row['vence_inicio'],
        $row['vence_fin'],
        $row['comentarios'],
        $row['supervisor'],
        $row['foto'],
        $row['area'],
        $row['territorio'],
        $row['holding']
    ]);
}

fclose($output);
exit();
?>
