<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
$holding = $_POST['holding'] ?? '';
$marca   = $_POST['marca'] ?? '';

// Filtro por subcategor��a y productos ��nicos (DISTINCT)
$stmt = $pdo->prepare("SELECT id, sku_desc, subcategoria FROM productos 
                       WHERE marca = ? AND cadena = ? 
                       GROUP BY sku_desc 
                       ORDER BY subcategoria ASC, sku_desc ASC");
$stmt->execute([$marca, $holding]);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$productos) {
    echo '<p class="center-align orange-text">No hay cat��logo disponible para esta marca en '.$holding.'.</p>';
    exit;
}

$sub_actual = "";
echo '<div class="row">';
foreach ($productos as $p) {
    if ($sub_actual != $p['subcategoria']) {
        $sub_actual = $p['subcategoria'];
        echo '<div class="col s12"><h6 class="subcat-title">' . ($sub_actual ?: "GENERAL") . '</h6></div>';
    }

    echo '
    <div class="col s12 m6">
        <div class="card-panel border-radius-10" style="padding:15px; border-left: 5px solid #004d40;">
            <label>
                <input type="checkbox" class="filled-in" name="p_id[]" value="'.$p['id'].'" id="check_'.$p['id'].'" onchange="mostrarInputs('.$p['id'].')" />
                <span class="black-text bold">'.$p['sku_desc'].'</span>
            </label>
            <div id="box_'.$p['id'].'" style="display:none; margin-top:15px;">
                <div class="row" style="margin-bottom:0;">
                    <div class="input-field col s6">
                        <input type="number" name="cant_'.$p['id'].'" id="cant_'.$p['id'].'" min="0" placeholder="0" class="input-cantidad">
                        <label class="active">Cantidad</label>
                    </div>
                    <div class="col s6">
                        <select name="ubic_'.$p['id'].'" class="browser-default" style="border-radius:10px; border:1px solid #ccc; height:35px;">
                            <option value="ANAQUEL">Anaquel</option>
                            <option value="BODEGA">Bodega</option>
                            <option value="EXHIBICION">Exhibici��n</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>';
}
echo '</div>';
echo '<button type="submit" class="btn-large teal darken-4 border-radius-30" style="width:100%; margin-bottom:30px;">GUARDAR INVENTARIO</button>';
