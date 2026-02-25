<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
} else {
    header("Location: index.php");
    exit();
}

// 1. Buscamos la tienda donde el usuario tiene una sesión abierta HOY
$check = $pdo->prepare("SELECT id, tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
$check->execute([$u_actual, date("Y-m-d")]);
$asistencia = $check->fetch(PDO::FETCH_ASSOC);

// Si no hay tienda activa, lo mandamos a que abra una primero
if (!$asistencia) {
    header("Location: asistencia.php?res=sin_tienda_activa");
    exit();
}

$tienda_activa = $asistencia['tienda'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Finalizar Visita - Match Control</title>
</head>
<body onload="cargarSalida()"> <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <div class="card border-radius-15 shadow-demo">
                    <div class="card-content">
                        <h4 class="center-align red-text text-darken-4 bold">
                            <i class="material-icons large">exit_to_app</i><br>
                            Salida de Tienda
                        </h4>
                        <p class="center-align">Estás registrado en: <b><?php echo $tienda_activa; ?></b></p>
                        
                        <form action="/Somar/0envioform.php" method="POST" enctype="multipart/form-data" id="form_asistencia">
                            <input type="hidden" name="tienda" value="<?php echo $tienda_activa; ?>">
                            <input type="hidden" name="reporte" value="Asistencia">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">
                            <input type="hidden" name="coord" id="coord" value="0,0">

                            <div id="display_asistencia" style="margin-top: 20px;">
                                <div class="center-align grey-text">
                                    <div class="preloader-wrapper small active">
                                        <div class="spinner-layer spinner-red-only">
                                            <div class="circle-clipper left"><div class="circle"></div></div>
                                        </div>
                                    </div>
                                    <p>Cargando datos de salida...</p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function cargarSalida() {
            var tienda = "<?php echo $tienda_activa; ?>";
            var muser = "<?php echo $u_actual; ?>";

            // 1. Obtener ubicación
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    $('#coord').val(position.coords.latitude + "," + position.coords.longitude);
                });
            }

            // 2. Llamada AJAX al mismo proceso que usa asistencia.php
            $.post('/Somar/procesos/ajax/ajaxdep.php', {
                option: 'DATA_ASISTENCIA_V2',
                tienda: tienda,
                muser: muser
            }, function(data) {
                $('#display_asistencia').html(data);
            });
        }
    </script>
</body>
</html>
