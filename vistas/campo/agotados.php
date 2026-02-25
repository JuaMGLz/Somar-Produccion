<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/a_config.php';

    $userSession = new UserSession();
    $user = new User();

    if(isset($_SESSION['user'])){
        $user->setUser($userSession->getCurrentUser());
    } else {
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php";?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
function validarBotonAgotados() {
    // 1. Buscamos el valor total de productos cargados
    var total = $('#ttl').val();
    var seleccionado = false;

    // 2. Recorremos los checkboxes para ver si hay al menos uno marcado
    for (var i = 1; i <= total; i++) {
        if ($('#a' + i).is(':checked')) {
            seleccionado = true;
            break; 
        }
    }

    // 3. Habilitamos o deshabilitamos el botón
    // Usamos prop('disabled', ...) para asegurar compatibilidad con todos los navegadores
    $('#btnAgotados').prop('disabled', !seleccionado);
}
</script>
    
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>

    <div class="container" style="margin-top:40px; padding-bottom: 100px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card z-depth-2" style="border-radius:20px;">
                    <div class="card-content">
                        <h4 class="center-align red-text text-darken-2">
                            <i class="material-icons medium">report_problem</i><br>
                            Reporte de Agotados
                        </h4>

                        <form action="/Somar/0envioform.php" method="POST" id="myform">
                            <div class="row">
                                <div class="input-field col s12">
                                    <i class="material-icons prefix red-text">store</i>
                                    <select name="tienda" id="tienda" class="browser-default" required>
                                        <?php
                                            $fecha_hoy = date("Y-m-d");
                                            $u_actual = $user->getUser();
                                            
                                            $checkAsist = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
                                            $checkAsist->execute([$u_actual, $fecha_hoy]);
                                            $asist_activa = $checkAsist->fetch();

                                            if($asist_activa){
                                                echo '<option value="'.$asist_activa['tienda'].'" selected>'.$asist_activa['tienda'].' (Tienda Actual)</option>';
                                            } else {
                                                echo '<option value="" disabled selected>Debe registrar Asistencia primero</option>';
                                            }
                                        ?>
                                    </select>
                                    <label class="active" style="font-weight:bold;">Tienda Detectada</label>
                                </div>

                                <div class="row" style="margin-top:20px;">
    <div class="col s12 center-align">
        <p style="font-weight:bold; margin-bottom:20px;">¿Hay productos Somar agotados en anaquel?</p>
    </div>
    
    <div class="col s6 center-align">
        <label>
            <input name="ago" type="radio" value="SI" class="with-gap" onclick="cargarDatos()" />
            <span class="black-text" style="padding-left: 25px;">SÍ</span>
        </label>
    </div>

    <div class="col s6 center-align">
        <label>
            <input name="ago" type="radio" value="NO" class="with-gap" onclick="cargarDatos()" checked />
            <span class="black-text" style="padding-left: 25px;">NO</span>
        </label>
    </div>
</div>
                            </div>

                            <div id="DT" class="animated fadeIn" style="margin-top:20px;">
                                </div>

                            <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser(); ?>">
                            <input type="hidden" name="reporte" value="Agotados">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Función principal para cargar datos
        function cargarDatos() {
            var tienda = $('#tienda').val();
            var muser = $('#usuarioo').val();
            var rago = $("input[name='ago']:checked").val();
            var option = 'DATA_AGOTADOS';

            if(tienda){
                $('#DT').html('<div class="center"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-red-only"><div class="circle-clipper left"><div class="circle"></div></div></div></div><p>Sincronizando productos...</p></div>');
                
                $.ajax({
                    type: 'POST',
                    url: '/Somar/procesos/ajax/ajaxdep.php',
                    data: {option: option, tienda: tienda, muser: muser, Rago: rago},
                    success: function(html){
                        $('#DT').html(html);
                    },
                    error: function() {
                        $('#DT').html('<p class="red-text center">Error al conectar con el servidor.</p>');
                    }
                });
            }
        }

        // Ejecutar al cargar la página para que muestre el estado por defecto (NO agotados)
        $(document).ready(function(){
            cargarDatos();
        });
    </script>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php";?>
</body>
</html>
