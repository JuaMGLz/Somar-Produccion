<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());
$u_actual = $user->getUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <title>Monitor de Universo | Mesa de Control</title>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        body { background-color: #f4f7f6; }
        .filter-box { background: #fff; padding: 25px; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .select2-container--default .select2-selection--multiple { border: 1px solid #d1d1d1; border-radius: 8px; min-height: 45px; }
        .count-badge { background: #1a237e; color: white; padding: 10px 25px; border-radius: 50px; font-weight: 700; box-shadow: 0 4px 10px rgba(26,35,126,0.3); }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        thead { background-color: #1a237e; color: white; }
        th { font-size: 0.75rem; text-transform: uppercase; padding: 15px 10px; }
        .select-asignar { border: 1px solid #ddd !important; display: block !important; height: 30px !important; font-size: 12px; border-radius: 4px; }
        .pointer { cursor: pointer; }
        .bold { font-weight: 700; }
    </style>
</head>
<body>
    <?php include("includes/navigation.php"); ?>

    <div class="container" style="width: 96%; margin-top: 30px;">
        <div class="row valign-wrapper">
            <div class="col s12 m8">
                <h4 class="indigo-text text-darken-4 bold" style="margin:0;">Monitor de Universo</h4>
                <p class="grey-text">Gestión de tiendas y auditoría de rutas por promotor</p>
            </div>
            <div class="col s12 m4 right-align">
                <span class="count-badge" id="total_registros">Calculando...</span>
            </div>
        </div>

        <div class="filter-box">
            <div class="row">
                <?php 
                $filtros = [
                    'area' => 'Área', 
                    'territorio' => 'Territorio', 
                    'canal' => 'Canal', 
                    'holding' => 'Holding', 
                    'formato' => 'Formato',
                    'username' => 'Username',
                    'nombre' => 'Promotor'
                ];
                foreach($filtros as $id => $label): ?>
                <div class="col s12 m3 l1" style="width: 14.28%; min-width: 120px;">
                    <label class="indigo-text bold" style="font-size:0.8rem;"><?= $label ?></label>
                    <select id="f_<?= $id ?>" class="filter-control js-select2" multiple="multiple" style="width: 100%">
                        <?php
                        $stmt = $pdo->query("SELECT DISTINCT $id FROM universo_tiendas WHERE $id != '' ORDER BY $id ASC");
                        while($opt = $stmt->fetchColumn()) {
                            echo "<option value='".htmlspecialchars($opt)."'>".htmlspecialchars($opt)."</option>";
                        }
                        ?>
                    </select>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="row" style="margin-top:15px; margin-bottom:0;">
                <div class="col s12 m10">
                    <input type="text" id="f_search" placeholder="Buscar por nombre de tienda, número o SAP..." class="browser-default" 
                           style="border: 1px solid #d1d1d1; border-radius: 8px; padding: 0 15px; width: 100%; height: 40px;">
                </div>
                <div class="col s12 m2 right-align">
                    <button class="btn-flat waves-effect indigo-text" onclick="limpiarFiltros()">Limpiar</button>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="striped highlight responsive-table">
                <thead>
                    <tr>
                        <th>Área</th>
                        <th>Territorio</th>
                        <th>Canal</th>
                        <th>Holding</th>
                        <th>Formato</th>
                        <th>Núm.</th>
                        <th>Tienda</th>
                        <th style="width: 200px;">Asignación (Promotor)</th>
                        <th class="center">Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla_universo"></tbody>
            </table>
        </div>
    </div>

    <div class="fixed-action-btn">
        <a class="btn-floating btn-large green darken-2 modal-trigger" href="#modal_nueva_tienda">
            <i class="large material-icons">add</i>
        </a>
    </div>

    <div id="modal_nueva_tienda" class="modal modal-fixed-footer" style="border-radius:15px;">
        <form id="form_nueva_tienda">
            <div class="modal-content">
                <h4 class="indigo-text text-darken-4 bold">Nueva Tienda</h4>
                <div class="row">
                    <div class="input-field col s12 m6"><input type="text" name="tienda" required><label>Nombre de Tienda</label></div>
                    <div class="input-field col s12 m6"><input type="text" name="num_tienda" required><label>Número / Determinante</label></div>
                    <div class="input-field col s12 m4"><input type="text" name="holding"><label>Holding</label></div>
                    <div class="input-field col s12 m4"><input type="text" name="formato"><label>Formato</label></div>
                    <div class="input-field col s12 m4"><input type="text" name="canal"><label>Canal</label></div>
                    <div class="input-field col s12 m6"><input type="text" name="area"><label>Área</label></div>
                    <div class="input-field col s12 m6"><input type="text" name="territorio"><label>Territorio</label></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-close btn-flat">Cancelar</button>
                <button type="submit" class="btn indigo darken-4">Guardar</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.modal').modal();
            $('.js-select2').select2({ placeholder: "-" });
            ejecutarFiltro();

            $('.filter-control').on('change', function() {
                ejecutarFiltro($(this).attr('id').replace('f_', ''));
            });

            let timer;
            $('#f_search').on('keyup', function() {
                clearTimeout(timer);
                timer = setTimeout(ejecutarFiltro, 500);
            });
        });

        function ejecutarFiltro(origen = null) {
            let datos = {
                area: $('#f_area').val(),
                territorio: $('#f_territorio').val(),
                canal: $('#f_canal').val(),
                holding: $('#f_holding').val(),
                formato: $('#f_formato').val(),
                username: $('#f_username').val(),
                nombre: $('#f_nombre').val(),
                search: $('#f_search').val()
            };

            $.post('procesos/motor_filtros_universo.php', datos, function(data) {
                $('#tabla_universo').html(data.tabla);
                $('#total_registros').text(data.conteo + " Tiendas");

                const campos = ['area', 'territorio', 'canal', 'holding', 'formato', 'username', 'nombre'];
                campos.forEach(campo => {
                    if (campo !== origen) {
                        let select = $('#f_' + campo);
                        let seleccionActual = select.val() || [];
                        let nuevasOpciones = "";
                        if(data.filtros && data.filtros[campo]) {
                            data.filtros[campo].forEach(opt => {
                                let isSelected = seleccionActual.includes(opt) ? 'selected' : '';
                                nuevasOpciones += `<option value="${opt}" ${isSelected}>${opt}</option>`;
                            });
                            select.html(nuevasOpciones).trigger('change.select2');
                        }
                    }
                });
            }, 'json');
        }

        function actualizarAsignacion(idTienda, nuevoUsuario) {
            $.post('procesos/actualizar_asignacion.php', { id: idTienda, usuario: nuevoUsuario }, function(res) {
                if(res.status === 'success') {
                    M.toast({html: '✓ ' + res.message, classes: 'green rounded'});
                } else {
                    M.toast({html: 'Error: ' + res.message, classes: 'red'});
                }
            }, 'json');
        }

        $('#form_nueva_tienda').on('submit', function(e) {
            e.preventDefault();
            $.post('procesos/guardar_nueva_tienda.php', $(this).serialize(), function(res) {
                if(res.status === 'success') {
                    M.toast({html: 'Tienda registrada', classes: 'green'});
                    $('#modal_nueva_tienda').modal('close');
                    $('#form_nueva_tienda')[0].reset();
                    ejecutarFiltro();
                }
            }, 'json');
        });

        function limpiarFiltros() {
            $('.js-select2').val(null).trigger('change');
            $('#f_search').val('');
            ejecutarFiltro();
        }
    </script>
</body>
</html>