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
                return "https://rhmarketin.com/somar/" . $destino;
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

        return "https://rhmarketin.com/somar/" . $destino;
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

   
   // --- SECCIÓN DE GUARDADO DE INVENTARIO EN 0envioform.php ---


   
   
   
   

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

    // 4. DETALLE DE COMPETENCIA (Loop actualizado con Precio Promo)
    if (isset($_POST['ttl_c'])) {
        $ttl_c = (int)$_POST['ttl_c'];
        for ($j = 1; $j <= $ttl_c; $j++) {
            $nom_c = $_POST['comp_nombre' . $j] ?? '';
            $pre_c = $_POST['precio_c' . $j] ?? '';
            // NUEVO: Captura del precio oferta de competencia
            $pro_c = (!empty($_POST['promo_c' . $j])) ? $_POST['promo_c' . $j] : '0.00';

            // Guardamos si existe precio regular O precio oferta
            if ((!empty($pre_c) && $pre_c > 0) || (!empty($pro_c) && $pro_c > 0)) {
                $sqlComp = "INSERT INTO precios (
                    fecha, hora, username, tienda, marca, categoria, precio, promo, 
                    area, territorio, subterritorio, formato, supervisor, usuario_supervisor, holding
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $pdo->prepare($sqlComp)->execute([
                    $fecha, $hora,  $usuario, $tienda, $nom_c, $categoria, $pre_c, $pro_c,
                    $area, $territorio, $subterritorio, $formato, $supervisor, $sup_user, $holding
                ]);
            }
        }
    }

    header("Location: home.php?res=success&mod=Precios");
    exit();
    break;    
    
    
    case 'SOS':
    $tienda    = $_POST['tienda'] ?? '';
    $usuario   = $_POST['usuarioo'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $ttl_p     = $_POST['ttl_p'] ?? 0;
    $ttl_c     = $_POST['ttl_c'] ?? 0;
    $fecha     = date("Y-m-d");
    $hora      = date("H:i:s");

    try {
        // 1. Guardar productos Propios (SOMAR)
        for ($k = 1; $k <= $ttl_p; $k++) {
            $id_p   = $_POST['id_p'.$k];
            // Si el valor está vacío, lo convertimos a 0
            $frente = (!empty($_POST['frente'.$k])) ? intval($_POST['frente'.$k]) : 0;

            $stmt = $pdo->prepare("INSERT INTO sos (fecha, hora, username, tienda, categoria, id_producto, frentes, tipo) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$fecha, $hora, $usuario, $tienda, $categoria, $id_p, $frente, 'PROPIO']);
        }

        // 2. Guardar Competencia
        for ($m = 1; $m <= $ttl_c; $m++) {
            $nombre_c = $_POST['comp_nombre'.$m];
            $frente_c = (!empty($_POST['comp_frente'.$m])) ? intval($_POST['comp_frente'.$m]) : 0;

            $stmtC = $pdo->prepare("INSERT INTO sos (fecha, hora, username, tienda, categoria, nombre_competencia, frentes, tipo) VALUES (?,?,?,?,?,?,?,?)");
            $stmtC->execute([$fecha, $hora, $usuario, $tienda, $categoria, $nombre_c, $frente_c, 'COMPETENCIA']);
        }

        header("Location: home.php?res=success");
    } catch (PDOException $e) {
        die("Error SOS: " . $e->getMessage());
    }
    break;
    
    
    

    case 'SOS2':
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

    // NUEVO: Necesitamos el puesto del usuario logueado
    // Como este archivo no tiene el objeto $user (está en asistencias.php), 
    // lo consultamos rápido de la base de datos o lo tomamos de una sesión si la tienes.
    // Lo más seguro es consultarlo:
    $stmtUser = $pdo->prepare("SELECT puesto, nombre FROM usuarios WHERE username = ? LIMIT 1");
    $stmtUser->execute([$usuario]);
    $datosUsuario = $stmtUser->fetch(PDO::FETCH_ASSOC);
    $puesto_real = $datosUsuario['puesto'] ?? 'SIN PUESTO';
    $nombre_real = $datosUsuario['nombre'] ?? '';

    $patch = 'evidencias/asistencia/';
    if (!file_exists($patch)) { mkdir($patch, 0777, true); }

    $url_selfie = guardarFoto($_FILES['foto_selfie'], $patch, $usuario, $tienda, "SELFIE");
    if (empty($url_selfie)) { $url_selfie = "sin_foto"; }

    try {
        if ($act == 'Llegada a Tienda') {
            // Metadata de la tienda
            $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
            $st->execute([$tienda]);
            $T = $st->fetch(PDO::FETCH_ASSOC);

            // INSERT ACTUALIZADO: Usamos $puesto_real y $nombre_real obtenidos de la tabla usuarios
            $sql = $pdo->prepare("INSERT INTO asistencia (
                fecha, username, nombre, usuario_supervisor, supervisor, 
                puesto, canal, holding, tienda, hora_llegada, 
                coordenada_llegada, foto_llegada, activo, animo_entrada,
                area, territorio, subterritorio, formato, num_tienda, sap
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            $sql->execute([
                $fecha, 
                $usuario, 
                $nombre_real, // Nombre real del usuario
                $T['usuario_supervisor']??'', 
                $T['supervisor']??'', 
                $puesto_real, // Puesto real del usuario (Promotor/Supervisor)
                $T['canal']??'', 
                $T['holding']??'', 
                $tienda, 
                $hora, 
                $coord, 
                $url_selfie, 
                1, 
                $frase,
                $T['area']??'', 
                $T['territorio']??'', 
                $T['subterritorio']??'', 
                $T['formato']??'', 
                $T['num_tienda']??'', 
                $T['sap']??''
            ]);

        } else {
            // Lógica de Salida permanece igual
            $qH = $pdo->prepare("SELECT hora_llegada FROM asistencia WHERE id = ?");
            $qH->execute([$row_id]);
            $HL = $qH->fetchColumn();
            $estadia = ($HL) ? round((strtotime($hora) - strtotime($HL)) / 60) : 0;

            $sql = $pdo->prepare("UPDATE asistencia SET hora_salida=?, coordenada_salida=?, foto_salida=?, estadia=?, activo=0 WHERE id=?");
            $sql->execute([$hora, $coord, $url_selfie, $estadia, $row_id]);
        }
        header("Location: home.php?res=success");
        exit();
    } catch (PDOException $e) {
        die("Error SQL Asistencia: " . $e->getMessage());
    }
    break;

    case 'FotoAnaquel':
        $id_asis = $_POST['id_asistencia'];
        $paso    = $_POST['paso']; // ANTES o DESPUES
        
        $patch = 'evidencias/anaquel/';
        if (!file_exists($patch)) { mkdir($patch, 0777, true); }

        $url_foto = guardarFoto($_FILES['foto_evidencia'], $patch, $usuario, $tienda, $paso);

        try {
            if ($paso == "ANTES") {
                $sql = "UPDATE asistencia SET anaquel_antes = ? WHERE id = ?";
            } else {
                $sql = "UPDATE asistencia SET anaquel_despues = ? WHERE id = ?";
            }
            $pdo->prepare($sql)->execute([$url_foto, $id_asis]);

            header("Location: home.php?res=success&mod=Anaquel");
            exit();
        } catch (PDOException $e) {
            die("Error SQL Anaquel: " . $e->getMessage());
        }
        break;


    
    
    
    case 'Promociones':
    $tienda        = $_POST['tienda'] ?? '';
    $usuario       = $_POST['usuarioo'] ?? '';
    $tipo_promo    = $_POST['tipo_promo'] ?? '';
    $otro_tipo     = $_POST['otro_tipo'] ?? '';
    $vence_inicio  = $_POST['vence_inicio'] ?? '';
    $vence_fin     = $_POST['vence_fin'] ?? '';
    $comentarios   = $_POST['comentarios'] ?? '';
    
    // Si eligió "Otro", usamos ese valor
    if ($tipo_promo == 'Otro') { $tipo_promo = $otro_tipo; }

    $patch = 'evidencias/promociones/';
    if (!file_exists($patch)) { mkdir($patch, 0777, true); }

    $url_foto = guardarFoto($_FILES['foto_promo'], $patch, $usuario, $tienda, "PROMO");

    try {
        // 1. Obtener metadata de la tienda
        $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
        $st->execute([$tienda]);
        $T = $st->fetch(PDO::FETCH_ASSOC);

        // 2. Insertar en tabla 'promociones' (asegúrate de crear la tabla primero)
        $sql = "INSERT INTO promociones (
            fecha, hora, usuario, username, tienda, tipo_promo, vence_inicio, vence_fin, comentarios, foto,
            area, territorio, subterritorio, formato, supervisor, usuario_supervisor, holding
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
        $pdo->prepare($sql)->execute([
            $fecha, $hora, $usuario, $usuario, $tienda, $tipo_promo, $vence_inicio, $vence_fin, $comentarios, $url_foto,
            $T['area']??'', $T['territorio']??'', $T['subterritorio']??'', $T['formato']??'', $T['supervisor']??'', $T['usuario_supervisor']??'', $T['holding']??''
        ]);

        header("Location: home.php?res=success&mod=Promociones");
        exit();
    } catch (PDOException $e) {
        die("Error SQL Promociones: " . $e->getMessage());
    }
break;
    
    
    case 'Exhibiciones':
    $tienda      = $_POST['tienda'] ?? '';
    $usuario     = $_POST['usuarioo'] ?? '';
    $tipo        = $_POST['tipo_exhibicion'] ?? '';
    $otro        = $_POST['otro_exh'] ?? '';
    $obs         = $_POST['observaciones'] ?? '';
    
    if ($tipo == 'Otro') { $tipo = $otro; }

    $patch = 'evidencias/exhibiciones/';
    if (!file_exists($patch)) { mkdir($patch, 0777, true); }

    $url_foto = guardarFoto($_FILES['foto_exh'], $patch, $usuario, $tienda, "EXH");

    try {
        $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
        $st->execute([$tienda]);
        $T = $st->fetch(PDO::FETCH_ASSOC);

        // Definimos las 16 columnas
        $sql = "INSERT INTO exhibiciones (
            fecha, hora, usuario, username, tienda, 
            tipo_exhibicion, comentarios, foto, area, territorio, 
            subterritorio, formato, supervisor, usuario_supervisor, holding
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
        // Enviamos los 15 valores (eliminé un placeholder extra que sobraba o faltaba)
        // RECUERDA: El número de ? debe ser igual a los elementos del array de abajo.
        
        $pdo->prepare($sql)->execute([
            $fecha,                // 1
            $hora,                 // 2
            $usuario,              // 3
            $usuario,              // 4 (username)
            $tienda,               // 5
            $tipo,                 // 6
            $obs,                  // 7
            $url_foto,             // 8
            $T['area']??'',        // 9
            $T['territorio']??'',  // 10
            $T['subterritorio']??'', // 11
            $T['formato']??'',     // 12
            $T['supervisor']??'',  // 13
            $T['usuario_supervisor']??'', // 14
            $T['holding']??''      // 15
        ]);

        header("Location: home.php?res=success&mod=Exhibiciones");
        exit();
    } catch (PDOException $e) {
        // Esto te dirá si el error persiste
        die("Error SQL Exhibiciones: " . $e->getMessage());
    }
break;
    
    
    
    case 'Competencia':
    $tienda      = $_POST['tienda'] ?? '';
    $usuario     = $_POST['usuarioo'] ?? '';
    $marca       = $_POST['marca_competencia'] ?? '';
    $tipo        = $_POST['tipo_actividad'] ?? '';
    $otro        = $_POST['otro_comp'] ?? '';
    $obs         = $_POST['observaciones'] ?? '';
    
    if ($tipo == 'Otro') { $tipo = $otro; }

    $patch = 'evidencias/competencia/';
    if (!file_exists($patch)) { mkdir($patch, 0777, true); }

    $url_foto = guardarFoto($_FILES['foto_comp'], $patch, $usuario, $tienda, "COMP");

    try {
        $st = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
        $st->execute([$tienda]);
        $T = $st->fetch(PDO::FETCH_ASSOC);

        $sql = "INSERT INTO competencia (
            fecha, hora, usuario, username, tienda, 
            marca_competencia, tipo_actividad, comentarios, foto, area, 
            territorio, subterritorio, formato, supervisor, usuario_supervisor, holding
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
        $pdo->prepare($sql)->execute([
            $fecha, $hora, $usuario, $usuario, $tienda,
            $marca, $tipo, $obs, $url_foto, $T['area']??'',
            $T['territorio']??'', $T['subterritorio']??'', $T['formato']??'', $T['supervisor']??'', $T['usuario_supervisor']??'', $T['holding']??''
        ]);

        header("Location: home.php?res=success&mod=Competencia");
        exit();
    } catch (PDOException $e) {
        die("Error SQL Competencia: " . $e->getMessage());
    }
break;
    
    
    
    
    
    
    
}
?>