<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

$fecha_inicio = $_POST['f_inicio'] ?? date("Y-m-01");
$fecha_fin    = $_POST['f_fin'] ?? date("Y-m-d");
$f_area       = $_POST['f_area'] ?? '';
$f_cadena     = $_POST['f_cadena'] ?? '';
$f_territorio = $_POST['f_territorio'] ?? ''; 
$f_supervisor = $_POST['f_supervisor'] ?? '';

$params = [$fecha_inicio, $fecha_fin];
$where = " WHERE fecha BETWEEN ? AND ? ";
if ($f_area != '') { $where .= " AND area = ?"; $params[] = $f_area; }
if ($f_cadena != '') { $where .= " AND holding = ?"; $params[] = $f_cadena; }
if ($f_territorio != '') { $where .= " AND territorio = ?"; $params[] = $f_territorio; }
if ($f_supervisor != '') { $where .= " AND supervisor = ?"; $params[] = $f_supervisor; }

$stmt = $pdo->prepare("SELECT * FROM promociones $where ORDER BY fecha DESC");
$stmt->execute($params);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Promociones</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 3px solid #4a148c; padding-bottom: 10px; margin-bottom: 20px; }
        .slide { 
            page-break-after: always; 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 20px;
            text-align: center;
        }
        .foto-container { height: 500px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #f9f9f9; border-radius: 5px; }
        .foto { max-width: 100%; max-height: 100%; object-fit: contain; }
        .info-table { width: 100%; margin-top: 15px; border-collapse: collapse; text-align: left; }
        .info-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; color: #4a148c; width: 30%; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print();"> <div class="no-print" style="background: #fff3e0; padding: 15px; border: 1px solid #ffe0b2; margin-bottom: 20px; border-radius: 5px;">
        <b>Instrucciones:</b> Se ha abierto la ventana de impresión. Selecciona <b>"Guardar como PDF"</b> en el destino de la impresora para generar tu reporte.
    </div>

    <div class="header">
        <h1>REPORTE FOTOGRÁFICO DE PROMOCIONES</h1>
        <p>Periodo: <?php echo $fecha_inicio; ?> al <?php echo $fecha_fin; ?></p>
    </div>

    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <div class="slide">
        <h2 style="color: #4a148c; margin-top: 0;"><?php echo htmlspecialchars($row['tipo_promo']); ?></h2>
        <div class="foto-container">
            <img src="<?php echo $row['foto']; ?>" class="foto">
        </div>
        
        <table class="info-table">
            <tr>
                <td class="label">Tienda:</td>
                <td><?php echo htmlspecialchars($row['tienda']); ?> (<?php echo $row['holding']; ?>)</td>
                <td class="label">Fecha:</td>
                <td><?php echo $row['fecha']; ?></td>
            </tr>
            <tr>
                <td class="label">Vigencia:</td>
                <td>Del <?php echo $row['vence_inicio']; ?> al <?php echo $row['vence_fin']; ?></td>
                <td class="label">Supervisor:</td>
                <td><?php echo htmlspecialchars($row['supervisor']); ?></td>
            </tr>
            <tr>
                <td class="label">Comentarios:</td>
                <td colspan="3"><?php echo htmlspecialchars($row['comentarios']); ?></td>
            </tr>
        </table>
    </div>
    <?php endwhile; ?>

</body>
</html>
