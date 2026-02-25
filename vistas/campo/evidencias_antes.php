<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
$userSession = new UserSession();
$user = new User();
if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php";?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        // Esta función se dispara al cambiar la tienda
        function cargarEvidencia() {
            var tienda = $('#tienda').val(); 
            var muser = $('#usuarioo').val();
            var puesto = $('#puesto').val();
            var option = 'DATA_ANAQUEL_ANTES';
            
            if(tienda){
                // Mostramos un mensaje de carga dentro del contenedor DT
                $('#DT').html('<div class="center-align"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-green-only"><div class="circle-clipper left"><div class="circle"></div></div></div></div><p>Buscando registros...</p></div>');
                
                $.ajax({
                    type:'POST',
                    url:'/Somar/procesos/ajax/ajaxdep.php',
                    data:{option:option, tienda:tienda, muser:muser, puesto:puesto},
                    success:function(html){
                        $('#DT').html(html);
                        // Inicializar zoom de fotos si ya existen
                        $('.materialboxed').materialbox();
                    }
                });
            }
        }

        $(document).ready(function(){
            $('#myform').submit(function(){
                $("#con-form").hide();
                $("#loader-container").show();
            });
        });
    </script>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>

    <div id="con-form" class="container" style="margin-top:40px;">
        <div class="card z-depth-3" style="border-radius:20px;">
            <div class="card-content">
                <form action="/Somar/0envioform.php" id="myform" method="POST" enctype="multipart/form-data">
                    <h4 class="amber-text text-darken-3 center-align">
                        <i class="material-icons medium">insert_photo</i><br>
                        <b>Evidencia de Ejecución</b>
                    </h4>
                    
                    <div class="row"> 
                        <div class="input-field col s12 m8 offset-m2">
                            <select name="tienda" id="tienda" class="browser-default" onchange="cargarEvidencia()" required style="padding-left: 12px;">
                                <option value="" disabled selected>Selecciona una tienda</option>
                                <option value="CAPACITACION">Capacitación</option>
                                <?php
                                    $u_actual = $user->getUser();
                                    try {
                                        $stmtT = $pdo->prepare("SELECT DISTINCT tienda FROM universo_tiendas WHERE username = ? ORDER BY tienda ASC");
                                        $stmtT->execute([$u_actual]);
                                        foreach ($stmtT as $t) {
                                            $tienda = htmlspecialchars($t['tienda']);
                                            echo "<option value=\"$tienda\">$tienda</option>";
                                        }
                                    } catch (Exception $e) {
                                        // silencioso
                                    }
                                ?>
                            </select>
                            <label class="active" style="font-weight:bold;">Tienda con Asistencia Activa</label>
                        </div>
                    </div>
                    
                    <div id="DT" class="animated fadeIn">
                        </div>

                    <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser();?>">
                    <input type="hidden" name="puesto" id="puesto" value="<?php echo $user->getpuesto();?>">
                    <input type="hidden" name="reporte" value="Anaquel Antes">
                    
                </form>
            </div>
        </div>
    </div>

    <div id="loader-container" class="container center-align" style="display:none; margin-top:100px;">
        <div class="preloader-wrapper big active">
            <div class="spinner-layer spinner-blue-only">
                <div class="circle-clipper left"><div class="circle"></div><div class="gap-patch"><div class="circle"></div></div><div class="circle-clipper right"><div class="circle"></div></div></div>
            </div>
        </div>
        <h4>Guardando evidencias...</h4>
        <p>Procesando imágenes de anaquel, por favor espera.</p>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php";?>
</body>
</html>
<?php 
} else {
    include_once 'vistas/login.php';
}
?>
