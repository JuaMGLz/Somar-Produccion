<?php
/**
 * PROCESADOR DE ALTA DE TIENDA
 * Ubicación: procesos/guardar_nueva_tienda.php
 */
include_once '../includes/conexion.php';

// Establecemos cabecera JSON para responder al AJAX de la vista
header('Content-Type: application/json');

try {
    // 1. Validar que los datos mínimos existan
    if (empty($_POST['tienda']) || empty($_POST['num_tienda'])) {
        echo json_encode(['status' => 'error', 'message' => 'Faltan campos obligatorios (Nombre o Número de tienda)']);
        exit;
    }

    // 2. Preparar los datos (limpieza básica)
    $tienda      = trim($_POST['tienda']);
    $num_tienda  = trim($_POST['num_tienda']);
    $holding     = $_POST['holding'] ?? '';
    $formato     = $_POST['formato'] ?? '';
    $canal       = $_POST['canal'] ?? '';
    $area        = $_POST['area'] ?? '';
    $territorio  = $_POST['territorio'] ?? '';
    $sap         = $_POST['sap'] ?? ''; // Agregamos SAP por si lo incluyes en el modal

    // 3. Insertar en la tabla universo_tiendas
    // Nota: Dejamos el username y nombre_usuario vacíos para que Control los asigne después en la tabla
    $sql = "INSERT INTO universo_tiendas (
                tienda, 
                num_tienda, 
                holding, 
                formato, 
                canal, 
                area, 
                territorio, 
                sap
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $res = $stmt->execute([
        $tienda,
        $num_tienda,
        $holding,
        $formato,
        $canal,
        $area,
        $territorio,
        $sap
    ]);

    if ($res) {
        echo json_encode(['status' => 'success', 'message' => 'Tienda registrada correctamente']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No se pudo insertar en la base de datos']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de SQL: ' . $e->getMessage()]);
}