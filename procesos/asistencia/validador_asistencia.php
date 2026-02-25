<?php
error_reporting(0);
date_default_timezone_set('America/Mexico_City');

if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php')) {
    die('<p class="red-text center">Error: No se encuentra el archivo de conexión.</p>');
}

include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

$usuario = $_POST['usuario'] ?? '';
$accion  = $_POST['accion'] ?? '';
$tienda_post = $_POST['tienda'] ?? '';
$hoy     = date("Y-m-d");

if (empty($usuario)) { 
    die('<p class="red-text center">Error: Sesión de usuario no detectada.</p>'); 
}

try {
    // 1. Obtener frase aleatoria de la tabla 'frases'
    $stmtFrase = $pdo->query("SELECT frase FROM frases ORDER BY RAND() LIMIT 1");
    $frase_db  = $stmtFrase->fetch(PDO::FETCH_ASSOC);
    $frase_mostrar = $frase_db['frase'] ?? "Confirmo que mi ubicación y hora son reales.";

    // 2. Revisar si hay visita activa hoy
    $stmtActiva = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND hora_salida IS NULL LIMIT 1");
    $stmtActiva->execute([$usuario, $hoy]);
    $activa = $stmtActiva->fetch(PDO::FETCH_ASSOC);

    echo '<div class="center-align">';

    if ($activa) {
        // --- CASO: SALIDA ---
        echo '<p class="orange-text bold" style="font-size:1.2rem;">VISITA EN CURSO</p>';
        echo '<h5 class="bold">'.$activa['tienda'].'</h5>';
        echo '<input type="hidden" name="tienda" value="'.$activa['tienda'].'">';
        echo '<input type="hidden" name="tipo_registro" value="salida">';
        echo '<div class="file-field input-field">
                <div class="btn orange darken-3"><span>Foto Salida</span><input type="file" name="foto" accept="image/*" capture="camera" required></div>
                <div class="file-path-wrapper"><input class="file-path validate" type="text"></div>
              </div>';
        echo '<p><label><input type="checkbox" class="filled-in" required /><span>'.$frase_mostrar.'</span></label></p>';
        echo '<button type="submit" class="btn-large red darken-2 w-100 border-radius-30">REGISTRAR SALIDA</button>';

    } else {
        // --- CASO: ENTRADA O SELECCIÓN ---
        if ($accion == 'REVISAR_INICIO') {
            echo '<div class="input-field">';
            echo '<select id="tienda_select" class="browser-default" onchange="seleccionarTienda()" style="border: 1px solid #9e9e9e; border-radius:30px; padding:10px; width:100%;">';
            echo '<option value="" disabled selected>--- Selecciona Tienda ---</option>';
            
            $stmtT = $pdo->prepare("SELECT DISTINCT tienda FROM universo_tiendas WHERE username = ? ORDER BY tienda ASC");
            $stmtT->execute([$usuario]);
            while($t = $stmtT->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.htmlspecialchars($t['tienda']).'">'.htmlspecialchars($t['tienda']).'</option>';
            }
            echo '</select></div>';
            echo '<p class="grey-text">Selecciona un punto de venta para iniciar.</p>';
        } else {
            echo '<p class="blue-text bold">PUNTO SELECCIONADO:</p><h5 class="bold">'.$tienda_post.'</h5>';
            echo '<input type="hidden" name="tienda" value="'.$tienda_post.'">';
            echo '<input type="hidden" name="tipo_registro" value="entrada">';
            echo '<div class="file-field input-field">
                    <div class="btn blue darken-3"><span>Foto Entrada</span><input type="file" name="foto" accept="image/*" capture="camera" required></div>
                    <div class="file-path-wrapper"><input class="file-path validate" type="text"></div>
                  </div>';
            echo '<p><label><input type="checkbox" class="filled-in" required /><span>'.$frase_mostrar.'</span></label></p>';
            echo '<button type="submit" class="btn-large green darken-2 w-100 border-radius-30">REGISTRAR ENTRADA</button>';
            echo '<br><br><a href="javascript:location.reload()" class="grey-text"><u>Cambiar tienda</u></a>';
        }
    }
    echo '</div>';

} catch (PDOException $e) {
    // Si hay error de base de datos, lo mostramos para depurar
    echo '<p class="red-text center">Error de base de datos: ' . $e->getMessage() . '</p>';
}
?>
