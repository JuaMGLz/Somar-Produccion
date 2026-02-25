<?php
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);
date_default_timezone_set('America/Mexico_City');

include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';

if (isset($_POST['option'])) {
    $option = $_POST['option'];
    $tienda = $_POST['tienda'] ?? '';
    $muser  = $_POST['muser'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $fecha  = date("Y-m-d");

    // Datos maestros de la tienda para obtener el Holding
    $consultaT = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = ?");
    $consultaT->execute([$tienda]);
    $tndData = $consultaT->fetch(PDO::FETCH_ASSOC);
    $holding = $tndData['holding'] ?? '';

    switch ($option) {

     
     
     case 'DATA_ASISTENCIA':
         $u_actual = str_replace(' ', '', $u_actual);
    $tienda = $_POST['tienda'];
    $muser = $_POST['muser'];
    $fecha = date("Y-m-d");

    // 1. Verificar salidas pendientes
    $checkPendiente = $pdo->prepare("SELECT * FROM asistencia WHERE username=? AND fecha=? AND activo=1 AND tienda!=?");
    $checkPendiente->execute([$muser, $fecha, $tienda]);
    
    if($checkPendiente->rowCount() > 0){
        $res = $checkPendiente->fetch();
        echo '<div class="card-panel red lighten-4 center-align">
                <h5 class="red-text text-darken-4"><b>ERROR:</b> Debes realizar salida de la tienda: <br>'.$res['tienda'].'</h5>
              </div>';
        break;
    }

    // 2. Consulta de estado actual
    $consulta = $pdo->prepare("SELECT * FROM asistencia WHERE tienda=? AND username=? AND fecha=?");
    $consulta->execute([$tienda, $muser, $fecha]);
    $asist = $consulta->fetch();

    if(!$asist){
        $act = "Llegada a Tienda"; $color = "blue"; $btn = "REGISTRAR LLEGADA"; $row = 0;
    } elseif($asist['activo'] == 1){
        $act = "Salida de Tienda"; $color = "red"; $btn = "FINALIZAR VISITA"; $row = $asist['id'];
    } else {
        echo '<div class="card-panel green lighten-4 center-align">
                <h5 class="green-text text-darken-4">Visita ya completada el día de hoy.</h5>
              </div>';
        break;
    }

    // 3. Frase Aleatoria
    $RND = rand(1,300);
    $f = $pdo->query("SELECT frase FROM frases WHERE id=$RND")->fetch();
    $frase = $f['frase'];

    // 4. Output de HTML (Inyectado por AJAX)
    echo '
    <div class="animated fadeIn">
        <input type="hidden" name="act" value="'.$act.'">
        <input type="hidden" name="row" value="'.$row.'">
        <input type="hidden" name="frase" value="'.$frase.'">
        
        <div class="card-panel amber lighten-5 center-align border-radius-15" style="border: 1px dashed #ffa000;">
            <span class="orange-text text-darken-4" style="font-weight:bold;">FRASE DE VALIDACIÓN:</span>
            <h5 class="black-text">"'.$frase.'"</h5>
        </div>

        <div class="file-field input-field">
            <div class="btn '.$color.' darken-2 border-radius-30" style="width:100%">
                <span><i class="material-icons left">photo_camera</i>Capturar Selfie</span>
                <input type="file" name="foto" accept="image/*" capture="user" required>
            </div>
            <div class="file-path-wrapper"><input class="file-path validate" type="text" placeholder="Subir foto"></div>
        </div>

        <p>
            <label>
                <input type="checkbox" class="filled-in" required />
                <span class="black-text">Confirmo que me encuentro físicamente en el punto de venta y la información es verídica.</span>
            </label>
        </p>

        <button type="submit" class="btn-large '.$color.' darken-4 border-radius-30" style="width:100%; margin-top:10px;">
            '.$btn.'
        </button>
    </div>';
break;
       
       
       
    
    case 'DATA_ASISTENCIA_V2':
        
    $tienda = $_POST['tienda'] ?? '';
    $muser  = $_POST['muser'] ?? '';
    $fecha  = date("Y-m-d");

    $check = $pdo->prepare("SELECT id, activo FROM asistencia WHERE username=? AND tienda=? AND fecha=? AND activo=1 LIMIT 1");
    $check->execute([$muser, $tienda, $fecha]);
    $asist = $check->fetch(PDO::FETCH_ASSOC);

    $fQuery = $pdo->query("SELECT frase FROM frases ORDER BY RAND() LIMIT 1");
    $frase = $fQuery->fetchColumn();

    if (!$asist) {
        // CASO LLEGADA
        $tipo = "Llegada a Tienda"; 
        $color = "blue"; 
        $btn = "REGISTRAR LLEGADA"; 
        $label_foto = "Selfie de Entrada";
        $row = 0; 
    } else {
        // CASO SALIDA
        $tipo = "Salida de Tienda"; 
        $color = "red"; 
        $btn = "FINALIZAR VISITA"; 
        $label_foto = "Selfie de Salida";
        $row = $asist['id']; 
    }

    echo '
    <div class="animated fadeIn">
        <input type="hidden" name="act" value="'.$tipo.'">
        <input type="hidden" name="row" value="'.$row.'">
        <input type="hidden" name="frase_v" value="'.$frase.'">
        
        <h5 class="center-align '.$color.'-text bold">'.$tipo.'</h5>
        
        <div class="card-panel amber lighten-5 center-align border-radius-10">
            <span class="orange-text text-darken-4 bold" style="font-size:11px;">FRASE DE VALIDACIÓN:</span>
            <h5 class="black-text" style="margin:5px 0;">"'.$frase.'"</h5>
        </div>

        <div class="file-field input-field">
            <div class="btn '.$color.' darken-2 border-radius-30">
                <span><i class="material-icons left">face</i>'.$label_foto.'</span>
                <input type="file" name="foto_selfie" accept="image/*" capture="user" required>
            </div>
            <div class="file-path-wrapper">
                <input class="file-path validate" type="text" placeholder="Captura tu rostro con la frase">
            </div>
        </div>

        <p class="grey-text center-align" style="font-size:0.9rem;">
            <i class="material-icons tiny">info</i> Las fotos de anaquel se reportan en el módulo correspondiente.
        </p>

        <p>
            <label>
                <input type="checkbox" class="filled-in" required />
                <span class="black-text">Confirmo mi ubicación y horario de servicio.</span>
            </label>
        </p>

        <button type="submit" class="btn-large '.$color.' darken-4 border-radius-30 btn-block" style="width:100%;">
            '.$btn.'
        </button>
    </div>';
break;
     
      
       
       
       
       
       
       

        // --- ANAQUEL ANTES / DESPUÉS ---
        case 'DATA_ANAQUEL_ANTES':
        case 'DATA_ANAQUEL_DESPUES':
            $columna = ($option == 'DATA_ANAQUEL_ANTES') ? 'anaquel_antes' : 'anaquel_despues';
            $titulo  = ($option == 'DATA_ANAQUEL_ANTES') ? 'Antes del Acomodo' : 'Después del Acomodo';
            $color   = ($option == 'DATA_ANAQUEL_ANTES') ? 'orange' : 'teal';

            $check = $pdo->prepare("SELECT $columna FROM asistencia WHERE username=? AND tienda=? AND fecha=? AND activo=1");
            $check->execute([$muser, $tienda, $fecha]);
            $res = $check->fetch();

            if ($res && !empty($res[$columna])) {
                echo '<div class="center-align"><i class="material-icons large green-text">check_circle</i><p>Foto ya registrada.</p><img src="'.$res[$columna].'" class="responsive-img materialboxed" width="200"></div>';
            } else {
                echo '<div class="center-align">
                        <p class="'.$color.'-text"><b>Fotografía '.$titulo.'</b></p>
                        <div class="file-field input-field">
                            <div class="btn '.$color.' border-radius-30"><span>Subir Foto</span><input type="file" name="foto" accept="image/*" required></div>
                            <div class="file-path-wrapper"><input class="file-path validate" type="text"></div>
                        </div>
                        <button type="submit" class="btn-large '.$color.' darken-3 border-radius-30" style="width:100%">GUARDAR EVIDENCIA</button>
                    </div>';
            }
            break;

        // --- INVENTARIOS (Tarjetas Responsivas - Sin Caducidad) ---
        case 'DATA_INVENTARIOS':
            $consultaP = $pdo->prepare("SELECT * FROM productos WHERE marca = 'SOMAR' AND cadena = ? and categoria = 'Propios' ORDER BY sku_desc ASC");
            $consultaP->execute([$holding]);

            if ($consultaP->rowCount() > 0) {
                echo '<div class="row">';
                $i = 1;
                foreach ($consultaP as $p) {
                    echo '<div class="col s12 m6 l4">
                            <div class="card" id="card'.$i.'" style="border-radius:15px; border: 1px solid #e0e0e0; padding: 10px; margin-bottom:10px;">
                                <div class="row" style="margin-bottom:0;">
                                    <div class="col s2"><label><input type="checkbox" class="filled-in" name="a'.$i.'" id="a'.$i.'" value="'.$p['id'].'" onclick="toggleProducto('.$i.')" /><span></span></label></div>
                                    <div class="col s10"><span style="font-size:0.85rem; font-weight:bold; line-height:1.2;">'.$p['sku_desc'].'</span></div>
                                </div>
                                <div class="row" id="campos'.$i.'" style="margin-top:10px; display:none;">
                                    <div class="input-field col s6">
                                        <input type="number" name="b'.$i.'" id="cant'.$i.'" placeholder="Cant.">
                                        <label class="active">Pzas</label>
                                    </div>
                                    <div class="input-field col s6">
                                        <select name="t'.$i.'" class="browser-default" style="height:2.5rem; font-size:0.8rem; border-radius:5px; border: 1px solid #ccc;">
                                            <option value="Piso">Piso</option>
                                            <option value="Bodega">Bodega</option>
                                        </select>
                                    </div>
                                    </div>
                            </div>
                        </div>';
                    $i++;
                }
                echo '</div><input type="hidden" name="ttl" value="'.($i-1).'">
                      <button type="submit" id="btnGuardar" class="btn-large orange darken-3 border-radius-30" style="width:100%" disabled>GUARDAR INVENTARIO</button>';
            } else {
                echo '<div class="center-align grey-text"><p>No hay productos registrados para esta cadena.</p></div>';
            }
            break;

        // --- AGOTADOS ---
        case 'DATA_AGOTADOS':
            $Rago = $_POST['Rago'] ?? 'NO';
            if ($Rago == 'SI') {
                $consultaP = $pdo->prepare("SELECT * FROM productos WHERE marca = 'SOMAR' AND cadena = ? ORDER BY sku_desc ASC");
                $consultaP->execute([$holding]);
                echo '<div class="row">';
                $i = 1;
                foreach ($consultaP as $p) {
                    echo '<div class="col s6 m4"><div class="card center-align" style="border-radius:10px; padding:10px; height:100px; display:flex; align-items:center;">
                            <label><input type="checkbox" class="filled-in" name="a'.$i.'" id="a'.$i.'" value="'.$p['id'].'" onclick="validarBotonAgotados()" />
                            <span class="black-text" style="font-size:0.75rem;">'.$p['sku_desc'].'</span></label>
                          </div></div>';
                    $i++;
                }
                echo '</div><input type="hidden" name="ttl" id="ttl" value="'.($i-1).'">
                      <button type="submit" id="btnAgotados" class="btn-large red darken-2 border-radius-30" style="width:100%" disabled>GUARDAR AGOTADOS</button>';
            } else {
                echo '<div class="card-panel green lighten-5 center-align border-radius-15 animated bounceIn">
                        <i class="material-icons large green-text">verified</i><p>Anaquel Completo</p>
                        <input type="hidden" name="ttl" value="0">
                        <button type="submit" class="btn-large green darken-2 border-radius-30" style="width:100%">ENVIAR REPORTE</button>
                      </div>';
            }
            break;

        // --- SHARE OF SHELF (SOS) ---
        case 'DATA_SOS':
            $consultaP = $pdo->prepare("SELECT * FROM productos WHERE marca = 'SOMAR' AND cadena = ? AND categoria = ? ORDER BY sku_desc ASC");
            $consultaP->execute([$holding, $categoria]);
            echo '<div class="row">';
            $i = 1;
            foreach ($consultaP as $p) {
                echo '<div class="col s12 m6"><div class="card" style="border-radius:10px; padding:10px; margin-bottom:5px; border-left: 5px solid #9c27b0;">
                        <div class="row" style="margin-bottom:0; display:flex; align-items:center;">
                            <div class="col s8"><span style="font-size:0.8rem; font-weight:bold;">'.$p['sku_desc'].'</span><input type="hidden" name="id_p'.$i.'" value="'.$p['id'].'"></div>
                            <div class="col s4"><input type="number" name="frente'.$i.'" class="center-align" placeholder="0" min="0" required></div>
                        </div></div></div>';
                $i++;
            }
            echo '</div><p class="center-align" style="font-weight:bold; margin-top:10px;">COMPETENCIA</p><div class="row">';
            $comp = ['RESTO DE ANAQUEL'];
            $j = 1;
            foreach ($comp as $c) {
                echo '<div class="col s12 m6"><div class="card" style="border-radius:10px; padding:10px; margin-bottom:5px; background:#f5f5f5;">
                        <div class="row" style="margin-bottom:0; display:flex; align-items:center;">
                            <div class="col s8"><span>'.$c.'</span></div>
                            <div class="col s4"><input type="number" name="comp_frente'.$j.'" class="center-align" placeholder="0" min="0" required><input type="hidden" name="comp_nombre'.$j.'" value="'.$c.'"></div>
                        </div></div></div>';
                $j++;
            }
            echo '</div><input type="hidden" name="ttl_p" value="'.($i-1).'"> <input type="hidden" name="ttl_c" value="'.($j-1).'">
                  <button type="submit" class="btn-large purple darken-2 border-radius-30" style="width:100%">GUARDAR FRENTES</button>';
            break;
            
            
         
         
        
        case 'DATA_PRECIOS':
    $tienda = $_POST['tienda'];
    $categoria = $_POST['categoria'];

    // --- PASO CLAVE: Obtener el holding real de la tienda ---
    $qH = $pdo->prepare("SELECT holding FROM universo_tiendas WHERE tienda = ? LIMIT 1");
    $qH->execute([$tienda]);
    $resH = $qH->fetch(PDO::FETCH_ASSOC);
    $holding = ($resH) ? $resH['holding'] : ''; 

    // Ahora sí, filtramos Somar por el holding correcto
    $consultaP = $pdo->prepare("SELECT * FROM productos WHERE marca = 'SOMAR' AND cadena = ? AND categoria = ? ORDER BY sku_desc ASC");
    $consultaP->execute([$holding, $categoria]);
    
    echo '<div class="row"><div class="col s12"><p class="section-header">Precios Somar ('.$holding.')</p></div>';
    $i = 1;
    foreach ($consultaP as $p) {
        echo '
        <div class="col s12 m6">
            <div class="card" id="card'.$i.'" style="border-radius:15px; border: 1px solid #e0e0e0; padding: 12px; margin-bottom:10px;">
                <div class="row" style="margin-bottom:0;">
                    <div class="col s2">
                        <label>
                            <input type="checkbox" class="filled-in" name="check_p'.$i.'" id="check_p'.$i.'" value="'.$p['id'].'" onclick="togglePrecio('.$i.')" />
                            <span></span>
                        </label>
                    </div>
                    <div class="col s10">
                        <span style="font-size:0.85rem; font-weight:bold; display:block; line-height:1.2;">'.$p['sku_desc'].'</span>
                    </div>
                </div>
                
                <div class="row" id="campos'.$i.'" style="margin-top:10px; display:none;">
                    <div class="input-field col s6">
                        <i class="material-icons prefix tiny">attach_money</i>
                        <input type="number" step="0.01" name="precio_p'.$i.'" id="precio_p'.$i.'" placeholder="0.00">
                        <label class="active">P. Regular</label>
                    </div>
                    <div class="input-field col s6">
                        <i class="material-icons prefix tiny">confirmation_number</i>
                        <input type="number" step="0.01" name="promo_p'.$i.'" id="promo_p'.$i.'" placeholder="0.00">
                        <label class="active">P. Oferta</label>
                    </div>
                </div>
                <input type="hidden" name="id_p'.$i.'" value="'.$p['id'].'">
            </div>
        </div>';
        $i++;
    }
    
    
    echo '</div>
          <input type="hidden" name="ttl_p" id="ttl_p" value="'.($i-1).'">
          
          <button type="submit" id="btnPrecios" class="btn-large green darken-3 border-radius-30" style="width:100%" disabled>GUARDAR PRECIOS</button>';
break;
        
      
      
      
      case 'DATA_PRECIOS_SUP2':
    $tienda = $_POST['tienda'];
    $categoria = $_POST['categoria'];

    // --- PASO CLAVE: Obtener el holding real de la tienda ---
    $qH = $pdo->prepare("SELECT holding FROM universo_tiendas WHERE tienda = ? LIMIT 1");
    $qH->execute([$tienda]);
    $resH = $qH->fetch(PDO::FETCH_ASSOC);
    $holding = ($resH) ? $resH['holding'] : ''; 

    // Ahora sí, filtramos Somar por el holding correcto
    $consultaP = $pdo->prepare("SELECT * FROM productos WHERE marca = 'SOMAR' AND cadena = ? AND categoria = ? ORDER BY sku_desc ASC");
    $consultaP->execute([$holding, $categoria]);
    
    echo '<div class="row"><div class="col s12"><p class="section-header">Precios Somar ('.$holding.')</p></div>';
    $i = 1;
    foreach ($consultaP as $p) {
        echo '
        <div class="col s12 m6">
            <div class="card" id="card'.$i.'" style="border-radius:15px; border: 1px solid #e0e0e0; padding: 12px; margin-bottom:10px;">
                <div class="row" style="margin-bottom:0;">
                    <div class="col s2">
                        <label>
                            <input type="checkbox" class="filled-in" name="check_p'.$i.'" id="check_p'.$i.'" value="'.$p['id'].'" onclick="togglePrecio('.$i.')" />
                            <span></span>
                        </label>
                    </div>
                    <div class="col s10">
                        <span style="font-size:0.85rem; font-weight:bold; display:block; line-height:1.2;">'.$p['sku_desc'].'</span>
                    </div>
                </div>
                
                <div class="row" id="campos'.$i.'" style="margin-top:10px; display:none;">
                    <div class="input-field col s6">
                        <i class="material-icons prefix tiny">attach_money</i>
                        <input type="number" step="0.01" name="precio_p'.$i.'" id="precio_p'.$i.'" placeholder="0.00">
                        <label class="active">P. Regular</label>
                    </div>
                    <div class="input-field col s6">
                        <i class="material-icons prefix tiny">confirmation_number</i>
                        <input type="number" step="0.01" name="promo_p'.$i.'" id="promo_p'.$i.'" placeholder="0.00">
                        <label class="active">P. Oferta</label>
                    </div>
                </div>
                <input type="hidden" name="id_p'.$i.'" value="'.$p['id'].'">
            </div>
        </div>';
        $i++;
    }
    
    echo '</div><div class="row"><div class="col s12"><p class="section-header">Precios Competencia</p></div>';
    
    $comp = ['LA COSTENA', 'HERDEZ', 'DEL FUERTE', 'OTRAS'];
    $j = 1;
    foreach ($comp as $c) {
        echo '
        <div class="col s12 m6">
            <div class="card grey lighten-4" style="border-radius:15px; padding:15px; margin-bottom:10px;">
                <span style="font-size:0.85rem; font-weight:bold; display:block; margin-bottom:10px;">'.$c.'</span>
                <div class="row" style="margin-bottom:0;">
                    <div class="input-field col s6" style="margin:0;">
                        <i class="material-icons prefix tiny">attach_money</i>
                        <input type="number" step="0.01" name="precio_c'.$j.'" placeholder="Reg.">
                    </div>
                    <div class="input-field col s6" style="margin:0;">
                        <i class="material-icons prefix tiny">confirmation_number</i>
                        <input type="number" step="0.01" name="promo_c'.$j.'" placeholder="Ofer.">
                    </div>
                </div>
                <input type="hidden" name="comp_nombre'.$j.'" value="'.$c.'">
            </div>
        </div>';
        $j++;
    }
    
    echo '</div>
          <input type="hidden" name="ttl_p" id="ttl_p" value="'.($i-1).'">
          <input type="hidden" name="ttl_c" value="'.($j-1).'">
          <button type="submit" id="btnPrecios" class="btn-large green darken-3 border-radius-30" style="width:100%" disabled>GUARDAR PRECIOS</button>';
break;
      
      
        
        
         
         
            case 'CONSULTA_POS':
    $tienda = $_POST['tienda'];

    // 1. HISTORIAL DE VISITAS (Asistencia + Fotos Anaquel)
    $visitas = $pdo->prepare("SELECT *, 
        TIMEDIFF(hora_salida, hora_llegada) as estadia 
        FROM asistencia 
        WHERE tienda = ? ORDER BY fecha DESC, hora_llegada DESC LIMIT 10");
    $visitas->execute([$tienda]);

    echo '<div class="card section-card z-depth-2">
            <span class="card-title cyan-text text-darken-4"><b>Historial de Visitas y Fotos</b></span>
            <table class="striped responsive-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Horarios</th>
                        <th>Estadía</th>
                        <th>Fotos (Selfies / Anaquel)</th>
                    </tr>
                </thead>
                <tbody>';
    
    foreach($visitas as $v){
        $estadia = $v['estadia'] ?? 'En curso...';
        echo '<tr>
                <td><b>'.date("d/m/Y", strtotime($v['fecha'])).'</b></td>
                <td><small>In: '.$v['hora_llegada'].'<br>Out: '.($v['hora_salida'] ?? '--:--').'</small></td>
                <td><span class="badge-visita blue lighten-5 blue-text">'.$estadia.'</span></td>
                <td>';
                    if($v['foto_llegada']) echo '<img src="'.$v['foto_llegada'].'" class="thumb-img materialboxed" title="Entrada">';
                    if($v['anaquel_antes']) echo '<img src="'.$v['anaquel_antes'].'" class="thumb-img materialboxed" title="Antes">';
                    if($v['anaquel_despues']) echo '<img src="'.$v['anaquel_despues'].'" class="thumb-img materialboxed" title="Después">';
                    if($v['foto_salida']) echo '<img src="'.$v['foto_salida'].'" class="thumb-img materialboxed" title="Salida">';
        echo '  </td>
              </tr>';
    }
    echo '</tbody></table></div>';

    // 2. ÚLTIMO INVENTARIO
    $inv = $pdo->prepare("SELECT * FROM capturas WHERE tienda = ? AND reporte = 'Inventario' ORDER BY id DESC LIMIT 5");
    $inv->execute([$tienda]);

    echo '<div class="row">
            <div class="col s12 m6">
                <div class="card section-card z-depth-2">
                    <span class="card-title orange-text text-darken-4"><b>Último Inventario</b></span>
                    <ul class="collection">';
    if($inv->rowCount() > 0){
        foreach($inv as $i){
            echo '<li class="collection-item"><div>'.$i['marca_R'].'<span class="secondary-content bold black-text">'.$i['cantidad'].' pzas</span><br><small class="grey-text">'.$i['fecha'].'</small></div></li>';
        }
    } else { echo '<li class="collection-item">Sin registros</li>'; }
    echo '</ul></div></div>';

    // 3. ÚLTIMOS AGOTADOS
    $agot = $pdo->prepare("SELECT * FROM agotados WHERE tienda = ? ORDER BY id DESC LIMIT 5");
    $agot->execute([$tienda]);

    echo '  <div class="col s12 m6">
                <div class="card section-card z-depth-2">
                    <span class="card-title red-text"><b>Agotados Recientes</b></span>
                    <ul class="collection">';
    if($agot->rowCount() > 0){
        foreach($agot as $a){
            $color = ($a['agotado'] == 'SI') ? 'red-text' : 'green-text';
            echo '<li class="collection-item"><div>'.$a['sku_desc'].'<span class="secondary-content '.$color.'"><b>'.$a['agotado'].'</b></span><br><small class="grey-text">'.$a['fecha'].'</small></div></li>';
        }
    } else { echo '<li class="collection-item">Sin registros</li>'; }
    echo '</ul></div></div></div>';
    break;
            
            
            
            

        // --- REVISIÓN POS ---
        case 'DATA_POS':
            echo '<div class="row"><div class="input-field col s12"><select name="estado_pos" class="browser-default" required>
                    <option value="" disabled selected>Estado del material POS</option>
                    <option value="EXCELENTE">Excelente / Nuevo</option><option value="DANIADO">Dañado / Sucio</option><option value="INEXISTENTE">No hay material</option>
                  </select></div>
                  <div class="file-field input-field col s12"><div class="btn cyan border-radius-30"><span>Foto Material</span><input type="file" name="foto" accept="image/*" required></div>
                  <div class="file-path-wrapper"><input class="file-path validate" type="text"></div></div>
                  <button type="submit" class="btn-large cyan darken-3 border-radius-30" style="width:100%">GUARDAR POS</button></div>';
            break;
    }
}
?>
