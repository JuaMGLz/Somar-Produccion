<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once '../core/user.php';
include_once '../core/user_session.php';

$userSession = new UserSession();
$user = new User();

if(!isset($_SESSION['user'])){ exit("Sesión no válida"); }
$user->setUser($userSession->getCurrentUser());

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capturamos solo lo que realmente tenemos
    $tienda      = $_POST['tienda'];
    $monto_total = $_POST['monto_total'];
    $monto_marca = $_POST['monto_marca'];
    $username    = $user->getUser();
    $nombre_u    = $user->getNombre();

    // Procesar Foto con nombre único
    $img_nombre = "VNT_" . date("Ymd_His") . "_" . $username . ".jpg";
    $ruta_destino = "../evidencias/" . $img_nombre;

    if (move_uploaded_file($_FILES['foto_ticket']['tmp_name'], $ruta_destino)) {
        try {
            // Eliminamos id_tienda de la inserción para evitar el error de integridad
            $sql = "INSERT INTO reporte_ventas (tienda, username, nombre_promotor, monto_ticket_total, monto_venta_marca, foto_ticket, fecha, hora) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $tienda, 
                $username, 
                $nombre_u, 
                $monto_total, 
                $monto_marca, 
                $img_nombre, 
                date("Y-m-d"), 
                date("H:i:s")
            ]);

            header("Location: ../home.php?res=success");
        } catch (PDOException $e) {
            // Imprime el error exacto para depurar si algo más falla
            die("Error en DB: " . $e->getMessage());
        }
    } else {
        die("Error al subir la fotografía a la carpeta evidencias.");
    }
}
