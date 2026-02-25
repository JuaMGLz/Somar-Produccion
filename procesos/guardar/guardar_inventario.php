<?php
/**
 * PROCESADOR DE INVENTARIO - 31 COLUMNAS
 * Ubicaci�n: procesos/guardar_inventario.php
 */
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
date_default_timezone_set('America/Mexico_City');

if ($_POST) {
    $tienda_nombre = $_POST['tienda'] ?? '';
    $username      = $_POST['usuario'] ?? '';
    $p_seleccionados = $_POST['p_id'] ?? [];
    
    $fecha = date("Y-m-d");
    $hora  = date("H:i:s");
    $semana = date("W"); 
    $folio  = "INV-" . date("Ymd") . "-" . rand(100, 999);

    try {
        $pdo->beginTransaction();

        // 1. OBTENER DATOS DEL USUARIO (Jerarqu�a corregida)
        $stmtU = $pdo->prepare("SELECT nombre, username_supervisor AS usuario_supervisor, nombre_supervisor FROM usuarios WHERE username = ? LIMIT 1");
        $stmtU->execute([$username]);
        $u = $stmtU->fetch(PDO::FETCH_ASSOC);

        // 2. OBTENER DATOS DE LA TIENDA
        $stmtT = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ? LIMIT 1");
        $stmtT->execute([$tienda_nombre]);
        $t = $stmtT->fetch(PDO::FETCH_ASSOC);

        foreach ($p_seleccionados as $id_p) {
            // 3. OBTENER DATOS DEL PRODUCTO
            $stmtP = $pdo->prepare("SELECT * FROM productos WHERE id = ? LIMIT 1");
            $stmtP->execute([$id_p]);
            $prod = $stmtP->fetch(PDO::FETCH_ASSOC);

            $cantidad  = $_POST['cant_' . $id_p] ?? 0;
            $ubicacion = $_POST['ubic_' . $id_p] ?? 'ANAQUEL';

            // 4. INSERTAR EN LAS 31 COLUMNAS
            $sql = "INSERT INTO inventarios (
                folio, fecha, hora, semana, username, nombre, usuario_supervisor, supervisor, 
                marca_R, area, territorio, subterritorio, canal, holding, formato, 
                num_tienda, sap, tienda, gerente, distrito, cluster, decil, 
                marca, categoria, subcategoria, sku, sku_desc, cantidad, ubicacion
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $folio, $fecha, $hora, $semana, $username, $u['nombre'] ?? '', $u['usuario_supervisor'] ?? '', $u['supervisor'] ?? '',
                $prod['marca'] ?? '', $t['area'] ?? '', $t['territorio'] ?? '', $t['subterritorio'] ?? '', $t['canal'] ?? '', $t['holding'] ?? '', $t['formato'] ?? '',
                $t['num_tienda'] ?? '', $t['sap'] ?? '', $t['tienda'] ?? '', $t['gerente'] ?? '', $t['distrito'] ?? '', $t['cluster'] ?? '', $t['decil'] ?? '',
                $prod['marca'] ?? '', $prod['categoria'] ?? '', $prod['subcategoria'] ?? '', $prod['sku'] ?? '', $prod['sku_desc'] ?? '', $cantidad, $ubicacion
            ]);
        }

        $pdo->commit();
        header("Location: ../home.php?res=success");
    } catch (Exception $e) {
        if($pdo->inTransaction()) $pdo->rollBack();
        die("Error en guardado masivo: " . $e->getMessage());
    }
}
