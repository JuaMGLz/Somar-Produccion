<?php
// ACTIVAR ERRORES PARA DEPURACIÓN
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

$userSession = new UserSession();
$user = new User();

if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());

$u_actual = $user->getUser();

try {
    // 1. Validar Asistencia (Asegúrate que los nombres 'tienda' y 'username' existan en la tabla asistencia)
    // Cambié id_tienda por tienda, ya que a veces solo guardas el nombre
    $checkAsis = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
    $checkAsis->execute([$u_actual, date("Y-m-d")]);
    $asis = $checkAsis->fetch(PDO::FETCH_ASSOC);

    if(!$asis){
        echo "<script>alert('Error: No tienes una asistencia activa para hoy.'); window.location='home.php';</script>";
        exit();
    }
} catch (PDOException $e) {
    // Si hay un error de columna, aquí te dirá cuál es
    die("Error en la consulta de asistencia: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>
    <div class="container">
        <div class="card" style="margin-top:20px; border-radius:15px;">
            <div class="card-content">
                <span class="card-title blue-text text-darken-4"><b>Registro de Venta</b></span>
                <p>Tienda: <b><?php echo $asis['tienda']; ?></b></p>
                <hr>
                
                <form action="/Somar/procesos/guardar/guardar_venta.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="tienda" value="<?php echo $asis['tienda']; ?>">

                    <div class="row">
                        <div class="input-field col s12">
                            <i class="material-icons prefix">receipt</i>
                            <input type="number" step="0.01" name="monto_total" id="monto_total" required>
                            <label for="monto_total">Monto Total del Ticket ($)</label>
                        </div>

                        <div class="input-field col s12">
                            <i class="material-icons prefix">local_offer</i>
                            <input type="number" step="0.01" name="monto_marca" id="monto_marca" required>
                            <label for="monto_marca">Venta Somar ($)</label>
                        </div>

                        <div class="file-field input-field col s12">
                            <div class="btn blue darken-4">
                                <span><i class="material-icons">photo_camera</i></span>
                                <input type="file" name="foto_ticket" accept="image/*" capture="camera" required>
                            </div>
                            <div class="file-path-wrapper">
                                <input class="file-path validate" type="text" placeholder="Foto del Ticket">
                            </div>
                        </div>
                    </div>

                    <div class="center-align" style="margin-top:20px;">
                        <button type="submit" class="btn-large green darken-2 waves-effect" style="width:100%; border-radius:10px;">
                            Guardar Venta <i class="material-icons right">send</i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php"; ?>
</body>
</html>
