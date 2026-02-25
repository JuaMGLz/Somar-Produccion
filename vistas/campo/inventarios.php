<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';

$userSession = new UserSession();
$user = new User();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());
$u_actual = $user->getUser();

// Obtener marca del usuario
$stmtU = $pdo->prepare("SELECT marca FROM usuarios WHERE username = ? LIMIT 1");
$stmtU->execute([$u_actual]);
$marca_usuario = $stmtU->fetchColumn() ?: 'SOMAR';

// Validar asistencia activa hoy
$hoy = date("Y-m-d");
$stmtAsis = $pdo->prepare("SELECT tienda, holding FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
$stmtAsis->execute([$u_actual, $hoy]);
$asis = $stmtAsis->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php"; ?>
    <title>Inventarios | Sistema</title>
    <style>
        .card-inv { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .teal-header { background-color: #004d40; color: white; padding: 20px; border-radius: 15px 15px 0 0; }
        .subcat-title { border-bottom: 2px solid #004d40; color: #004d40; font-weight: bold; margin-top: 30px; padding-bottom: 5px; text-transform: uppercase; }
        .input-cantidad { border: 1px solid #cfd8dc !important; border-radius: 8px !important; height: 35px !important; text-align: center; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php"; ?>
    <div class="container" style="margin-top:20px; width: 95%;">
        <div class="card card-inv">
            <div class="teal-header center-align">
                <h4 style="margin:0; font-weight: bold;">Inventario Físico</h4>
                <p style="margin:5px 0 0 0; opacity: 0.8;">Registro por subcategoría para <b><?= $marca_usuario ?></b></p>
            </div>
            <div class="card-content">
                <div class="row">
                    <div class="col s12">
                        <label class="bold indigo-text">Tienda Activa</label>
                        <select id="tienda_select" class="browser-default" onchange="cargarCatalogo()" 
                                style="border: 1px solid #9e9e9e; padding:10px; width:100%; border-radius:10px; background: #fff;">
                            <?php if($asis): ?>
                                <option value="<?= $asis['tienda']; ?>" data-holding="<?= $asis['holding']; ?>" selected>
                                    <?= htmlspecialchars($asis['tienda']); ?>
                                </option>
                            <?php else: ?>
                                <option value="" disabled selected>DEBES MARCAR ASISTENCIA PRIMERO</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <form action="/Somar/procesos/guardar/guardar_inventario.php" method="POST" id="form_inv">
                    <input type="hidden" name="usuario" value="<?= $u_actual; ?>">
                    <input type="hidden" name="tienda" id="tienda_hidden" value="<?= $asis['tienda'] ?? ''; ?>">
                    <div id="contenedor_productos">
                        <?php if(!$asis): ?>
                            <p class="center-align grey-text" style="padding:40px;">No puedes realizar inventario sin asistencia activa.</p>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            if($('#tienda_select').val()) cargarCatalogo();
        });

        function cargarCatalogo() {
            var selected = $('#tienda_select option:selected');
            var holding = selected.data('holding');
            $('#tienda_hidden').val(selected.val());

            $('#contenedor_productos').html('<p class="center-align">Cargando productos...</p>');
            $.post('/Somar/procesos/asistencia/motor_inventarios.php', {
                holding: holding,
                marca: '<?= $marca_usuario; ?>'
            }, function(html) {
                $('#contenedor_productos').html(html);
            });
        }

        function mostrarInputs(id) {
            if ($('#check_' + id).is(':checked')) {
                $('#box_' + id).fadeIn();
                $('#cant_' + id).prop('required', true).focus();
            } else {
                $('#box_' + id).fadeOut();
                $('#cant_' + id).prop('required', false).val('');
            }
        }
    </script>
</body>
</html>
