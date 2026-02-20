<?php
require('includes/fpdf.php'); // Asegúrate de tener esta librería en tu servidor

$directorio = 'evidencias/';
$filtro = isset($_GET['busqueda']) ? strtolower($_GET['busqueda']) : '';

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',12);
        $this->Cell(0,10,'LISTADO DE EVIDENCIAS EN SERVIDOR',0,1,'C');
        $this->Ln(5);
        $this->SetFillColor(13, 71, 161);
        $this->SetTextColor(255);
        $this->Cell(130,7,'Archivo',1,0,'C',true);
        $this->Cell(60,7,'Fecha',1,1,'C',true);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(0);

if (is_dir($directorio)) {
    $archivos = scandir($directorio);
    foreach ($archivos as $archivo) {
        if ($archivo != "." && $archivo != ".." && !is_dir($directorio . $archivo)) {
            if ($filtro == '' || strpos(strtolower($archivo), $filtro) !== false) {
                $pdf->Cell(130,6, substr($archivo, 0, 70), 1);
                $pdf->Cell(60,6, date("d/m/Y H:i", filemtime($directorio . $archivo)), 1, 1);
            }
        }
    }
}

$pdf->Output('D', 'Reporte_Evidencias.pdf');