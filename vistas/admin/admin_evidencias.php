<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    if(trim(strtolower($user->getPuesto())) != 'control'){
        header("Location: home.php");
        exit();
    }
}

// Configuración de la carpeta
$directorio = '../evidencias/ejecucion/canjes/2026_1/'; 
$archivos_encontrados = [];
$filtro = isset($_GET['busqueda']) ? strtolower(trim($_GET['busqueda'])) : '';

// 1. Leer archivos de la carpeta físicamente
if (is_dir($directorio)) {
    if ($dh = opendir($directorio)) {
        while (($archivo = readdir($dh)) !== false) {
            if ($archivo != "." && $archivo != ".." && !is_dir($directorio . $archivo)) {
                
                // Aplicar filtro si existe
                if ($filtro == '' || strpos(strtolower($archivo), $filtro) !== false) {
                    $archivos_encontrados[] = [
                        'nombre' => $archivo,
                        'fecha'  => filemtime($directorio . $archivo), // Guardamos timestamp para ordenar
                        'tamano' => round(filesize($directorio . $archivo) / 1024, 2) . ' KB'
                    ];
                }
            }
        }
        closedir($dh);
    }
}

// Ordenar: Los más nuevos arriba
usort($archivos_encontrados, function($a, $b) {
    return $b['fecha'] - $a['fecha'];
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .search-container { background: white; padding: 25px; border-radius: 20px; margin-top: 20px; }
        .table-container { background: white; border-radius: 20px; margin-top: 20px; padding: 10px; }
        .btn-export { margin-left: 5px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="width: 95%;">
        <div class="row">
            <div class="col s12">
                <h4 class="blue-text text-darken-4">Explorador de Evidencias</h4>
            </div>
        </div>

        <div class="search-container z-depth-1">
            <form method="GET" action="">
                <div class="row" style="margin-bottom: 0;">
                    <div class="input-field col s12 m6">
                        <i class="material-icons prefix">search</i>
                        <input type="text" name="busqueda" id="busqueda" value="<?php echo htmlspecialchars($filtro); ?>">
                        <label for="busqueda">Palabra clave (Tienda, Usuario, Fecha...)</label>
                    </div>
                    <div class="col s12 m6" style="margin-top: 15px;">
                        <button type="submit" class="btn blue darken-4 waves-effect">
                            Filtrar <i class="material-icons right">filter_list</i>
                        </button>
                        <a href="admin_evidencias.php" class="btn-flat grey-text">Limpiar</a>
                        
                        <a href="exportar_excel_evidencias.php?busqueda=<?php echo $filtro; ?>" class="btn green darken-2 btn-export tooltipped" data-tooltip="Descargar Excel">
                            <i class="material-icons">description</i>
                        </a>
                        <a href="exportar_pdf_evidencias.php?busqueda=<?php echo $filtro; ?>" class="btn red darken-2 btn-export tooltipped" data-tooltip="Descargar PDF">
                            <i class="material-icons">picture_as_pdf</i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-container z-depth-1">
            <div class="card-content">
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>Nombre del Archivo</th>
                            <th>Fecha de Carga</th>
                            <th>Tamaño</th>
                            <th class="center">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($archivos_encontrados)): ?>
                            <tr><td colspan="4" class="center grey-text">No se encontraron archivos con el filtro: <b><?php echo $filtro; ?></b></td></tr>
                        <?php else: ?>
                            <?php foreach($archivos_encontrados as $arc): ?>
                            <tr>
                                <td style="font-size: 0.85rem; word-break: break-all;">
                                    <?php echo $arc['nombre']; ?>
                                </td>
                                <td><?php echo date("d/m/Y H:i:s", $arc['fecha']); ?></td>
                                <td><?php echo $arc['tamano']; ?></td>
                                <td class="center">
                                    <a href="<?php echo $directorio . $arc['nombre']; ?>" target="_blank" class="blue-text">
                                        <i class="material-icons">visibility</i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('.tooltipped');
            M.Tooltip.init(elems);
        });
    </script>

    <?php include("includes/footer.php"); ?>
</body>
</html>
