<?php
include_once '../includes/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $sql = "DELETE FROM universo_tiendas WHERE id = ?";
        $pdo->prepare($sql)->execute([$id]);
        header("Location: ../admin_tiendas.php?res=deleted");
    } catch (PDOException $e) {
        die("Error al eliminar tienda: " . $e->getMessage());
    }
} else {
    header("Location: ../admin_tiendas.php");
}