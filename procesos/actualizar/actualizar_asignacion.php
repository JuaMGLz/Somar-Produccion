<?php
/**
 * ACTUALIZADOR DE ASIGNACIÓN INTEGRAL
 * Ubicación: procesos/actualizar_asignacion.php
 */
include_once '../includes/conexion.php';

header('Content-Type: application/json');

try {
    $id_tienda = $_POST['id'] ?? null;
    $username  = $_POST['usuario'] ?? ''; // El username del promotor seleccionado

    if (!$id_tienda) {
        echo json_encode(['status' => 'error', 'message' => 'ID de tienda no recibido']);
        exit;
    }

    // Inicializamos variables vacías por si se desasigna la tienda
    $nombre_promotor = "";
    $u_supervisor    = "";
    $n_supervisor    = "";

    if (!empty($username)) {
        // 1. Buscamos la información completa del usuario y su supervisor asignado
        // Ajusta los nombres de las columnas 'username_supervisor' y 'nombre_supervisor' 
        // si en tu tabla de usuarios se llaman diferente.
        $stmtU = $pdo->prepare("SELECT nombre, username_supervisor, nombre_supervisor FROM usuarios WHERE username = ? LIMIT 1");
        $stmtU->execute([$username]);
        $userData = $stmtU->fetch(PDO::FETCH_ASSOC);

        if ($userData) {
            $nombre_promotor = $userData['nombre'];
            $u_supervisor    = $userData['username_supervisor'];
            $n_supervisor    = $userData['nombre_supervisor'];
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Usuario no encontrado']);
            exit;
        }
    }

    // 2. Actualizamos los 4 campos en universo_tiendas para mantener la integridad
    $sql = "UPDATE universo_tiendas SET 
                username = ?, 
                nombre = ?, 
                username_supervisor = ?, 
                nombre_supervisor = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $res = $stmt->execute([
        $username,
        $nombre_promotor,
        $u_supervisor,
        $n_supervisor, // Aquí asumo que tu columna en universo_tiendas se llama 'supervisor' para el nombre
        $id_tienda
    ]);

    if ($res) {
        echo json_encode([
            'status' => 'success', 
            'message' => 'Jerarquía actualizada: ' . ($nombre_promotor ?: 'Tienda liberada')
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al actualizar base de datos']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de SQL: ' . $e->getMessage()]);
}