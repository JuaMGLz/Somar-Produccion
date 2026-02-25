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
    header("Location: /Somar/vistas/campo/asistencia.php?res=debes_abrir_tienda");
    exit();
}
$tienda_activa = $asist['tienda'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Monitoreo de Competencia - Match Control</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <div class="card border-radius-15">
                    <div class="card-content">
                        <h4 class="center-align red-text text-darken-4 bold">
                            <i class="material-icons medium">visibility</i><br>Competencia
                        </h4>
                        <p class="center-align grey-text">Tienda: <b><?php echo $tienda_activa; ?></b></p>
                        <br>

                        <form action="/Somar/0envioform.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="reporte" value="Competencia">
                            <input type="hidden" name="tienda" value="<?php echo $tienda_activa; ?>">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">

                            <div class="input-field col s12">
                                <input type="text" name="marca_competencia" id="marca_competencia" required>
                                <label for="marca_competencia">Marca detectada</label>
                            </div>

                            <div class="input-field col s12">
                                <select name="tipo_actividad" id="tipo_actividad" required onchange="toggleOtro(this.value)">
                                    <option value="" disabled selected>Selecciona tipo de actividad</option>
                                    <option value="Emplaye">Emplaye</option>
                                    <option value="Combo">Combo</option>
                                    <option value="Demostradora">Demostradora / Edecán</option>
                                    <option value="Carpa">Carpa</option>
                                    <option value="Oferta Armada">Oferta Armada</option>
                                    <option value="Actividad BTL">Actividad BTL</option>
                                    <option value="Material POP">Material POP / Exhibidor</option>
                                    <option value="Otro">Otro (Especificar)</option>
                                </select>
                                <label>Tipo de Actividad</label>
                            </div>

                            <div id="div_otro_comp" class="input-field col s12" style="display:none;">
                                <input type="text" name="otro_comp" id="otro_comp">
                                <label for="otro_comp">¿Cuál otra actividad?</label>
                            </div>

                            <div class="input-field col s12">
                                <textarea name="observaciones" class="materialize-textarea" placeholder="Describe la dinámica o precio de la competencia..."></textarea>
                                <label>Observaciones</label>
                            </div>

                            <div class="file-field input-field col s12">
                                <div class="btn red darken-4 border-radius-30">
                                    <span><i class="material-icons left">photo_camera</i>Foto</span>
                                    <input type="file" name="foto_comp" accept="image/*" capture="environment" required>
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" placeholder="Foto de la competencia">
                                </div>
                            </div>

                            <button type="submit" class="btn-large red darken-4 border-radius-30 btn-block" style="width:100%; margin-top:20px;">
                                <i class="material-icons left">warning</i> Reportar Competencia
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
            const div = document.getElementById('div_otro_comp');
            const inp = document.getElementById('otro_comp');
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
