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

$stmt = $pdo->prepare("SELECT * FROM exhibiciones $where ORDER BY fecha DESC");
$stmt->execute($params);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Exhibiciones Adicionales</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; margin: 0; padding: 20px; color: #333; background-color: #fff; }
        .no-print { 
            background: #e8eaf6; 
            padding: 15px; 
            border: 1px solid #c5cae9; 
            margin-bottom: 20px; 
            border-radius: 8px; 
            text-align: center;
            color: #1a237e;
        }
        .header { 
            text-align: center; 
            border-bottom: 4px solid #1a237e; 
            padding-bottom: 15px; 
            margin-bottom: 30px; 
        }
        .header h1 { margin: 0; color: #1a237e; text-transform: uppercase; font-size: 24px; }
        .slide { 
            page-break-after: always; 
            border: 2px solid #eeeeee; 
            border-radius: 12px; 
            padding: 25px; 
            margin-bottom: 30px;
            background: #ffffff;
        }
        .foto-box { 
            width: 100%; 
            height: 550px; 
            background: #f5f5f5; 
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
            margin-bottom: 20px;
        }
        .foto-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 10px; border-bottom: 1px solid #f0f0f0; vertical-align: top; }
        .label { font-weight: bold; color: #1a237e; width: 25%; font-size: 14px; text-transform: uppercase; }
        .val { font-size: 15px; color: #444; }
        .chip { 
            display: inline-block; 
            padding: 4px 12px; 
            background: #1a237e; 
            color: white; 
            border-radius: 20px; 
            font-size: 14px; 
            font-weight: bold; 
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .slide { border: 1px solid #ddd; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="no-print">
        <p><b>Vista Previa del Reporte:</b> El diálogo de impresión se abrirá automáticamente. 
        Asegúrate de seleccionar <b>"Guardar como PDF"</b> o la impresora de tu preferencia.</p>
    </div>

    <div class="header">
        <h1>Reporte Fotográfico de Exhibiciones Adicionales</h1>
        <p><b>Periodo de consulta:</b> <?php echo $fecha_inicio; ?> al <?php echo $fecha_fin; ?></p>
    </div>

    <?php 
    $total = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
        $total++;
    ?>
    <div class="slide">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <span class="chip"><?php echo htmlspecialchars($row['tipo_exhibicion']); ?></span>
            <span style="color: #999; font-size: 12px;">ID Registro: #<?php echo $row['id']; ?></span>
        </div>

        <div class="foto-box">
            <img src="<?php echo $row['foto']; ?>" alt="Evidencia de Exhibición">
        </div>
        
        <table class="data-table">
            <tr>
                <td class="label">Tienda / Cadena:</td>
                <td class="val"><b><?php echo htmlspecialchars($row['tienda']); ?></b> (<?php echo $row['holding']; ?>)</td>
                <td class="label">Fecha Captura:</td>
                <td class="val"><?php echo date("d-m-Y", strtotime($row['fecha'])); ?> <?php echo $row['hora']; ?></td>
            </tr>
            <tr>
                <td class="label">Región / Territorio:</td>
                <td class="val"><?php echo htmlspecialchars($row['territorio']); ?> / <?php echo htmlspecialchars($row['subterritorio']); ?></td>
                <td class="label">Supervisor:</td>
                <td class="val"><?php echo htmlspecialchars($row['supervisor']); ?></td>
            </tr>
            <tr>
                <td class="label">Observaciones:</td>
                <td class="val" colspan="3">
                    <?php echo !empty($row['comentarios']) ? htmlspecialchars($row['comentarios']) : '<i>Sin observaciones adicionales.</i>'; ?>
                </td>
            </tr>
        </table>
    </div>
    <?php endwhile; ?>

    <?php if($total == 0): ?>
        <div style="text-align: center; margin-top: 100px;">
            <h3>No se encontraron exhibiciones con los filtros seleccionados.</h3>
        </div>
    <?php endif; ?>

</body>
</html>
