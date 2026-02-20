<?php
include_once '../includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id         = $_POST['id'];
    $tienda     = $_POST['tienda'];
    $holding    = strtoupper($_POST['holding']);
    $territorio = $_POST['territorio'];
    $formato    = $_POST['formato'];
    $username   = $_POST['username']; // El ID de login (ej: prueba)

    try {
        $nombre_real = "";
        
        // 1. Buscamos el NOMBRE COMPLETO del usuario seleccionado en la tabla usuarios
        if (!empty($username)) {
            $qU = $pdo->prepare("SELECT nombre FROM usuarios WHERE username = ? LIMIT 1");
            $qU->execute([$username]);
            $user_data = $qU->fetch(PDO::FETCH_ASSOC);
            $nombre_real = ($user_data) ? $user_data['nombre'] : "";
        }

        // 2. Actualizamos la tabla universo_tiendas
        // Cambiamos 'supervisor' por 'nombre' según tu estructura
        $sql = "UPDATE universo_tiendas SET 
                tienda = ?, 
                holding = ?, 
                territorio = ?, 
                formato = ?, 
                username = ?, 
                nombre = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $tienda, 
            $holding, 
            $territorio, 
            $formato, 
            $username, 
            $nombre_real, // Aquí se guarda el nombre completo obtenido arriba
            $id
        ]);

        header("Location: ../admin_tiendas.php?res=updated");
    } catch (PDOException $e) {
        // Esto te mostrará el error detallado si alguna otra columna falla
        die("Error al actualizar: " . $e->getMessage());
    }
}