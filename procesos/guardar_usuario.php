<?php
include_once '../includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = $_POST['nombre'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $puesto   = $_POST['puesto'];
    $marca    = $_POST['marca'];

    try {
        $sql = "INSERT INTO usuarios (nombre, username, password, puesto, marca) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $username, $password, $puesto, $marca]);

        header("Location: ../admin_usuarios.php?res=ok");
    } catch (PDOException $e) {
        echo "Error al crear usuario: " . $e->getMessage();
    }
}