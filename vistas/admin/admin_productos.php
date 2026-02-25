<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    if(trim(strtolower($user->getPuesto())) != 'control'){
        header("Location: home.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

// --- LÓGICA DE FILTROS ---
$f_marca = $_GET['f_marca'] ?? '';
$f_cat   = $_GET['f_cat'] ?? '';
$f_sub   = $_GET['f_sub'] ?? '';
$f_busqueda = $_GET['f_busqueda'] ?? '';

$where = " WHERE 1=1 ";
$params = [];

if ($f_marca != '') { $where .= " AND marca = ? "; $params[] = $f_marca; }
if ($f_cat != '')   { $where .= " AND categoria = ? "; $params[] = $f_cat; }
if ($f_sub != '')   { $where .= " AND subcategoria = ? "; $params[] = $f_sub; }
if ($f_busqueda != '') {
    $where .= " AND (sku_desc LIKE ? OR sku LIKE ?) "; 
    $params[] = "%".$f_busqueda."%";
    $params[] = "%".$f_busqueda."%";
}

$query = $pdo->prepare("SELECT * FROM productos $where ORDER BY marca DESC, categoria ASC, subcategoria ASC, sku_desc ASC");
$query->execute($params);
$productos = $query->fetchAll(PDO::FETCH_ASSOC);

// Listas para filtros dinámicos
$marcas = $pdo->query("SELECT DISTINCT marca FROM productos WHERE marca != '' ORDER BY marca ASC")->fetchAll();
$categorias = $pdo->query("SELECT DISTINCT categoria FROM productos WHERE categoria != '' ORDER BY categoria ASC")->fetchAll();
$subcategorias = $pdo->query("SELECT DISTINCT subcategoria FROM productos WHERE subcategoria != '' ORDER BY subcategoria ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .filter-section { background: #fff; padding: 20px; border-radius: 15px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
        .brand-badge { padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.75rem; text-transform: uppercase; }
        .sm-badge { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .comp-badge { background-color: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }
        .cat-text { font-size: 0.85rem; color: #546e7a; }
        th { background-color: #f8f9fa; color: #263238; font-size: 0.8rem; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="width: 95%; margin-top:20px;">
        <h4 class="blue-text text-darken-4"><i class="material-icons left">inventory</i> Catálogo Maestro de Productos</h4>

        <div class="filter-section z-depth-1">
            <form method="GET" action="">
                <div class="row" style="margin-bottom: 0;">
                    <div class="input-field col s12 m2">
                        <select name="f_marca" class="browser-default">
                            <option value="">Marca</option>
                            <?php foreach($marcas as $m): ?>
                                <option value="<?php echo $m['marca']; ?>" <?php echo ($f_marca == $m['marca']) ? 'selected' : ''; ?>><?php echo $m['marca']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-field col s12 m2">
                        <select name="f_cat" class="browser-default">
                            <option value="">Categoría</option>
                            <?php foreach($categorias as $c): ?>
                                <option value="<?php echo $c['categoria']; ?>" <?php echo ($f_cat == $c['categoria']) ? 'selected' : ''; ?>><?php echo $c['categoria']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-field col s12 m2">
                        <select name="f_sub" class="browser-default">
                            <option value="">Sub-Categoría</option>
                            <?php foreach($subcategorias as $s): ?>
                                <option value="<?php echo $s['subcategoria']; ?>" <?php echo ($f_sub == $s['subcategoria']) ? 'selected' : ''; ?>><?php echo $s['subcategoria']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-field col s12 m4">
                        <input type="text" name="f_busqueda" placeholder="Buscar por SKU o Descripción..." value="<?php echo $f_busqueda; ?>">
                    </div>
                    <div class="col s12 m2 center-align">
                        <button type="submit" class="btn blue darken-4 waves-effect" style="width:100%">
                            <i class="material-icons">search</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card" style="border-radius:15px;">
            <div class="card-content">
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>Marca</th>
                            <th>Descripción del Producto</th>
                            <th>Categoría / Sub-Categoría</th>
                            <th>SKU</th>
                            <th>Cadena</th>
                            <th class="center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($productos as $p): ?>
                        <tr>
                            <td>
                                <span class="brand-badge <?php echo ($p['marca'] == 'SOMAR') ? 'sm-badge' : 'comp-badge'; ?>">
                                    <?php echo $p['marca']; ?>
                                </span>
                            </td>
                            <td><b style="font-size: 0.9rem;"><?php echo $p['sku_desc']; ?></b></td>
                            <td class="cat-text">
                                <b><?php echo $p['categoria']; ?></b><br>
                                <span class="blue-grey-text lighten-3"><?php echo $p['subcategoria'] ?: '---'; ?></span>
                            </td>
                            <td><small class="grey-text"><?php echo $p['sku']; ?></small></td>
                            <td><?php echo $p['cadena'] ?: 'Global'; ?></td>
                            <td class="center">
                                <a href="editar_producto.php?id=<?php echo $p['id']; ?>" class="blue-text"><i class="material-icons">edit</i></a>
                                <a href="#!" onclick="eliminarProducto(<?php echo $p['id']; ?>, '<?php echo $p['sku_desc']; ?>')" class="red-text"><i class="material-icons">delete</i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="fixed-action-btn">
        <a href="nuevo_producto.php" class="btn-floating btn-large green darken-2">
            <i class="material-icons">add</i>
        </a>
    </div>

    <script>
        function eliminarProducto(id, nombre) {
            if(confirm("¿Seguro que deseas eliminar '" + nombre + "'?")) {
                window.location.href = "procesos/eliminar_producto.php?id=" + id;
            }
        }
    </script>
    <?php include("includes/footer.php"); ?>
</body>
</html>
