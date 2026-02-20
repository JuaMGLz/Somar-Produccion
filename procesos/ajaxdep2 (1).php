<?php
    include_once '../includes/conexion.php';
    $option = (isset($_POST['option'])) ? $_POST['option']:'';
    $q = "'";
    date_default_timezone_set('America/Mexico_City');
    $fecha = date("Y-m-d");
    $hora = date("H:i:sa");
    $week = date("Y").' SEMANA '.(intval(date('W',strtotime($fecha))+1));
    switch($option){
        case 'DATA_ASISTENCIA':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $puesto = (isset($_POST['puesto'])) ? $_POST['puesto']:'';
            $TP = (isset($_POST['TP'])) ? $_POST['TP']:'';
            $MTR = '';
            if($tienda != 'TIENDA FUERA DE RUTEO' && $TP == 0){
                $MTR = '<input type="hidden" name="tienda" id="tienda" value="'.$tienda.'" readonly>';
            }
            $consultaAA = $pdo->prepare("SELECT * FROM asistencia WHERE usuario='$muser' AND fecha='$fecha' AND activo=1 AND tienda !='$tienda'");
            $consultaAA->execute();
            $NRAA = $consultaAA->rowCount();
            if($NRAA == 0){
                $dataShow = '<option value="Llegada a Tienda">Llegada a Tienda</option>';
                $row = 0;
                $DR19 = '
                <!--<h6>
                "Para nosotros tu bienestar es lo más importante, por ello te pedimos nos ayudes a
                contestar esta breve encuesta con honestidad, en la cual nos informes sobre los síntomas
                que puedas tener el día de hoy:"
                </h6>
                <input type="hidden" name="ttl" id="ttl" value="11">
                <p>
                <label>
                <input type="checkbox" id="ms1" value="Fiebre."  onchange="DR19()" />
                <span style="color:#000">Fiebre.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms2" value="Tos seca."  onchange="DR19()" />
                <span style="color:#000">Tos seca.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms3" value="Cansancio."  onchange="DR19()" />
                <span style="color:#000">Cansancio.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms4" value="Congestión nasal."  onchange="DR19()" />
                <span style="color:#000">Congestión nasal.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms5" value="Dolor de cabeza."  onchange="DR19()" />
                <span style="color:#000">Dolor de cabeza.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms6" value="Conjuntivitis."  onchange="DR19()" />
                <span style="color:#000">Conjuntivitis.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms7" value="Dolor de garganta."  onchange="DR19()" />
                <span style="color:#000">Dolor de garganta.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms8" value="Diarrea."  onchange="DR19()" />
                <span style="color:#000">Diarrea.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms9" value="Pérdida del gusto o el olfato."  onchange="DR19()" />
                <span style="color:#000">Pérdida del gusto o el olfato.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms10" value="Erupciones cutáneas o cambios de color en los dedos de las manos o los pies."  onchange="DR19()" />
                <span style="color:#000">Erupciones cutáneas o cambios de color en los dedos de las manos o los pies.</span>
                </label>
                </p>
                <p>
                <label>
                <input type="checkbox" id="ms11" value="Ninguno de los Anteriores" onchange="DR19()"/>
                <span style="color:#000">Ninguno de los Anteriores</span>
                </label>
                </p>-->
                ';
                $DSEN = 'disabled';
                $acceso = '
                <div class="row"> 
                    <div class="input-field col s12 m8 l6">
                       <!-- <h5>Se te permitio acceso a tienda</h5>
                        <select name="acc" id="acc" class="browser-default" required>
                            <option value="" disabled selected>Selecciona</option>
                            <option value="Si">Si</option>
                            <option value="No">No</option>
                        </select>-->
                        <input type="hidden" name="acc" value="Si" readonly>
                        
                    </div>
                </div>
                ';

                $row = 0;
                $lleg = '';
                $sal = '';

                $consulta = $pdo->prepare("SELECT * FROM asistencia WHERE tienda='$tienda' AND usuario='$muser' AND fecha='$fecha'");
                $consulta->execute();
                foreach ($consulta as $linea){
                    $row = $linea['id'];

                    if($linea['hora_llegada'] != '' && $linea['hora_salida'] == ''){
                        $dataShow = '
                        <option value="Salida de Tienda">Salida de Tienda</option>
                        ';
                    }
                    if($linea['hora_llegada'] != '' && $linea['hora_salida'] != ''){
                        $dataShow = '';
                        $lleg = $linea['hora_llegada'];
                        $sal = $linea['hora_salida'];
                        $VL = 2;
                    }
                }
                if($dataShow != ''){
                    if($row != 0){
                        $DR19 = '';
                        $DSEN = '';
                        $acceso = '';
                    }

                    $RND = rand (1,4);
                    $consulta = $pdo->prepare("SELECT * FROM frases WHERE id='$RND'");
                    $consulta->execute();
                    foreach ($consulta as $linea){
                        $frase = $linea['frase'];
                    }

                    $fraseA = '<h3 style="color:blue">Seña: <b>'.$frase.'</b></h3>
                    <input type="hidden" name="frase" value="XANAFOODS" readonly>';

                    $dataShow = '
                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                            <h5>Selecciona Actividad</h5>
                            <select name="act" id="act" class="browser-default" onchange="getLocation()" required>
                                '.$dataShow.'
                            </select>
                        </div>
                    </div>
                    '.$fraseA.'
                    <!--
                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                            <h5>Estado de Animo</h5>
                            <select name="eda" id="eda" class="browser-default" onchange="getLocation()" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="Feliz">FELIZ 😃</option>
                                <option value="Enojado">ENOJADO 😡</option>
                                <option value="Motivado">MOTIVADO 🤗</option>
                                <option value="Triste">TRISTE 😢</option>
                                <option value="Animado">ANIMADO 😉</option>
                                <option value="Desanimado">DESANIMADO 😞</option>
                                <option value="Cansado">CANSADO 😴</option>
                            </select>
                        </div>
                    </div>-->
                    '.$DR19.$acceso.'
                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                             <h5>Selfie</h5>
                             <input type="file" name="foto" id="foto" accept="image/*" required>
                        </div>
                    </div>
                    <input type="hidden" name="row" value="'.$row.'" readonly>
                    <input type="hidden" name="covid" id="covid" readonly>
                    '.$MTR.'
                    <div class="row">
                        <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO">ENVIAR</button>
                    </div>';
                }

                if($dataShow == ''){
                    if($VL == 2){
                        $dataShow = '<h4 style="color:red;text-align:center">
                            La Asistencia ha sido cargada
                            <br>Tienda: '.$tienda.'
                            <br>Llegada: '.$lleg.'
                            <br>Salida: '.$sal.'
                        </h4>';
                    }
                }
            }

            if($NRAA > 0){
                foreach ($consultaAA as $lineaAA){
                    $tiendaAA = $lineaAA['tienda']
                    .'<br>Estado: '.$lineaAA['subterritorio'].
                    '<br>Cadena: '.$lineaAA['holding'];
                }
                $dataShow = '<h4 style="color:red;text-align:center">
                    Debes realizar salida de la tienda '.$tiendaAA.'
                </h4>';
            }

            echo $dataShow;
        break;



        case 'DATA_INVENTARIOS':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca'];
            }
            
        


            $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca='$marca_R' ORDER BY sku_desc ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    <td>
                        '.$linea['sku_desc'].'
                        ('.$linea['sku'].')
                    </td>
                    <td>
                        <input type="number" min="0" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" min="1" readonly>
                    </td>
                    <td>
                        <input type="date" name="c'.$ttl.'" id="c'.$ttl.'" style="width:85%" readonly>
                    </td>
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <div class="row"> 
                    <div class="input-field col s12 m8 l6">
                        <h5>Inventario</h5>
                        <select name="tinv" id="tinv" class="browser-default" required>
                            <option value="" disabled selected>Selecciona</option>
                            <option value="Inventario Inicial">Inventario Inicial</option>
                            <option value="Inventario Final">Inventario Final</option>
                        </select>
                    </div>
                </div>
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td>
                            PRODUCTO(SKU)
                        </td>
                        <td>
                            INVENTARIO
                        </td>
                        <td>
                            CADUCIDAD
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;



        case 'DATA_AGOTADOS':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $Rago = (isset($_POST['Rago'])) ? $_POST['Rago']:'';
            
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca_R'];
            }

            if($Rago == 'SI'){
                $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca_R='$marca_R' AND marca='LALA' ORDER BY sku_desc ASC");
                $consultaA->execute();
                $ttl = 1;
                foreach ($consultaA as $linea){
                    $dataShow .=  '
                    <tr>
                        <td style="text-align:left">
                            <p>
                                <label>
                                    <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                    <span style="color:#000"><b>
                                    .
                                    </b></span>
                                </label>
                            </p>
                        </td>
                        <td>
                            '.$linea['sku_desc'].'
                            ('.$linea['sku'].')
                        </td>
                    </tr>';
                    $ttl++;
                }

                if($dataShow != ''){
                    $dataShow = '
                    <table class="striped centered">
                        <tr>
                            <td>
                                .
                            </td>
                            <td>
                                PRODUCTO(SKU)
                            </td>
                        </tr>
                        '.$dataShow.'
                    </table>
                    <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                    <br><br>
                    <div class="row">
                        <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                    </div>';
                }
                if($dataShow == ''){
                    $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
                }
            }

            if($Rago == 'NO'){
                $dataShow = '
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO">ENVIAR</button>
                </div>';
            }
            echo $dataShow;
        break;


        case 'DATA_PRECIOS':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca'];
            }

            $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca='$marca_R' ORDER BY sku_desc ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    
                    
                    <td>
                        '.$linea['sku_desc'].'
                        ('.$linea['sku'].')
                    </td>
                    
                    
                    <td>
                        <input type="number" min="'.$linea['precio_min'].'" max="'.$linea['precio_max'].'" step=".01" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                    
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td>
                            PRODUCTO(SKU)
                        </td>
                        <td>
                            PRECIO
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;
        
        
        
    
    
    
        case 'DATA_PRECIOS2':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca'];
            }

            $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca='$marca_R' ORDER BY sku_desc ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    
                    
                    <td>
                        '.$linea['sku_desc'].'
                        ('.$linea['sku'].') 
                    </td>
                    
                    
                    <td>
                        <input type="number" min="'.$linea['precio_min'].'" max="'.$linea['precio_max'].'" step=".01" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                    
                      <td>
                        <input type="number"  step=".01" name="c'.$ttl.'" id="c'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                     <td>
                        <input type="number"  step=".01" name="d'.$ttl.'" id="d'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                     <td>
                        <input type="number"  step=".01" name="e'.$ttl.'" id="e'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                        <td>
                        <input type="number"  step=".01" name="f'.$ttl.'" id="f'.$ttl.'" style="width:85%" readonly>
                    </td>
                    
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td>
                            PRODUCTO(SKU)
                        </td>
                        <td>
                            PRECIO
                        </td>
                        
                          <td>
                            COSTO
                        </td>
                        
                          <td>
                            GRAMAJE
                        </td>
                        
                          <td>
                            UTILIDAD
                        </td>
                        
                          <td>
                            PZ POR CAJA
                        </td>
                        
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;    
        
        
        


        case 'DATA_SOS':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca'];
               
            }

            $consultaA = $pdo->prepare("SELECT DISTINCT marca,categoria,subcategoria,sku_desc FROM productos WHERE marca='$marca_R' ORDER BY marca,categoria,subcategoria ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td>
                        <input type="hidden" name="a'.$ttl.'" id="a'.$ttl.'" style="width:85%" value="'.$linea['marca'].'-'.$linea['categoria'].'-'.$linea['subcategoria'].'-'.$linea['sku_desc'].'" readinly>
                        '.$linea['marca'].'-'.$linea['categoria'].'-'.$linea['subcategoria'].'-'.$linea['sku_desc'].'
                    </td>
                    <td>
                        <input type="number" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" oninput="gtotales()" required>
                    </td>
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            MARCA CATEGORIA SUBCATEGORIA
                        </td>
                        <td>
                            #FRENTES
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'" readonly>
                <input type="hidden" name="total" id="total" readonly>
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO">ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;


        case 'DATA_VENTAS':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca_R'];
            }

            $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca_R='$marca_R' AND marca='LALA' ORDER BY sku_desc ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    <td>
                        '.$linea['sku_desc'].'
                        ('.$linea['sku'].')
                    </td>
                    <td>
                        <input type="number" min="1" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" readonly>
                    </td>
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td>
                            PRODUCTO(SKU)
                        </td>
                        <td>
                            VENTAS
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;


        case 'DATA_DEGUSTACION':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca_R'];
                $marca = $linea['marca'];
            }

            $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca_R='$marca_R' AND marca='$marca' ORDER BY sku_desc ASC");
            $consultaA->execute();
            $ttl = 1;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    <td>
                        '.$linea['sku_desc'].'
                        ('.$linea['sku'].')
                    </td>
                    <td>
                        <input type="number" min="1" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" readonly>
                    </td>
                </tr>';
                $ttl++;
            }

            if($dataShow != ''){
                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td>
                            PRODUCTO(SKU)
                        </td>
                        <td>
                            #DEGUSTACIONES
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                <br><br>
                <div class="row">
                    <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                </div>';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Productos en catalogo</h3>';
            }
            echo $dataShow;
        break;


        case 'DATA_CANJES':
            $tienda = (isset($_POST['tienda'])) ? $_POST['tienda']:'';
            $muser = (isset($_POST['muser'])) ? $_POST['muser']:'';
            $dataShow = '';
            $marca_R = '';
            $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
            $consultaA->execute();
            foreach ($consultaA as $linea){
                $marca_R = $linea['marca_R'];
            }

            $consultaA = $pdo->prepare("SELECT * FROM canjes_lista ORDER BY canje ASC");
            $consultaA->execute();
            $ttl = 0;
            foreach ($consultaA as $linea){
                $dataShow .=  '
                <tr>
                    <td style="text-align:left">
                        <p>
                            <label>
                                <input type="RADIO" name="a'.$ttl.'" id="a'.$ttl.'" value="'.$linea['id'].'" required>
                                <span style="color:#000"><b>
                                .
                                </b></span>
                            </label>
                        </p>
                    </td>
                    <td>
                        <img src="'.$linea['imagen'].'" width="85%">
                    </td>
                    <td>
                        '.$linea['canje'].'
                    </td>
                </tr>';
                // $ttl++;
            }

            if($dataShow != ''){
                $marca_R = '';
                $dataShowV = '';
                $consultaA = $pdo->prepare("SELECT * FROM usuarios WHERE username='$muser'");
                $consultaA->execute();
                foreach ($consultaA as $linea){
                    $marca_R = $linea['marca_R'];
                }
            
                $consultaA = $pdo->prepare("SELECT * FROM productos WHERE marca_R='$marca_R' AND marca='LALA' ORDER BY sku_desc ASC");
                $consultaA->execute();
                $ttl = 1;
                foreach ($consultaA as $linea){
                    $dataShowV .=  '
                    <tr>
                        <td style="text-align:left">
                            <p>
                                <label>
                                    <input type="checkbox" name="a'.$ttl.'" id="a'.$ttl.'" onchange="CBX('.$ttl.')" value="'.$linea['id'].'">
                                    <span style="color:#000"><b>
                                    .
                                    </b></span>
                                </label>
                            </p>
                        </td>
                        <td>
                            '.$linea['sku_desc'].'
                            ('.$linea['sku'].')
                        </td>
                        <td>
                            <input type="number" min="1" name="b'.$ttl.'" id="b'.$ttl.'" style="width:85%" readonly>
                        </td>
                    </tr>';
                    $ttl++;
                }
            
                if($dataShowV != ''){
                    $dataShowV = '
                    <table class="striped centered">
                        <tr>
                            <td>
                                .
                            </td>
                            <td>
                                PRODUCTO(SKU)
                            </td>
                            <td>
                                VENTAS
                            </td>
                        </tr>
                        '.$dataShowV.'
                    </table>
                    <input type="hidden" name="ttl" id="ttl" value="'.($ttl-1).'">
                    <br><br>
                    <div class="row">
                        <button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4" id="ENVIO" disabled>ENVIAR</button>
                    </div>';
                }

                if($dataShowV == ''){
                    $dataShowV = '<h3 style="color:red">Sin Productos en catalogo</h3>';
                }

                $dataShow = '
                <table class="striped centered">
                    <tr>
                        <td>
                            .
                        </td>
                        <td style="width:20%">
                            IMAGEN
                        </td>
                        <td>
                            CANJE
                        </td>
                    </tr>
                    '.$dataShow.'
                </table>
                <br><br>
                <div class="row"> 
                    <div class="input-field col s12 m8 l6">
                         <h5>Foto Ticket</h5>
                         <input type="file" name="foto" id="foto" accept="image/*" required>
                    </div>
                </div>
                '.$dataShowV.'
                ';
            }
            if($dataShow == ''){
                $dataShow = '<h3 style="color:red">Sin Canjes</h3>';
            }
            echo $dataShow;
        break;
    }
?>