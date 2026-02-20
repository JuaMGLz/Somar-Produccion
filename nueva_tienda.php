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

// Lista de usuarios para asignar ruta inicial
$promotores = $pdo->query("SELECT username, nombre FROM usuarios WHERE puesto = 'Promotor' ORDER BY nombre ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card border-radius-30 z-depth-2">
                    <div class="card-content">
                        <span class="card-title blue-text text-darken-4"><b>Registrar Nueva Tienda</b></span>
                        <form action="procesos/guardar_tienda.php" method="POST">
                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix">store</i>
                                    <input type="text" name="tienda" id="tienda" required>
                                    <label for="tienda">Nombre de la Tienda (Ej: Walmart Tepeyac)</label>
                                </div>
                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix">business</i>
                                    <input type="text" name="holding" id="holding" required style="text-transform: uppercase;">
                                    <label for="holding">Cadena / Holding (Ej: SORIANA)</label>
                                </div>
                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">map</i>
                                    <input type="text" name="territorio" id="territorio">
                                    <label for="territorio">Territorio / Estado</label>
                                </div>
                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">layers</i>
                                    <input type="text" name="formato" id="formato">
                                    <label for="formato">Formato (Ej: Express, Súper)</label>
                                </div>
                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">person_pin</i>
                                    <select name="username" class="browser-default" style="margin-left: 3rem; width: calc(100% - 3rem);">
                                        <option value="">-- Sin Asignar --</option>
                                        <?php foreach($promotores as $p): ?>
                                            <option value="<?php echo $p['username']; ?>"><?php echo $p['nombre']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="active" style="margin-top: -30px;">Asignar a Ruta</label>
                                </div>
                            </div>
                            <div class="center-align" style="margin-top:30px;">
                                <a href="admin_tiendas.php" class="btn grey darken-1 waves-effect">Cancelar</a>
                                <button type="submit" class="btn-large blue darken-4 waves-effect waves-light">
                                    Crear Tienda <i class="material-icons right">add_business</i>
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