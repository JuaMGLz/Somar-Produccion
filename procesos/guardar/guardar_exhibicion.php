<?php
/**
 * PROCESADOR DE GUARDADO DE EXHIBICIONES - CON SOPORTE DE FOTO
 * Ubicación: procesos/guardar_exhibicion.php
 */
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
date_default_timezone_set('America/Mexico_City');

if ($_POST) {
    // 1. Recolección de datos
    $tienda    = $_POST['tienda'] ?? NULL;
    $usuario   = $_POST['usuario'] ?? NULL;
    $tipo      = $_POST['tipo_exhibicion'] ?? NULL;
    $capacidad = $_POST['capacidad'] ?? 0;
    $fecha_ins = $_POST['fecha_inst'] ?? NULL;
    $obs       = $_POST['observaciones'] ?? NULL;
    $hora_rep  = date("H:i:s");
    
    $productos_str = isset($_POST['productos']) ? implode(", ", $_POST['productos']) : "";

    // 2. Manejo de la Fotografía
    $nombre_foto = ""; 
    if (isset($_FILES['foto_exhibicion']) && $_FILES['foto_exhibicion']['error'] === 0) {
        $extension = pathinfo($_FILES['foto_exhibicion']['name'], PATHINFO_EXTENSION);
        // Generamos un nombre único para evitar que se sobrescriban
        $nombre_foto = "EXH_" . $usuario . "_" . date("Ymd_His") . "." . $extension;
        $ruta_destino = "../fotos_exhibiciones/" . $nombre_foto;
        
        // Verificamos/Creamos la carpeta de destino
        if (!file_exists('../fotos_exhibiciones/')) {
            mkdir('../fotos_exhibiciones/', 0777, true);
        }
        
        move_uploaded_file($_FILES['foto_exhibicion']['tmp_name'], $ruta_destino);
    }

    try {
        // SQL con la nueva columna 'foto' incluida
        $sql = "INSERT INTO reporte_exhibiciones (
                    tienda, 
                    username, 
                    tipo_exhibicion, 
                    capacidad_producto, 
                    fecha_instalacion, 
                    productos_seleccionados, 
                    foto, 
                    observaciones,
                    hora
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // Ejecución con los 9 parámetros (incluyendo la foto)
        $res = $stmt->execute([
            $tienda, 
            $usuario, 
            $tipo, 
            $capacidad, 
            $fecha_ins, 
            $productos_str, 
            $nombre_foto, // <--- Ahora sí se guarda el nombre del archivo
            $obs,
            $hora_rep
        ]);

        if ($res) {
            header("Location: ../home.php?res=success");
        } else {
            echo "Error: No se pudo completar el registro.";
        }

    } catch (PDOException $e) {
        die("Error de SQL: " . $e->getMessage());
    }
}
