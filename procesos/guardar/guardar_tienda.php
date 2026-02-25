<?php
include_once '../includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tienda     = $_POST['tienda'];
    $holding    = strtoupper($_POST['holding']);
    $territorio = $_POST['territorio'];
    $formato    = $_POST['formato'];
    $username   = $_POST['username'];

    try {
        $nombre_real = "";
        if (!empty($username)) {
            $qU = $pdo->prepare("SELECT nombre FROM usuarios WHERE username = ? LIMIT 1");
            $qU->execute([$username]);
            $user_data = $qU->fetch(PDO::FETCH_ASSOC);
            $nombre_real = ($user_data) ? $user_data['nombre'] : "";
        }

        $sql = "INSERT INTO universo_tiendas (tienda, holding, territorio, formato, username, nombre) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tienda, $holding, $territorio, $formato, $username, $nombre_real]);

        header("Location: ../admin_tiendas.php?res=added");
    } catch (PDOException $e) {
        die("Error al crear tienda: " . $e->getMessage());
    }
}