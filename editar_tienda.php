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

// Verificar si viene un ID válido
if(!isset($_GET['id'])){ header("Location: admin_tiendas.php"); exit(); }

$id_tienda = $_GET['id'];

// 1. Obtener datos actuales de la tienda
$qT = $pdo->prepare("SELECT * FROM universo_tiendas WHERE id = ?");
$qT->execute([$id_tienda]);
$t = $qT->fetch(PDO::FETCH_ASSOC);

if(!$t){ echo "Tienda no encontrada"; exit(); }

// 2. Obtener lista de usuarios (Promotores) para la asignación de ruta
$promotores = $pdo->query("SELECT username, nombre FROM usuarios WHERE puesto = 'Promotor' ORDER BY nombre ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .card { border-radius: 20px; padding: 10px; }
        .input-field label { color: #0d47a1; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:30px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card z-depth-2">
                    <div class="card-content">
                        <span class="card-title blue-text text-darken-4"><b>Editar Información de Tienda</b></span>
                        <p class="grey-text">ID de Tienda: #<?php echo $t['id']; ?></p>
                        <hr>

                        <form action="procesos/actualizar_tienda.php" method="POST" style="margin-top:20px;">
                            <input type="hidden" name="id" value="<?php echo $t['id']; ?>">

                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix">store</i>
                                    <input type="text" name="tienda" id="tienda" value="<?php echo $t['tienda']; ?>" required>
                                    <label for="tienda" class="active">Nombre de la Tienda</label>
                                </div>

                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix">business</i>
                                    <input type="text" name="holding" id="holding" value="<?php echo $t['holding']; ?>" required style="text-transform: uppercase;">
                                    <label for="holding" class="active">Cadena (Holding)</label>
                                </div>

                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">map</i>
                                    <input type="text" name="territorio" id="territorio" value="<?php echo $t['territorio']; ?>">
                                    <label for="territorio" class="active">Territorio</label>
                                </div>

                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">layers</i>
                                    <input type="text" name="formato" id="formato" value="<?php echo $t['formato']; ?>">
                                    <label for="formato" class="active">Formato</label>
                                </div>

                                <div class="input-field col s12 m4">
                                    <i class="material-icons prefix">person_pin</i>
                                    <select name="username" class="browser-default" style="margin-left: 3rem; width: calc(100% - 3rem); border: 1px solid #9e9e9e;">
                                        <option value="">-- Sin Asignar --</option>
                                        <?php foreach($promotores as $p): ?>
                                            <option value="<?php echo $p['username']; ?>" <?php echo ($t['username'] == $p['username']) ? 'selected' : ''; ?>>
                                                <?php echo $p['nombre']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="active" style="margin-top: -30px;">Usuario Asignado (Ruta)</label>
                                </div>
                            </div>

                            <div class="row" style="margin-top:20px;">
                                <div class="col s12 center-align">
                                    <a href="admin_tiendas.php" class="btn grey darken-1 waves-effect">Cancelar</a>
                                    <button type="submit" class="btn blue darken-4 waves-effect waves-light">
                                        Guardar Cambios <i class="material-icons right">save</i>
                                    </button>
                                </div>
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