<?php
/**
 * MOTOR DE REGISTRO DE ASISTENCIA
 * Ubicación: procesos/registro_asistencia_db.php
 */
date_default_timezone_set('America/Mexico_City');
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Captura de datos del formulario
    $tienda  = $_POST['tienda'] ?? null;
    $usuario = $_POST['usuario'] ?? null;
    $coords  = $_POST['coordenadas'] ?? '0,0';
    $tipo    = $_POST['tipo_registro'] ?? null; // 'entrada' o 'salida'
    $hoy     = date("Y-m-d");
    $ahora   = date("H:i:s");

    if (!$tienda || !$usuario || !$tipo) {
        die("Error: Datos incompletos para el registro.");
    }

    // 2. Procesamiento de la fotografía
    $ruta_db = "fotos/no-photo.png"; // Valor por defecto
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombre_foto = "AST_" . time() . "_" . $usuario . "." . $ext;
        
        // Subimos un nivel para llegar a la carpeta fotos/ desde procesos/
        if(move_uploaded_file($_FILES['foto']['tmp_name'], "../fotos/" . $nombre_foto)){
            $ruta_db = "fotos/" . $nombre_foto;
        }
    }

    try {
        if ($tipo == 'entrada') {
            // A. Obtener PUESTO del usuario (de la tabla usuarios)
            $stmtU = $pdo->prepare("SELECT puesto FROM usuarios WHERE username = ? LIMIT 1");
            $stmtU->execute([$usuario]);
            $uData = $stmtU->fetch(PDO::FETCH_ASSOC);

            // B. Obtener DATOS DE TIENDA (del universo_tiendas)
            // Solo usamos campos existentes confirmados
            $stmtT = $pdo->prepare("SELECT supervisor, area, territorio, holding, formato 
                                    FROM universo_tiendas 
                                    WHERE tienda = ? AND username = ? LIMIT 1");
            $stmtT->execute([$tienda, $usuario]);
            $inf = $stmtT->fetch(PDO::FETCH_ASSOC);

            if (!$inf) {
                die("Error: La tienda no se encuentra asignada en el Universo.");
            }

            // C. Inserción final en la tabla asistencia
            $sql = "INSERT INTO asistencia (
                        fecha, username, puesto, supervisor, area, 
                        territorio, holding, formato, tienda, 
                        hora_llegada, coordenada_llegada, foto_llegada
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $hoy, 
                $usuario, 
                $uData['puesto'], 
                $inf['supervisor'], 
                $inf['area'], 
                $inf['territorio'], 
                $inf['holding'], 
                $inf['formato'], 
                $tienda, 
                $ahora, 
                $coords, 
                $ruta_db
            ]);

        } else {
            // D. Registro de SALIDA (Update)
            $sql = "UPDATE asistencia SET 
                        hora_salida = ?, 
                        coordenada_salida = ?, 
                        foto_salida = ? 
                    WHERE username = ? AND tienda = ? AND fecha = ? AND hora_salida IS NULL";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $ahora, 
                $coords, 
                $ruta_db, 
                $usuario, 
                $tienda, 
                $hoy
            ]);
        }

        // 3. Retorno a la vista principal
        header("Location: ../reporte_asistencia.php?res=ok");
        exit();

    } catch (Exception $e) {
        die("Error de Congruencia en DB: " . $e->getMessage());
    }
} else {
    // Si alguien intenta entrar directamente al archivo sin POST
    header("Location: ../reporte_asistencia.php");
    exit();
}
