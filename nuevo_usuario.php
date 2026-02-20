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


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:40px;">
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <div class="card border-radius-30">
                    <div class="card-content">
                        <span class="card-title center-align"><b>Crear Nuevo Usuario</b></span>
                        
                        <form action="procesos/guardar_usuario.php" method="POST">
                            <div class="input-field">
                                <i class="material-icons prefix">person</i>
                                <input type="text" name="nombre" id="nombre" required>
                                <label for="nombre">Nombre Completo</label>
                            </div>

                            <div class="input-field">
                                <i class="material-icons prefix">account_circle</i>
                                <input type="text" name="username" id="username" required>
                                <label for="username">Nombre de Usuario (Login)</label>
                            </div>

                            <div class="input-field">
                                <i class="material-icons prefix">lock</i>
                                <input type="password" name="password" id="password" required>
                                <label for="password">Contraseña</label>
                            </div>

                            <div class="input-field">
                                <i class="material-icons prefix">assignment_ind</i>
                                <select name="puesto" class="browser-default" required>
                                    <option value="" disabled selected>Selecciona Puesto</option>
                                    <option value="Promotor">Promotor</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Control">Control</option>
                                </select>
                            </div>

                            <div class="input-field">
                                <i class="material-icons prefix">label</i>
                                <input type="text" name="marca" id="marca" value="SOMAR" required>
                                <label for="marca" class="active">Marca Asignada</label>
                            </div>

                            <div class="center-align" style="margin-top:20px;">
                                <a href="admin_usuarios.php" class="btn grey lighten-1 black-text waves-effect">Cancelar</a>
                                <button type="submit" class="btn blue darken-4 waves-effect waves-light">Guardar Usuario</button>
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