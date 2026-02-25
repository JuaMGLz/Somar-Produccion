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
    <style>
        body { background-color: #f4f7f6; font-family: 'Montserrat', sans-serif; }
        .card { border-radius: 20px; }
        .border-radius-30 { border-radius: 30px; }
        .section-header { 
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            color: #7b1fa2; 
            margin-bottom: 15px; 
            border-left: 4px solid #9c27b0; 
            padding-left: 10px;
        }
    </style>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>

    <div class="container" style="margin-top:30px; padding-bottom: 80px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card z-depth-2">
                    <div class="card-content">
                        <h4 class="center-align purple-text text-darken-2" style="font-weight:700;">
                            <i class="material-icons medium">straighten</i><br>
                            Captura de Frentes
                        </h4>

                        <form action="/Somar/0envioform.php" method="POST" id="formSOS">
                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix purple-text">store</i>
                                    <select name="tienda" id="tienda" class="browser-default" required onchange="limpiarYRefrescar()">
                                        <?php
                                            $fecha_hoy = date("Y-m-d");
                                            $u_actual = $user->getUser();
                                            
                                            $checkAsist = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
                                            $checkAsist->execute([$u_actual, $fecha_hoy]);
                                            $asistencia = $checkAsist->fetch();

                                            if($asistencia){
                                                echo '<option value="'.$asistencia['tienda'].'" selected>'.$asistencia['tienda'].'</option>';
                                            } else {
                                                echo '<option value="" disabled selected>No hay asistencia activa</option>';
                                            }
                                        ?>
                                    </select>
                                    <label class="active">Tienda Actual</label>
                                </div>

                                <div class="input-field col s12 m6">
                                    <i class="material-icons prefix purple-text">category</i>
                                    <select name="categoria" id="categoria" class="browser-default" onchange="cargarSOS()" required>
                                        <option value="" disabled selected>Selecciona Categoría</option>
                                        <?php
                                            if($asistencia){
                                                // Obtenemos holding para filtrar categorías que sí existen en esa cadena
                                                $queryH = $pdo->prepare("SELECT holding FROM universo_tiendas WHERE tienda = ?");
                                                $queryH->execute([$asistencia['tienda']]);
                                                $h = $queryH->fetch();

                                                $queryC = $pdo->prepare("SELECT DISTINCT categoria FROM productos WHERE marca = 'somar' AND cadena = ? ORDER BY categoria ASC");
                                                $queryC->execute([$h['holding']]);
                                                foreach($queryC as $cat){
                                                    echo '<option value="'.$cat['categoria'].'">'.$cat['categoria'].'</option>';
                                                }
                                            }
                                        ?>
                                    </select>
                                    <label class="active">Categoría de Análisis</label>
                                </div>
                            </div>

                            <div id="DT_SOS" class="animated fadeIn">
                                <?php if(!$asistencia): ?>
                                    <div class="card-panel red lighten-4 center-align border-radius-30">
                                        <i class="material-icons">warning</i><br>
                                        Debes registrar entrada en Asistencia para habilitar este módulo.
                                    </div>
                                <?php else: ?>
                                    <div class="center-align grey-text" style="margin-top:20px;">
                                        <i class="material-icons large">touch_app</i>
                                        <p>Selecciona una categoría para comenzar la captura.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser(); ?>">
                            <input type="hidden" name="reporte" value="SOS">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cargarSOS() {
            var tienda = $('#tienda').val();
            var categoria = $('#categoria').val();
            var muser = $('#usuarioo').val();
            var option = 'DATA_SOS';

            if(tienda && categoria){
                $('#DT_SOS').html('<div class="center-align"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-purple-only"><div class="circle-clipper left"><div class="circle"></div></div></div></div><p>Cargando productos y competencia...</p></div>');
                
                $.ajax({
                    type: 'POST',
                    url: '/Somar/procesos/ajax/ajaxdep.php',
                    data: {option: option, tienda: tienda, categoria: categoria, muser: muser},
                    success: function(html){
                        $('#DT_SOS').html(html);
                    },
                    error: function(){
                        $('#DT_SOS').html('<p class="center red-text">Error al conectar con el servidor.</p>');
                    }
                });
            }
        }

        function limpiarYRefrescar() {
            $('#categoria').val("");
            $('#DT_SOS').html('<div class="center-align grey-text"><p>Selecciona una categoría.</p></div>');
        }
    </script>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php";?>
</body>
</html>
