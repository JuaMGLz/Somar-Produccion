<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    if(trim(strtolower($user->getPuesto())) != 'control'){
        header("Location: home.php");
        exit();
    }
}

// Obtener listas para sugerencias (opcional)
$categorias = $pdo->query("SELECT DISTINCT categoria FROM productos WHERE categoria != ''")->fetchAll(PDO::FETCH_COLUMN);
$subcategorias = $pdo->query("SELECT DISTINCT subcategoria FROM productos WHERE subcategoria != ''")->fetchAll(PDO::FETCH_COLUMN);
// Lista de cadenas basada en tu universo de tiendas
$cadenas = $pdo->query("SELECT DISTINCT holding FROM universo_tiendas WHERE holding != '' ORDER BY holding ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .card { border-radius: 20px; padding: 15px; }
        .input-field label { color: #0d47a1; }
        .multi-select-wrapper { border: 1px solid #9e9e9e; border-radius: 5px; padding: 10px; max-height: 200px; overflow-y: auto; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card z-depth-2">
                    <div class="card-content">
                        <span class="card-title blue-text text-darken-4"><b>Dar de Alta Producto(s)</b></span>
                        <p class="grey-text">Si seleccionas varias cadenas, se creará un registro para cada una.</p>
                        <hr>

                        <form action="procesos/guardar_producto_masivo.php" method="POST" style="margin-top:20px;">
                            <div class="row">
                                <div class="input-field col s12 m4">
                                    <input type="text" name="sku" id="sku" required>
                                    <label for="sku">SKU (Código)</label>
                                </div>
                                <div class="input-field col s12 m8">
                                    <input type="text" name="sku_desc" id="sku_desc" required>
                                    <label for="sku_desc">Descripción del Producto</label>
                                </div>

                                <div class="input-field col s12 m4">
                                    <select name="marca" class="browser-default" required style="border: 1px solid #9e9e9e;">
                                        <option value="SNMARCOS">SAN MARCOS</option>
                                        <option value="COMPETENCIA">COMPETENCIA</option>
                                    </select>
                                    <label class="active">Marca</label>
                                </div>

                                <div class="input-field col s12 m4">
                                    <input type="text" name="categoria" id="categoria" required list="list_cat">
                                    <label for="categoria">Categoría</label>
                                    <datalist id="list_cat">
                                        <?php foreach($categorias as $c) echo "<option value='$c'>"; ?>
                                    </datalist>
                                </div>

                                <div class="input-field col s12 m4">
                                    <input type="text" name="subcategoria" id="subcategoria" list="list_sub">
                                    <label for="subcategoria">Sub-Categoría</label>
                                    <datalist id="list_sub">
                                        <?php foreach($subcategorias as $s) echo "<option value='$s'>"; ?>
                                    </datalist>
                                </div>

                                <div class="col s12" style="margin-top:20px;">
                                    <label style="font-size: 1rem; color: #0d47a1;"><b>Selecciona las Cadenas (Holdings):</b></label>
                                    <div class="multi-select-wrapper">
                                        <?php foreach($cadenas as $cad): ?>
                                            <p>
                                                <label>
                                                    <input type="checkbox" name="cadenas[]" value="<?php echo $cad; ?>" class="filled-in" />
                                                    <span><?php echo $cad; ?></span>
                                                </label>
                                            </p>
                                        <?php endforeach; ?>
                                    </div>
                                    <p class="grey-text small">* Si no seleccionas ninguna, se guardará como 'GLOBAL'.</p>
                                </div>
                            </div>

                            <div class="center-align" style="margin-top:30px;">
                                <a href="admin_productos.php" class="btn grey darken-1 waves-effect">Cancelar</a>
                                <button type="submit" class="btn-large blue darken-4">
                                    Registrar Producto <i class="material-icons right">playlist_add</i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>