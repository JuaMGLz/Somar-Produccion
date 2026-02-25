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
        .section-header { font-weight: 700; text-transform: uppercase; font-size: 0.8rem; color: #2e7d32; margin-bottom: 15px; border-left: 4px solid #4caf50; padding-left: 10px; }
    </style>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>

    <div class="container" style="margin-top:30px; padding-bottom: 80px;">
        <div class="row">
            <div class="col s12 m10 offset-m1">
                <div class="card z-depth-2">
                    <div class="card-content">
                        <h4 class="center-align green-text text-darken-3" style="font-weight:700;">
                            <i class="material-icons medium">attach_money</i><br>Relevamiento de Precios
                        </h4>

                        <form action="/Somar/0envioform.php" method="POST" id="formPrecios">
                            <div class="row">
                                <div class="input-field col s12 m6">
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
                                    <select name="categoria" id="categoria" class="browser-default" onchange="cargarPrecios()" required>
                                        <option value="" disabled selected>Selecciona Categoría</option>
                                        <?php
                                            if($asistencia){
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
                                    <label class="active">Categoría a Consultar</label>
                                </div>
                            </div>

                            <div id="DT_PRECIOS" class="animated fadeIn">
                                <?php if(!$asistencia): ?>
                                    <div class="card-panel red lighten-4 center-align border-radius-30">Debes registrar entrada primero.</div>
                                <?php else: ?>
                                    <div class="center-align grey-text" style="margin-top:20px;"><p>Selecciona una categoría para ver productos.</p></div>
                                <?php endif; ?>
                            </div>

                            <input type="hidden" name="usuarioo" value="<?php echo $user->getUser(); ?>">
                            <input type="hidden" name="reporte" value="Precios">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cargarPrecios() {
            var tienda = $('#tienda').val();
            var categoria = $('#categoria').val();
            var muser = '<?php echo $user->getUser(); ?>';
            if(tienda && categoria){
                $('#DT_PRECIOS').html('<div class="center-align"><p>Cargando precios...</p></div>');
                $.ajax({
                    type: 'POST',
                    url: '/Somar/procesos/ajax/ajaxdep.php',
                    data: {option: 'DATA_PRECIOS', tienda: tienda, categoria: categoria, muser: muser},
                    success: function(html){ $('#DT_PRECIOS').html(html); }
                });
            }
        }
        
        
        
        function togglePrecio(index) {
    var check = document.getElementById('check_p' + index);
    var campos = document.getElementById('campos' + index);
    var card = document.getElementById('card' + index);
    
    var inputPre = document.getElementById('precio_p' + index);
    var inputPro = document.getElementById('promo_p' + index);
    
    if (check.checked) {
        campos.style.display = 'block';
        card.style.background = '#e8f5e9'; // Verde clarito para activo
        card.style.border = '2px solid #2e7d32';
        inputPre.setAttribute('required', 'required');
    } else {
        campos.style.display = 'none';
        card.style.background = '#ffffff';
        card.style.border = '1px solid #e0e0e0';
        inputPre.removeAttribute('required');
        inputPre.value = '';
        inputPro.value = '';
    }
    validarBotonPrecios();
}

function validarBotonPrecios() {
    var total = document.getElementById('ttl_p').value;
    var seleccionado = false;
    for (var i = 1; i <= total; i++) {
        if (document.getElementById('check_p' + i).checked) {
            seleccionado = true;
            break;
        }
    }
    document.getElementById('btnPrecios').disabled = !seleccionado;
}
        
        
        function limpiarYRefrescar() {
            $('#categoria').val("");
            $('#DT_PRECIOS').html('<div class="center-align grey-text"><p>Selecciona una categoría.</p></div>');
        }
    </script>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/footer.php";?>
</body>
</html>
