<?php
include_once '../includes/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $pdo->prepare($sql)->execute([$id]);
    
    header("Location: ../admin_usuarios.php?res=del");
}