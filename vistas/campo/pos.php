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
        .thumb-img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer; margin: 2px; border: 1px solid #ddd; }
        .section-card { border-radius: 15px; margin-top: 20px; padding: 15px; }
        .badge-visita { border-radius: 20px; padding: 5px 15px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>

    <div class="container" style="margin-top:20px; padding-bottom: 100px;">
        <div class="row">
            <div class="col s12">
                <h4 class="cyan-text text-darken-3" style="font-weight: 700;">Revisión de Punto de Venta (POS)</h4>
            </div>
            
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">search</i>
                <select id="tienda_pos" class="browser-default" onchange="consultarPOS()" style="border-radius: 30px;">
                    <option value="" disabled selected>Selecciona tienda para auditar</option>
                    <?php
                        $tiendas = $pdo->query("SELECT DISTINCT tienda FROM asistencia ORDER BY tienda ASC");
                        foreach($tiendas as $t){
                            echo '<option value="'.$t['tienda'].'">'.$t['tienda'].'</option>';
                        }
                    ?>
                </select>
            </div>
        </div>

        <div id="resultado_pos" class="animated fadeIn">
            <div class="center-align grey-text" style="margin-top: 50px;">
                <i class="material-icons large">storefront</i>
                <p>Selecciona una tienda para ver el historial de visitas y capturas.</p>
            </div>
        </div>
    </div>

    <script>
        function consultarPOS() {
            var tienda = $('#tienda_pos').val();
            if(tienda){
                $('#resultado_pos').html('<div class="center"><p>Generando auditoría de tienda...</p></div>');
                $.ajax({
                    type: 'POST',
                    url: '/Somar/procesos/ajax/ajaxdep.php',
                    data: {option: 'CONSULTA_POS', tienda: tienda},
                    success: function(html){
                        $('#resultado_pos').html(html);
                        // Inicializar zoom de imágenes de Materialize
                        $('.materialboxed').materialbox();
                    }
                });
            }
        }
    </script>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php";?>
</body>
</html>
