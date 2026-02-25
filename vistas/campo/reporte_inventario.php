<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

$userSession = new UserSession();
$user = new User();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());
$u_actual = $user->getUser();

// Obtener la tienda activa del Check-in
$stmt = $pdo->prepare("SELECT tienda, holding FROM asistencia WHERE username = ? AND fecha = CURDATE() AND activo = 1 LIMIT 1");
$stmt->execute([$u_actual]);
$asis = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Reporte de Inventario</title>
    <style>
        .card-producto { border-radius: 15px; transition: 0.3s; border: 1px solid #e0e0e0; }
        .producto-activo { border: 2px solid #ef6c00 !important; background-color: #fff3e0 !important; }
        .btn-round { border-radius: 30px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>
    <div class="container" style="width: 95%; margin-top: 20px;">
        <h5 class="orange-text text-darken-4 bold">Inventario: <?php echo $asis['tienda'] ?? 'Sin tienda activa'; ?></h5>

        <?php if($asis): ?>
        <form action="/Somar/procesos/asistencia/registro_inventario_db.php" method="POST" id="form_inventario">
            <input type="hidden" name="tienda" value="<?php echo $asis['tienda']; ?>">
            <input type="hidden" name="usuario" value="<?php echo $u_actual; ?>">
            
            <div id="contenedor_inventario">
                <div class="center-align" style="margin-top: 50px;">
                    <div class="preloader-wrapper active">
                        <div class="spinner-layer spinner-orange-only"><div class="circle"></div></div>
                    </div>
                    <p>Cargando catálogo de productos...</p>
                </div>
            </div>
        </form>
        <?php else: ?>
            <div class="card-panel red lighten-4 red-text center-align">
                <h5>No tienes un Check-in activo.</h5>
                <p>Primero debes registrar tu entrada en la sección de Asistencia.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            // Carga automática de productos vía AJAX
            $.post('/Somar/procesos/ajax/ajaxdep.php', { 
                option: 'DATA_INVENTARIOS', 
                holding: '<?php echo $asis['holding']; ?>' 
            }, function(data){
                $('#contenedor_inventario').html(data);
            });
        });

        function toggleProducto(indice) {
            if ($('#a' + indice).is(':checked')) {
                $('#campos' + indice).fadeIn();
                $('#card' + indice).addClass('producto-activo');
                $('#cant' + indice).attr('required', true).focus();
            } else {
                $('#campos' + indice).fadeOut();
                $('#card' + indice).removeClass('producto-activo');
                $('#cant' + indice).attr('required', false).val('');
            }

            // Habilitar botón si hay al menos uno seleccionado
            if ($('input[type=checkbox]:checked').length > 0) {
                $('#btnGuardar').prop('disabled', false);
            } else {
                $('#btnGuardar').prop('disabled', true);
            }
        }
    </script>
</body>
</html>
