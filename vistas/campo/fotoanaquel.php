<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    $u_actual = $user->getUser();
} else {
    header("Location: index.php");
    exit();
}

// 1. Validar que tenga una asistencia activa (tienda abierta)
$check = $pdo->prepare("SELECT id, tienda, anaquel_antes, anaquel_despues FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
$check->execute([$u_actual, date("Y-m-d")]);
$asistencia = $check->fetch(PDO::FETCH_ASSOC);

if (!$asistencia) {
    header("Location: asistencia.php?res=debes_abrir_tienda");
    exit();
}

$id_asistencia = $asistencia['id'];
$tienda = $asistencia['tienda'];

// 2. Determinar qué paso sigue
$paso = "ANTES";
$color = "blue";
$icono = "history";
$titulo = "Foto Anaquel Antes";

if (!empty($asistencia['anaquel_antes'])) {
    $paso = "DESPUES";
    $color = "orange darken-3";
    $icono = "done_all";
    $titulo = "Foto Anaquel Después";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Evidencia de Anaquel - Match Control</title>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <div class="card border-radius-15">
                    <div class="card-content center-align">
                        <h4 class="<?php echo $color; ?>-text bold">
                            <i class="material-icons large"><?php echo $icono; ?></i><br>
                            <?php echo $titulo; ?>
                        </h4>
                        <p>Tienda: <b><?php echo $tienda; ?></b></p>
                        <br>

                        <form action="0envioform.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="reporte" value="FotoAnaquel">
                            <input type="hidden" name="id_asistencia" value="<?php echo $id_asistencia; ?>">
                            <input type="hidden" name="paso" value="<?php echo $paso; ?>">
                            <input type="hidden" name="tienda" value="<?php echo $tienda; ?>">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">

                            <div class="file-field input-field">
                                <div class="btn <?php echo $color; ?> border-radius-30">
                                    <span>Cámara</span>
                                    <input type="file" name="foto_evidencia" accept="image/*" capture="environment" required>
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" placeholder="Captura la evidencia">
                                </div>
                            </div>

                            <button type="submit" class="btn-large <?php echo $color; ?> border-radius-30 btn-block" style="width:100%;">
                                <i class="material-icons left">cloud_upload</i> Guardar Evidencia
                            </button>
                        </form>
                    </div>
                </div>
                
                <?php if ($paso == "DESPUES"): ?>
                <div class="card-panel green lighten-5 center-align">
                    <span class="green-text text-darken-4">
                        <i class="material-icons tiny">check</i> Foto de <b>ANTES</b> guardada con éxito.
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>