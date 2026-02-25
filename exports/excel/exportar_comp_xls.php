<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

// 1. CAPTURAR FILTROS DESDE EL DASHBOARD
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

// 3. EJECUTAR CONSULTA
$stmt = $pdo->prepare("SELECT * FROM competencia $where ORDER BY fecha ASC, hora ASC");
$stmt->execute($params);

// 4. CONFIGURAR CABECERAS PARA EXCEL (Formato CSV Seguro)
$filename = "Reporte_Inteligencia_Competencia_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 5. SALIDA DE DATOS
$output = fopen('php://output', 'w');

// BOM para compatibilidad total con Excel en Windows (UTF-8)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados del Reporte
fputcsv($output, [
    'Fecha', 
    'Hora', 
    'Usuario', 
    'Tienda', 
    'Cadena', 
    'Marca Competencia', 
    'Tipo de Actividad', 
    'Observaciones Detalladas', 
    'Link Evidencia Fotográfica', 
    'Territorio', 
    'Region/Zona', 
    'Supervisor Responsable'
]);

// 6. VOLCADO DE REGISTROS
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['fecha'],
        $row['hora'],
        $row['username'],
        $row['tienda'],
        $row['holding'],
        $row['marca_competencia'],
        $row['tipo_actividad'],
        $row['comentarios'],
        $row['foto'],
        $row['territorio'],
        $row['subterritorio'],
        $row['supervisor']
    ]);
}

fclose($output);
exit();
?>
