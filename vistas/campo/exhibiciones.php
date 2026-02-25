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

// Validar tienda activa
$check = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
$check->execute([$u_actual, date("Y-m-d")]);
$asist = $check->fetch(PDO::FETCH_ASSOC);

if (!$asist) {
    header("Location: asistencia.php?res=debes_abrir_tienda");
    exit();
}
$tienda_activa = $asist['tienda'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Exhibiciones Adicionales - Match Control</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <div class="card border-radius-15">
                    <div class="card-content">
                        <h4 class="center-align indigo-text text-darken-4 bold">
                            <i class="material-icons medium">stars</i><br>Exhibiciones
                        </h4>
                        <p class="center-align grey-text">Tienda: <b><?php echo $tienda_activa; ?></b></p>
                        <br>

                        <form action="/Somar/0envioform.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="reporte" value="Exhibiciones">
                            <input type="hidden" name="tienda" value="<?php echo $tienda_activa; ?>">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">

                            <div class="input-field col s12">
                                <select name="tipo_exhibicion" id="tipo_exhibicion" required onchange="toggleOtro(this.value)">
                                    <option value="" disabled selected>Selecciona tipo de exhibición</option>
                                    <option value="Isla">Isla</option>
                                    <option value="Cabecera">Cabecera</option>
                                    <option value="Gondola">Góndola</option>
                                    <option value="Botadero">Botadero</option>
                                    <option value="Check Out">Check Out</option>
                                    <option value="Estorbo">Estorbo</option>
                                    <option value="Otro">Otro (Especificar)</option>
                                </select>
                                <label>Ubicación de la Exhibición</label>
                            </div>

                            <div id="div_otro_exh" class="input-field col s12" style="display:none;">
                                <input type="text" name="otro_exh" id="otro_exh">
                                <label for="otro_exh">¿Cuál otra?</label>
                            </div>

                            <div class="input-field col s12">
                                <textarea name="observaciones" class="materialize-textarea" placeholder="Ej. Exhibición compartida con refrescos..."></textarea>
                                <label>Observaciones</label>
                            </div>

                            <div class="file-field input-field col s12">
                                <div class="btn indigo darken-4 border-radius-30">
                                    <span><i class="material-icons left">photo_camera</i>Foto</span>
                                    <input type="file" name="foto_exh" accept="image/*" capture="environment" required>
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" placeholder="Evidencia de la exhibición">
                                </div>
                            </div>

                            <button type="submit" class="btn-large indigo darken-4 border-radius-30 btn-block" style="width:100%; margin-top:20px;">
                                <i class="material-icons left">cloud_done</i> Guardar Exhibición
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php"; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.FormSelect.init(document.querySelectorAll('select'));
        });

        function toggleOtro(val) {
            const div = document.getElementById('div_otro_exh');
            const inp = document.getElementById('otro_exh');
            if (val === 'Otro') {
                div.style.display = 'block';
                inp.required = true;
            } else {
                div.style.display = 'none';
                inp.required = false;
            }
        }
    </script>
</body>
</html>
