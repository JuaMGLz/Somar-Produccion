<?php
include_once '../includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sku          = $_POST['sku'];
    $sku_desc     = $_POST['sku_desc'];
    $marca        = $_POST['marca'];
    $categoria    = strtoupper($_POST['categoria']);
    $subcategoria = strtoupper($_POST['subcategoria']);
    $cadenas_sel  = $_POST['cadenas'] ?? []; // Array de checkboxes

    try {
        $pdo->beginTransaction();

        $sql = "INSERT INTO productos (sku, sku_desc, marca, categoria, subcategoria, cadena) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if (empty($cadenas_sel)) {
            // Si no seleccionó ninguna, se guarda una vez como GLOBAL o vacío
            $stmt->execute([$sku, $sku_desc, $marca, $categoria, $subcategoria, 'GLOBAL']);
        } else {
            // Si seleccionó varias, iteramos y creamos un registro por cada una
            foreach ($cadenas_sel as $cad) {
                $stmt->execute([$sku, $sku_desc, $marca, $categoria, $subcategoria, $cad]);
            }
        }

        $pdo->commit();
        header("Location: ../admin_productos.php?res=added_bulk");
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error al registrar productos: " . $e->getMessage());
    }
}