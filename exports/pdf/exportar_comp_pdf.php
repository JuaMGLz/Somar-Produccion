<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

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

$stmt = $pdo->prepare("SELECT * FROM competencia $where ORDER BY fecha DESC");
$stmt->execute($params);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inteligencia de Competencia</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; color: #333; }
        .no-print { 
            background: #ffebee; 
            padding: 15px; 
            border: 1px solid #ffcdd2; 
            margin-bottom: 20px; 
            border-radius: 8px; 
            text-align: center;
            color: #b71c1c;
            font-weight: bold;
        }
        .header { 
            text-align: center; 
            border-bottom: 5px solid #b71c1c; 
            padding-bottom: 15px; 
            margin-bottom: 30px; 
        }
        .header h1 { margin: 0; color: #b71c1c; text-transform: uppercase; letter-spacing: 1px; }
        .slide { 
            page-break-after: always; 
            border: 2px solid #f5f5f5; 
            border-radius: 15px; 
            padding: 25px; 
            margin-bottom: 30px;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .foto-container { 
            width: 100%; 
            height: 500px; 
            background: #fafafa; 
            border-radius: 10px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid #eee;
        }
        .foto-container img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .data-grid { width: 100%; border-collapse: collapse; }
        .data-grid td { padding: 12px; border-bottom: 1px solid #f0f0f0; vertical-align: top; }
        .label { font-weight: 800; color: #b71c1c; width: 25%; font-size: 13px; text-transform: uppercase; }
        .value { font-size: 15px; color: #222; }
        .badge-marca { 
            display: inline-block; 
            padding: 6px 15px; 
            background: #b71c1c; 
            color: white; 
            border-radius: 5px; 
            font-size: 16px; 
            font-weight: bold; 
            margin-bottom: 10px;
        }
        .tipo-actividad { color: #d32f2f; font-weight: bold; font-size: 18px; display: block; margin-bottom: 5px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .slide { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="no-print">
        <i class="material-icons">print</i> REPORTE LISTO: Selecciona "Guardar como PDF" en el menú de impresión.
    </div>

    <div class="header">
        <h1>Monitoreo de Actividades de Competencia</h1>
        <p>Análisis de Mercado del <b><?php echo $fecha_inicio; ?></b> al <b><?php echo $fecha_fin; ?></b></p>
    </div>

    <?php 
    $count = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
        $count++;
    ?>
    <div class="slide">
        <span class="badge-marca">MARCA: <?php echo htmlspecialchars($row['marca_competencia']); ?></span>
        <span class="tipo-actividad"><?php echo htmlspecialchars($row['tipo_actividad']); ?></span>
        
        <div class="foto-container">
            <img src="<?php echo $row['foto']; ?>" alt="Evidencia Competencia">
        </div>
        
        <table class="data-grid">
            <tr>
                <td class="label">Punto de Venta:</td>
                <td class="value"><b><?php echo htmlspecialchars($row['tienda']); ?></b> (<?php echo $row['holding']; ?>)</td>
                <td class="label">Fecha y Hora:</td>
                <td class="value"><?php echo date("d/m/Y", strtotime($row['fecha'])); ?> | <?php echo $row['hora']; ?></td>
            </tr>
            <tr>
                <td class="label">Ubicación:</td>
                <td class="value"><?php echo htmlspecialchars($row['territorio']); ?> - <?php echo htmlspecialchars($row['subterritorio']); ?></td>
                <td class="label">Reportado por:</td>
                <td class="value"><?php echo htmlspecialchars($row['supervisor']); ?></td>
            </tr>
            <tr>
                <td class="label">Detalle de Actividad:</td>
                <td class="value" colspan="3">
                    <?php echo !empty($row['comentarios']) ? nl2br(htmlspecialchars($row['comentarios'])) : '<i>Sin comentarios adicionales en el reporte.</i>'; ?>
                </td>
            </tr>
        </table>
    </div>
    <?php endwhile; ?>

    <?php if($count == 0): ?>
        <div style="text-align: center; margin-top: 50px; color: #999;">
            <h2>No se encontraron registros de competencia en este periodo.</h2>
        </div>
    <?php endif; ?>

</body>
</html>
