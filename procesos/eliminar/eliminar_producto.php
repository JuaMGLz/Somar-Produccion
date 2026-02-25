<?php
include_once '../includes/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Preparamos la eliminación por ID único
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        // Redirigimos con un mensaje de éxito
        header("Location: ../admin_productos.php?res=deleted");
    } catch (PDOException $e) {
        // En caso de error (por ejemplo, integridad referencial)
        die("Error al eliminar el producto: " . $e->getMessage());
    }
} else {
    // Si se accede al archivo sin ID, regresamos al catálogo
    header("Location: ../admin_productos.php");
}