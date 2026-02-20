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

// Consultar todos los usuarios
$query = $pdo->query("SELECT * FROM usuarios ORDER BY nombre ASC");
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .admin-container { margin-top: 30px; }
        .btn-floating { margin-bottom: 20px; }
        .card { border-radius: 15px; }
        thead { background-color: #f5f5f5; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container admin-container">
        <div class="row">
            <div class="col s12">
                <h4 class="blue-text text-darken-4">Gestión de Usuarios</h4>
                <p>Perfil: <b><?php echo $user->getNombre(); ?> (Control)</b></p>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <a href="nuevo_usuario.php" class="btn-floating btn-large waves-effect waves-light blue darken-4 tooltipped" data-position="right" data-tooltip="Agregar Usuario">
                    <i class="material-icons">person_add</i>
                </a>

                <div class="card">
                    <div class="card-content">
                        <table class="highlight responsive-table">
                            <thead>
                                <tr>
                                    <th>Nombre Completo</th>
                                    <th>Username</th>
                                    <th>Puesto</th>
                                    <th>Marca</th>
                                    <th class="center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($usuarios as $u): ?>
                                <tr>
                                    <td><?php echo $u['nombre']; ?></td>
                                    <td><?php echo $u['username']; ?></td>
                                    <td><?php echo $u['puesto']; ?></td>
                                    <td><?php echo $u['marca']; ?></td>
                                    <td class="center">
                                        <a href="editar_usuario.php?id=<?php echo $u['id']; ?>" class="blue-text tooltipped" data-tooltip="Editar">
                                            <i class="material-icons">edit</i>
                                        </a>
                                        <a href="#!" onclick="confirmarEliminar(<?php echo $u['id']; ?>, '<?php echo $u['nombre']; ?>')" class="red-text tooltipped" data-tooltip="Eliminar">
                                            <i class="material-icons">delete</i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmarEliminar(id, nombre) {
            if(confirm("¿Estás seguro de eliminar al usuario " + nombre + "? Esta acción no se puede deshacer.")) {
                window.location.href = "procesos/eliminar_usuario.php?id=" + id;
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('.tooltipped');
            M.Tooltip.init(elems);
        });
    </script>

    <?php include("includes/footer.php"); ?>
</body>
</html>