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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Asistencia Supervisor - Match Control</title>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m10 offset-m1 l8 offset-l2">
                <div class="card border-radius-15 z-depth-3">
                    <div class="card-content">
                        <h4 class="center-align indigo-text text-darken-4" style="font-weight:700;">
                            <i class="material-icons medium vertical-align-middle">search</i> 
                            Asistencia Supervisor
                        </h4>
                        
                        <p class="center-align grey-text">Busca y selecciona la tienda de tu equipo.</p>
                        <br>

                        <div class="input-field col s12">
                            <i class="material-icons prefix">store</i>
                            <input type="text" id="tienda_search" list="lista_tiendas" class="border-radius-30" placeholder="Escribe el nombre de la tienda..." onchange="checkAsistencia()" style="border: 1px solid #9e9e9e; padding-left: 45px; box-sizing: border-box;">
                            
                            <datalist id="lista_tiendas">
                                <?php
                                    try {
                                        // Filtramos por usuario_supervisor según tu SQL
                                        $stmt = $pdo->prepare("SELECT DISTINCT tienda FROM universo_tiendas WHERE usuario_supervisor = ? ORDER BY tienda ASC");
                                        $stmt->execute([$u_actual]);
                                        while ($t = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<option value="' . htmlspecialchars($t['tienda']) . '">';
                                        }
                                    } catch (PDOException $e) {
                                        // Si falla, no rompe la página (evita Error 500)
                                    }
                                ?>
                            </datalist>
                        </div>

                        <form action="0envioform.php" method="POST" enctype="multipart/form-data" id="form_asistencia">
                            <input type="hidden" name="tienda" id="tienda_hidden">
                            <input type="hidden" name="reporte" value="Asistencia">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">
                            <input type="hidden" name="coord" id="coord" value="0,0">

                            <div id="display_asistencia" style="margin-top: 30px;">
                                <div class="center-align grey-text text-lighten-1">
                                    <i class="material-icons large">manage_search</i>
                                    <p>Esperando selección de tienda...</p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var coords = position.coords.latitude + "," + position.coords.longitude;
                    document.getElementById('coord').value = coords;
                });
            }
        }

        function checkAsistencia() {
            var tienda = $('#tienda_search').val();
            var muser = "<?php echo $u_actual; ?>";

            if(tienda == "") return;

            $('#tienda_hidden').val(tienda);
            getLocation();

            $('#display_asistencia').html('<div class="center-align"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-blue-only"><div class="circle-clipper left"><div class="circle"></div></div></div></div><p>Validando tienda...</p></div>');

            // Reutilizamos tu lógica de ajaxdep.php
            $.ajax({
                url: 'procesos/ajaxdep.php',
                type: 'POST',
                data: {
                    option: 'DATA_ASISTENCIA_V2',
                    tienda: tienda,
                    muser: muser
                },
                success: function(respuesta) {
                    $('#display_asistencia').html(respuesta);
                },
                error: function() {
                    $('#display_asistencia').html('<p class="red-text center">Error de conexión.</p>');
                }
            });
        }
    </script>
    <?php include("includes/footer.php"); ?>
</body>
</html>