<?php
date_default_timezone_set('America/Mexico_City');
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tienda'])) {
    $tienda  = $_POST['tienda'];
    $usuario = $_POST['usuario'];
    $total   = $_POST['ttl'];
    $fecha   = date("Y-m-01"); // Se registra al primer día del mes o fecha actual según prefieras
    $hoy     = date("Y-m-d");
    $hora    = date("H:i:s");

    try {
        $pdo->beginTransaction();

        for ($i = 1; $i <= $total; $i++) {
            // Solo procesamos si el checkbox está marcado
            if (isset($_POST['a' . $i])) {
                $id_producto = $_POST['a' . $i];
                $cantidad    = $_POST['b' . $i];
                $ubicacion   = $_POST['t' . $i];

                $sql = "INSERT INTO reporte_inventarios 
                        (tienda, username, id_producto, cantidad, ubicacion, fecha, hora) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $tienda,
                    $usuario,
                    $id_producto,
                    $cantidad,
                    $ubicacion,
                    $hoy,
                    $hora
                ]);
            }
        }

        $pdo->commit();
        // Redirección con éxito
        header("Location: ../reporte_inventario.php?status=success");

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error crítico en el registro: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
}
