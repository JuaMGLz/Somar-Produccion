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
    <?php include("includes/head-content.php"); ?>
    <title>Monitoreo de Promociones - Match Control</title>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m10 offset-m1 l8 offset-l2">
                <div class="card border-radius-15">
                    <div class="card-content">
                        <h4 class="center-align blue-text text-darken-4 bold">
                            <i class="material-icons medium vertical-align-middle">loyalty</i> Promociones
                        </h4>
                        <p class="center-align grey-text">Tienda activa: <b><?php echo $tienda_activa; ?></b></p>
                        <br>

                        <form action="0envioform.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="reporte" value="Promociones">
                            <input type="hidden" name="tienda" value="<?php echo $tienda_activa; ?>">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">

                            <div class="input-field col s12">
                                <select name="tipo_promo" id="tipo_promo" required onchange="checkOtro(this.value)">
                                    <option value="" disabled selected>Selecciona tipo de promoción</option>
                                    <option value="Emplaye">Emplaye</option>
                                    <option value="Roll Back">Roll Back</option>
                                    <option value="2x1">2x1</option>
                                    <option value="3x2">3x2</option>
                                    <option value="Combo">Compras en Combo</option>
                                    <option value="Precio Especial">Precio Especial</option>
                                    <option value="Otro">Otro (Especificar)</option>
                                </select>
                                <label>Tipo de Promoción</label>
                            </div>

                            <div id="div_otro" class="input-field col s12" style="display:none;">
                                <input type="text" name="otro_tipo" id="otro_tipo" placeholder="¿Qué tipo de promoción es?">
                                <label for="otro_tipo">Especificar otro</label>
                            </div>

                            <div class="input-field col s12 m6">
                                <input type="date" name="vence_inicio" required>
                                <label class="active">Vigencia Inicio</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <input type="date" name="vence_fin" required>
                                <label class="active">Vigencia Fin</label>
                            </div>

                            <div class="input-field col s12">
                                <textarea name="comentarios" class="materialize-textarea" placeholder="Detalles de la promoción..."></textarea>
                                <label>Comentarios / Mecánica</label>
                            </div>

                            <div class="file-field input-field col s12">
                                <div class="btn blue darken-3 border-radius-30">
                                    <span><i class="material-icons left">photo_camera</i>Foto</span>
                                    <input type="file" name="foto_promo" accept="image/*" capture="environment" required>
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" placeholder="Subir evidencia de la promo">
                                </div>
                            </div>

                            <button type="submit" class="btn-large blue darken-4 border-radius-30" style="width:100%; margin-top:20px;">
                                <i class="material-icons left">send</i> Guardar Promoción
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.FormSelect.init(document.querySelectorAll('select'));
        });

        function checkOtro(val) {
            const divOtro = document.getElementById('div_otro');
            const inputOtro = document.getElementById('otro_tipo');
            if (val === 'Otro') {
                divOtro.style.display = 'block';
                inputOtro.required = true;
            } else {
                divOtro.style.display = 'none';
                inputOtro.required = false;
            }
        }
    </script>
</body>
</html>