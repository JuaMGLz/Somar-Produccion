<?php
    // 1. Incluimos las clases y la conexión
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

    // 2. Manejo de Sesión
    $userSession = new UserSession();
    $user = new User();

    if(isset($_SESSION['user'])){
        $user->setUser($userSession->getCurrentUser());
        $u_actual = $user->getUser(); // Nombre del usuario logueado
    } else {
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Asistencia - Tracker In</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>

    <div class="container" style="margin-top:20px;">
        <div class="row">
            <div class="col s12 m10 offset-m1 l8 offset-l2">
                <div class="card border-radius-15 shadow-demo">
                    <div class="card-content">
                        <h4 class="center-align blue-text text-darken-4" style="font-weight:700;">
                            <i class="material-icons medium vertical-align-middle">assignment_ind</i> 
                            Entrada a Tienda
                        </h4>
                        
                        <p class="center-align grey-text">Selecciona la tienda para registrar tu entrada o salida.</p>
                        <br>

                        <div class="input-field col s12">
                            <select id="tienda_select" class="browser-default border-radius-30" onchange="checkAsistencia()" style="border: 1px solid #9e9e9e;">
                                <option value="" disabled selected>--- Selecciona Punto de Venta ---</option>
                                <?php
                                    try {
                                        // Consultamos las tiendas asignadas a este usuario (username)
                                        $stmt = $pdo->prepare("SELECT DISTINCT tienda FROM universo_tiendas WHERE username_supervisor = ? ORDER BY tienda ASC");
                                        $stmt->execute([$u_actual]);

                                        if ($stmt->rowCount() > 0) {
                                            while ($t = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo '<option value="' . htmlspecialchars($t['tienda']) . '">' . htmlspecialchars($t['tienda']) . '</option>';
                                            }
                                        } else {
                                            echo '<option value="" disabled>No tienes tiendas asignadas.</option>';
                                        }
                                    } catch (PDOException $e) {
                                        echo '<option value="" disabled>Error al cargar tiendas.</option>';
                                    }
                                ?>
                            </select>
                        </div>

                        <form action="/Somar/0envioform.php" method="POST" enctype="multipart/form-data" id="form_asistencia">
                            
                            <input type="hidden" name="tienda" id="tienda_hidden">
                            
                            <input type="hidden" name="reporte" value="Asistencia">
                            <input type="hidden" name="usuarioo" value="<?php echo $u_actual; ?>">
                            <input type="hidden" name="coord" id="coord" value="0,0">

                            <div id="display_asistencia" style="margin-top: 30px;">
                                <div class="center-align grey-text text-lighten-1">
                                    <i class="material-icons large">storefront</i>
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
        // Función para obtener coordenadas
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var coords = position.coords.latitude + "," + position.coords.longitude;
                    document.getElementById('coord').value = coords;
                    console.log("GPS capturado: " + coords);
                }, function(error) {
                    console.warn("Error de GPS: " + error.message);
                });
            }
        }

        // Función principal al cambiar la tienda
        function checkAsistencia() {
            var tienda = $('#tienda_select').val();
            var muser = "<?php echo $u_actual; ?>";

            // Sincronizamos el valor con el input hidden
            $('#tienda_hidden').val(tienda);

            // Cargamos ubicación
            getLocation();

            // Mensaje de carga
            $('#display_asistencia').html('<div class="center-align"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-blue-only"><div class="circle-clipper left"><div class="circle"></div></div></div></div><p>Validando estado de visita...</p></div>');

            // Llamada AJAX a ajaxdep.php
            $.ajax({
                url: '/Somar/procesos/ajax/ajaxdep.php',
                type: 'POST',
                data: {
                    option: 'DATA_ASISTENCIA_V2',
                    tienda: tienda,
                    muser: muser
                },
                success: function(respuesta) {
                    // Inyectamos el HTML (Botones, Frase, Fotos)
                    $('#display_asistencia').html(respuesta);
                },
                error: function() {
                    $('#display_asistencia').html('<p class="red-text center">Error de conexión con el servidor.</p>');
                }
            });
        }
    </script>

    <?php include("includes/footer.php"); ?>
</body>
</html>
