<?php
// 1. Configuración de errores para ver qué pasa (solo para pruebas)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Definir la ruta absoluta para evitar errores de carpeta no encontrada
// Usamos __DIR__ para saber dónde está parado el script
$directorio ='../evidencias/ejecucion/canjes/2026_1/'; 
$filtro = isset($_GET['busqueda']) ? strtolower(trim($_GET['busqueda'])) : '';

// 3. Forzar descarga de Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Evidencias_" . date('Ymd') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

echo '<table border="1">
        <tr>
            <th style="background-color: #0d47a1; color: white;">Nombre del Archivo</th>
            <th style="background-color: #0d47a1; color: white;">Fecha de Modificacion</th>
            <th style="background-color: #0d47a1; color: white;">Tamano</th>
            <th style="background-color: #0d47a1; color: white;">Enlace Directo</th>
        </tr>';

// 4. Verificar si el directorio existe
if (is_dir($directorio)) {
    // Escaneamos el directorio
    $archivos = scandir($directorio);
    $contador = 0;

    foreach ($archivos as $archivo) {
        // Ignorar carpetas y archivos ocultos
        if ($archivo != "." && $archivo != ".." && !is_dir($directorio . $archivo)) {
            
            // Aplicar el mismo filtro que en la pantalla principal
            if ($filtro == '' || strpos(strtolower($archivo), $filtro) !== false) {
                $contador++;
                $ruta_completa = 'https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/evidencias/' . $archivo;
                
                echo '<tr>
                        <td>' . $archivo . '</td>
                        <td>' . date("d/m/Y H:i:s", filemtime($directorio . $archivo)) . '</td>
                        <td>' . round(filesize($directorio . $archivo) / 1024, 2) . ' KB</td>
                        <td>' . $ruta_completa . '</td>
                      </tr>';
            }
        }
    }
    
    if ($contador == 0) {
        echo '<tr><td colspan="4" style="text-align:center;">No se encontraron archivos que coincidan con: ' . $filtro . '</td></tr>';
    }

} else {
    // Si entra aquí, es que la ruta $directorio está mal definida
    echo '<tr><td colspan="4" style="color:red; text-align:center;">ERROR: No se encontro la carpeta en: ' . $directorio . '</td></tr>';
}

echo '</table>';