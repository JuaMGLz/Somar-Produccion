<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

// 1. CAPTURAR FILTROS (Igual que en el dashboard)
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

$stmt = $pdo->prepare("SELECT * FROM exhibiciones $where ORDER BY fecha ASC");
$stmt->execute($params);

// 3. CONFIGURAR CABECERAS PARA DESCARGA
$filename = "Reporte_Exhibiciones_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. GENERAR EL ARCHIVO
$output = fopen('php://output', 'w');

// Insertar BOM para que Excel en Windows reconozca UTF-8 (acentos y ñ)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados de la tabla
fputcsv($output, [
    'Fecha', 
    'Hora', 
    'Usuario', 
    'Tienda', 
    'Holding', 
    'Tipo Exhibicion', 
    'Observaciones', 
    'URL Fotografia', 
    'Area', 
    'Territorio', 
    'Region', 
    'Supervisor'
]);

// 5. VOLCAR LOS DATOS
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['fecha'],
        $row['hora'],
        $row['username'],
        $row['tienda'],
        $row['holding'],
        $row['tipo_exhibicion'],
        $row['comentarios'],
        $row['foto'],
        $row['area'],
        $row['territorio'],
        $row['subterritorio'], // Usado como región/subzona
        $row['supervisor']
    ]);
}

fclose($output);
exit();
?>
