<?php
// 1. Configuración de errores para diagnóstico
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once 'includes/conexion.php';
date_default_timezone_set('America/Mexico_City');

// --- 2. FUNCIÓN DE PROCESAMIENTO DE IMÁGENES INTEGRADA ---
function guardarFoto($file, $patch, $usuario, $tienda, $tipo) {
    if (isset($file) && $file['error'] == 0) {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        // Limpiamos el nombre de la tienda para el nombre del archivo
        $tienda_limpia = preg_replace('/[^A-Za-z0-9]/', '', $tienda);
        $nombrearchivo = time() . "_" . $tienda_limpia . "_" . $tipo . ".jpg";
        $destino = $patch . $nombrearchivo;
        $rutaTemporal = $file['tmp_name'];
        
        // Detección de formato para evitar errores de librería GD
        if ($file['type'] == 'image/png' || $extension == 'png') {
            $foto_original = @imagecreatefrompng($rutaTemporal);
        } elseif ($file['type'] == 'image/gif' || $extension == 'gif') {
            $foto_original = @imagecreatefromgif($rutaTemporal);
        } else {
            $foto_original = @imagecreatefromjpeg($rutaTemporal);
        }

        // Si la librería GD no puede procesar el archivo, lo movemos tal cual
        if (!$foto_original) {
            if(move_uploaded_file($rutaTemporal, $destino)){
                return "http://matchcontrol.com.mx/" . $destino;
            }
            return "";
        }

        // Redimensionamiento a 800px de ancho (Optimizado para web)
        $ancho_orig = imagesx($foto_original);
        $alto_orig = imagesy($foto_original);
        $ancho_final = 800; 
        $alto_final = ($alto_orig / $ancho_orig) * $ancho_final;
        
        $lienzo = imagecreatetruecolor($ancho_final, $alto_final);
        
        // Preservar transparencia si es necesario antes de convertir a JPG
        imagecopyresampled($lienzo, $foto_original, 0, 0, 0, 0, $ancho_final, $alto_final, $ancho_orig, $alto_orig);
        
        // Guardamos como JPG con calidad 70 para ahorrar espacio
        imagejpeg($lienzo, $destino, 70); 
        
        imagedestroy($foto_original);
        imagedestroy($lienzo);

        return "http://matchcontrol.com.mx/" . $destino;
    }
    return "";
}

// 3. Variables Globales
$reporte = $_POST['reporte'] ?? '';
$fecha   = date("Y-m-d");
$hora    = date("H:i:s");
$usuario = $_POST['usuarioo'] ?? ''; // Cambiado para coincidir con el form
$tienda  = $_POST['tienda'] ?? '';

