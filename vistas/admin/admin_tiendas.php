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
}

// Captura de filtros
$f_holding   = $_GET['f_holding'] ?? '';
$f_territorio = $_GET['f_territorio'] ?? '';
$f_usuario    = $_GET['f_usuario'] ?? ''; 
$f_busqueda   = $_GET['f_busqueda'] ?? '';

$where = " WHERE 1=1 ";
$params = [];

if ($f_holding != '') { $where .= " AND holding = ? "; $params[] = $f_holding; }
if ($f_territorio != '') { $where .= " AND territorio = ? "; $params[] = $f_territorio; }
// CAMBIO AQU�0�1: Usamos username en lugar de usuario_asignado
if ($f_usuario != '') { $where .= " AND username = ? "; $params[] = $f_usuario; }

if ($f_busqueda != '') {
    $where .= " AND (tienda LIKE ? OR holding LIKE ?) "; 
    $params[] = "%".$f_busqueda."%";
    $params[] = "%".$f_busqueda."%";
}

try {
    // Consulta principal
    $tiendas_q = $pdo->prepare("SELECT * FROM universo_tiendas $where ORDER BY tienda ASC");
    $tiendas_q->execute($params);
    $resTiendas = $tiendas_q->fetchAll(PDO::FETCH_ASSOC);

    // Listas para los selectores de filtros
    $holdings = $pdo->query("SELECT DISTINCT holding FROM universo_tiendas WHERE holding IS NOT NULL AND holding != '' ORDER BY holding ASC")->fetchAll();
    $territorios = $pdo->query("SELECT DISTINCT territorio FROM universo_tiendas WHERE territorio IS NOT NULL AND territorio != '' ORDER BY territorio ASC")->fetchAll();
    
    // Lista de usuarios (Promotores) para el filtro
    $promotores = $pdo->query("SELECT username, nombre FROM usuarios WHERE puesto = 'Promotor' ORDER BY nombre ASC")->fetchAll();

} catch (PDOException $e) {
    die("<div class='container'><h5 class='red-text'>Error de Base de Datos</h5><p>".$e->getMessage()."</p></div>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <style>
        .filter-section { background: #fff; padding: 20px; border-radius: 15px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
        .user-badge { background: #e3f2fd; color: #1565c0; padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; font-weight: bold; border: 1px solid #bbdefb; }
        th { background-color: #f5f5f5; color: #455a64; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="width: 95%; margin-top:20px;">
        <h4 class="blue-text text-darken-4">Panel de Control: Tiendas</h4>

        <div class="filter-section z-depth-1">
            <form method="GET" action="">
                <div class="row" style="margin-bottom: 0;">
                    <div class="input-field col s12 m3">
                        <select name="f_holding" class="browser-default">
                            <option value="">Cadenas (Todas)</option>
                            <?php foreach($holdings as $h): ?>
                                <option value="<?php echo $h['holding']; ?>" <?php echo ($f_holding == $h['holding']) ? 'selected' : ''; ?>><?php echo $h['holding']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="input-field col s12 m3">
                        <select name="f_usuario" class="browser-default">
                            <option value="">Usuarios (Todos)</option>
                            <?php foreach($promotores as $p): ?>
                                <option value="<?php echo $p['username']; ?>" <?php echo ($f_usuario == $p['username']) ? 'selected' : ''; ?>>
                                    <?php echo $p['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="input-field col s12 m2">
                        <select name="f_territorio" class="browser-default">
                            <option value="">Territorio (Todo)</option>
                            <?php foreach($territorios as $t): ?>
                                <option value="<?php echo $t['territorio']; ?>" <?php echo ($f_territorio == $t['territorio']) ? 'selected' : ''; ?>><?php echo $t['territorio']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="input-field col s12 m3">
                        <input type="text" name="f_busqueda" placeholder="Buscar Tienda..." value="<?php echo $f_busqueda; ?>">
                    </div>

                    <div class="col s12 m1 center-align">
                        <button type="submit" class="btn-floating btn-large blue darken-4 waves-effect tooltipped" data-tooltip="Buscar">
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
                            <th>Tienda</th>
                            <th>Cadena</th>
                            <th>Territorio</th>
                            <th>Ruta / Usuario</th>
                            <th class="center">Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($resTiendas as $t): ?>
                        <tr>
                            <td><b><?php echo $t['tienda']; ?></b></td>
                            <td><?php echo $t['holding']; ?></td>
                            <td><?php echo $t['territorio']; ?></td>
                            <td>
                                <?php if(!empty($t['username'])): ?>
                                    <span class="user-badge"><i class="material-icons tiny left">person</i><?php echo $t['username']; ?></span>
                                <?php else: ?>
                                    <span class="grey-text"><i>Sin Asignar</i></span>
                                <?php endif; ?>
                            </td>
                            <td class="center">
                                <a href="editar_tienda.php?id=<?php echo $t['id']; ?>" class="blue-text"><i class="material-icons">edit</i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>