switch ($reporte) {

    case 'Inventarios':
        $ttl = (int)$_POST['ttl'];
        for ($i = 1; $i <= $ttl; $i++) {
            $id_p  = $_POST['a' . $i] ?? ''; 
            $cant  = $_POST['b' . $i] ?? ''; 
            $tipo  = $_POST['t' . $i] ?? ''; 
            $cad   = $_POST['c' . $i] ?? ''; 

            if ($id_p != "" && $cant != "") {
                $cP = $pdo->prepare("SELECT sku_desc FROM productos WHERE id = ?");
                $cP->execute([$id_p]);
                $p = $cP->fetch();
                $desc = "SNMARCOS - " . $p['sku_desc'] . " ($tipo) Cad: $cad";

                $sql = "INSERT INTO capturas (fecha, hora, username, tienda, marca_R, cantidad, reporte) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $pdo->prepare($sql)->execute([$fecha, $hora, $usuario, $tienda, $desc, $cant, 'Inventario']);
            }
        }
        header("Location: home.php?res=success&mod=Inventarios");
        break;

    case 'Agotados':
        $ttl = (int)$_POST['ttl'];
        if ($ttl > 0) {
            for ($i = 1; $i <= $ttl; $i++) {
                $id_p = $_POST['a' . $i] ?? '';
                if ($id_p != "") {
                    $cP = $pdo->prepare("SELECT sku_desc FROM productos WHERE id = ?");
                    $cP->execute([$id_p]);
                    $p = $cP->fetch();
                    
                    $sql = "INSERT INTO agotados (fecha, hora, username, tienda, sku_desc, agotado) VALUES (?, ?, ?, ?, ?, ?)";
                    $pdo->prepare($sql)->execute([$fecha, $hora, $usuario, $tienda, $p['sku_desc'], 'SI']);
                }
            }
        } else {
            $sql = "INSERT INTO agotados (fecha, hora, username, tienda, sku_desc, agotado) VALUES (?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$fecha, $hora, $usuario, $tienda, 'TODO EL CATALOGO', 'NO']);
        }
        header("Location: home.php?res=success&mod=Agotados");
        break;

    
    case 'Precios':
    $categoria = $_POST['categoria'] ?? 'General';
    $tienda    = $_POST['tienda'] ?? '';
    $usuario   = $_POST['username'] ?? '';
    $fecha     = date("Y-m-d");
    $hora      = date("H:i:s");

    // 1. BUSCAR METADATA DE LA TIENDA (Para llenar área, territorio, supervisor, etc.)
    $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
    $st->execute([$tienda]);
    $T = $st->fetch(PDO::FETCH_ASSOC);

    // Extraemos los valores para evitar que se pierdan en el loop
    $area           = $T['area'] ?? '';
    $territorio     = $T['territorio'] ?? '';
    $subterritorio  = $T['subterritorio'] ?? '';
    $formato        = $T['formato'] ?? '';
    $supervisor     = $T['supervisor'] ?? '';
    $sup_user       = $T['usuario_supervisor'] ?? '';
    $holding        = $T['holding'] ?? '';

    // 2. REGISTRO EN CAPTURAS (Log de actividad)
    $sqlLog = "INSERT INTO capturas (fecha, hora, username, tienda, marca_R, categoria, reporte) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sqlLog)->execute([$fecha, $hora, $usuario, $tienda, 'SAN MARCOS', $categoria, 'Precios']);

    // 3. DETALLE DE PRODUCTOS PROPIOS (Loop)
    if (isset($_POST['ttl_p'])) {
        $ttl_p = (int)$_POST['ttl_p'];
        for ($i = 1; $i <= $ttl_p; $i++) {
            if (isset($_POST['check_p' . $i])) {
                $id_p   = $_POST['id_p' . $i];
                $precio = $_POST['precio_p' . $i];
                $promo  = (!empty($_POST['promo_p' . $i])) ? $_POST['promo_p' . $i] : '0.00';
                
                $cP = $pdo->prepare("SELECT sku_desc, sku FROM productos WHERE id = ?");
                $cP->execute([$id_p]);
                $p = $cP->fetch();

                // INSERT con toda la metadata
                $sqlPre = "INSERT INTO precios (
                    fecha, hora, username, tienda, marca, categoria, sku, sku_desc, precio, promo, 
                    area, territorio, subterritorio, formato, supervisor, usuario_supervisor, holding
                ) VALUES (?, ?, ?,  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $pdo->prepare($sqlPre)->execute([
                    $fecha, $hora,  $usuario, $tienda, 'SAN MARCOS', $categoria, 
                    $p['sku'], $p['sku_desc'], $precio, $promo,
                    $area, $territorio, $subterritorio, $formato, $supervisor, $sup_user, $holding
                ]);
            }
        }
    }

    // 4. DETALLE DE COMPETENCIA (Loop)
    if (isset($_POST['ttl_c'])) {
        $ttl_c = (int)$_POST['ttl_c'];
        for ($j = 1; $j <= $ttl_c; $j++) {
            $nom_c = $_POST['comp_nombre' . $j] ?? '';
            $pre_c = $_POST['precio_c' . $j] ?? '';

            if (!empty($pre_c) && $pre_c > 0) {
                $sqlComp = "INSERT INTO precios (
                    fecha, hora, username, tienda, marca, categoria, precio, 
                    area, territorio, subterritorio, formato, supervisor, usuario_supervisor, holding
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $pdo->prepare($sqlComp)->execute([
                    $fecha, $hora,  $usuario, $tienda, $nom_c, $categoria, $pre_c,
                    $area, $territorio, $subterritorio, $formato, $supervisor, $sup_user, $holding
                ]);
            }
        }
    }

    header("Location: home.php?res=success&mod=Precios");
    exit();
    break;
    
    
    

    case 'SOS':
        $categoria = $_POST['categoria'] ?? 'General';
        $ttl_p = (int)$_POST['ttl_p'];
        for ($i = 1; $i <= $ttl_p; $i++) {
            $id_p   = $_POST['id_p' . $i] ?? '';
            $frente = $_POST['frente' . $i] ?? '';
            if ($frente !== "") {
                $cP = $pdo->prepare("SELECT sku_desc FROM productos WHERE id = ?");
                $cP->execute([$id_p]);
                $p = $cP->fetch();
                $desc = "SAN MARCOS - " . $p['sku_desc'];

                $sql = "INSERT INTO capturas (fecha, hora, username, tienda, marca_R, categoria, cantidad, reporte) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $pdo->prepare($sql)->execute([$fecha, $hora, $usuario, $tienda, $desc, $categoria, $frente, 'SOS']);
            }
        }
        $ttl_c = (int)$_POST['ttl_c'];
        for ($j = 1; $j <= $ttl_c; $j++) {
            $nom_c = $_POST['comp_nombre' . $j] ?? '';
            $fre_c = $_POST['comp_frente' . $j] ?? '';
            if ($fre_c !== "") {
                $sql = "INSERT INTO capturas (fecha, hora, username, tienda, marca_R, categoria, cantidad, reporte) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $pdo->prepare($sql)->execute([$fecha, $hora, $usuario, $tienda, $nom_c, $categoria, $fre_c, 'SOS']);
            }
        }
        header("Location: home.php?res=success&mod=SOS");
        break;

    
    case 'Asistencia':
        $act     = $_POST['act'] ?? '';
        $row_id  = $_POST['row'] ?? 0;
        $frase   = $_POST['frase_v'] ?? '';
        $coord   = $_POST['coord'] ?? '0,0';

        $patch = '../evidencias/asistencia/';
        if (!file_exists($patch)) { mkdir($patch, 0777, true); }

        // Procesar Selfie
        $url_selfie = guardarFoto($_FILES['foto_selfie'], $patch, $usuario, $tienda, "ENTRADA");
        if (empty($url_selfie)) { $url_selfie = "sin_foto"; }

        try {
            if ($act == 'Llegada a Tienda') {
                // 1. Buscamos TODOS los datos en universo_tiendas
                $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
                $st->execute([$tienda]);
                $T = $st->fetch(PDO::FETCH_ASSOC);

                // 2. Mapeo de variables (Ajusta el nombre entre corchetes si en tu tabla se llaman distinto)
                $nombre         = $T['nombre'] ?? '';
                $sup_user       = $T['usuario_supervisor'] ?? '';
                $sup_nom        = $T['supervisor'] ?? '';
                $puesto         = $T['puesto'] ?? '';
                $canal          = $T['canal'] ?? '';
                $holding        = $T['holding'] ?? '';
                
                // NUEVOS CAMPOS QUE SOLICITASTE:
                $area           = $T['area'] ?? '';
                $territorio     = $T['territorio'] ?? '';
                $subterritorio  = $T['subterritorio'] ?? '';
                $formato        = $T['formato'] ?? '';
                $num_tienda     = $T['num_tienda'] ?? '';
                $sap            = $T['sap'] ?? '';

                // 3. INSERT con todos los campos (Asegúrate que las columnas en la tabla 'asistencia' existan)
                $sql = $pdo->prepare("INSERT INTO asistencia (
                    fecha, username, nombre, usuario_supervisor, supervisor, 
                    puesto, canal, holding, tienda, hora_llegada, 
                    coordenada_llegada, foto_llegada, activo, animo_entrada,
                    area, territorio, subterritorio, formato, num_tienda, sap
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                $sql->execute([
                    $fecha, $usuario, $nombre, $sup_user, $sup_nom, 
                    $puesto, $canal, $holding, $tienda, $hora, 
                    $coord, $url_selfie, 1, $frase,
                    $area, $territorio, $subterritorio, $formato, $num_tienda, $sap
                ]);

            } else {
                // ... (Lógica de salida se mantiene igual)
                $url_anaquel = guardarFoto($_FILES['foto_anaquel'], $patch, $usuario, $tienda, "SALIDA");
                if (empty($url_anaquel)) { $url_anaquel = "sin_foto_anaquel"; }

                $qH = $pdo->prepare("SELECT hora_llegada FROM asistencia WHERE id = ?");
                $qH->execute([$row_id]);
                $HL = $qH->fetchColumn();
                $estadia = ($HL) ? round((strtotime($hora) - strtotime($HL)) / 60) : 0;

                $sql = $pdo->prepare("UPDATE asistencia SET hora_salida=?, coordenada_salida=?, foto_salida=?, anaquel_despues=?, estadia=?, activo=0 WHERE id=?");
                $sql->execute([$hora, $coord, $url_selfie, $url_anaquel, $estadia, $row_id]);
            }

            header("Location: home.php?res=success");
            exit();

        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
        break;
    
    
    
    
    
}
?>