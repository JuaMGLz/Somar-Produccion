<?php
    include '../excel_vendor/autoload.php';
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    include_once 'includes/user.php';
    include_once 'includes/user_session.php';
    $userSession = new UserSession();
    $user = new User();
    if(isset($_SESSION['user'])){
    //echo "hay sesion";
    $user->setUser($userSession->getCurrentUser());
}
?>

<?php include("includes/a_config.php");?>
<!DOCTYPE html>
<html>
<head>
	<?php include("includes/head-content.php");?>
    <script>
        if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
    </script>
</head>
<body>
    <?php include("includes/navigation.php");?>
</body>
</html>

<?php
include_once 'includes/conexion.php';
if(isset($_POST['reporte'])){
    $option = $_POST['reporte'];
    date_default_timezone_set('America/Mexico_City');
    // date_default_timezone_set('Asia/Singapore');
    $fecha = date("Y-m-d");
    $hora = date("H:i:sa");
    $horaH = date("H");
    $week = date("Y").' SEMANA '.(intval(date('W',strtotime($fecha))+1));
    $yyyy = date("Y");
    $mm = date("n");
    
    if($horaH < 23 && $horaH >= 6){
        $consulta = $pdo->prepare("SELECT * FROM usuarios WHERE username = :username AND estatus='ACTIVO'");
        $consulta->execute(['username' => $_POST['usuarioo']]);
        $usuario = $_POST['usuarioo'];
        foreach ($consulta as $linea) {
            $nombre	= $linea['nombre'];
            $username_supervisor = $linea['username_supervisor'];
            $nombre_supervisor = $linea['nombre_supervisor'];
            $username_supervisor2 = $linea['username_supervisor2'];
            $nombre_supervisor2 = $linea['nombre_supervisor2'];
            $puesto = $linea['puesto'];
            $marca = $linea['marca'];
            $marcaR = $linea['marca_R'];
        }

        $tienda = $_POST['tienda'];
        $consulta = $pdo->prepare("SELECT * FROM universo_tiendas WHERE tienda = '$tienda'");
        $consulta->execute();
        $CCNR = $consulta->rowCount();
        
        $user_promotorTND = '';
        $nombre_promotorTND = '';
        $user_monitorTND = '';
        $nombre_monitorTND = '';
        $userrdvTND = '';
        $nombrerdvTND = '';
        $nombre_monitorTND = '';
        $area = '';
        $territorio = '';
        $subterritorio = '';
        $canal = '';
        $holding = '';
        $formato = '';
        $num_tienda = '';
        $sap = '';
        $gerente = '';
        $distrito = '';
        $cluster = '';
        $decil = '';
        foreach ($consulta as $linea) {
            $user_promotorTND = $linea['username'];
            $nombre_promotorTND = $linea['nombre'];
            $user_monitorTND = $linea['username_supervisor2'];
            $nombre_monitorTND = $linea['nombre_supervisor2'];
            $userrdvTND = $linea['username_supervisor'];
            $nombrerdvTND = $linea['nombre_supervisor'];
            $area = $linea['area'];
            $territorio = $linea['territorio'];
            $subterritorio = $linea['subterritorio'];
            $canal = $linea['canal'];
            $holding = $linea['holding'];
            $formato = $linea['formato'];
            $num_tienda = $linea['num_tienda'];
            $sap = $linea['sap'];
            $gerente = $linea['gerente'];
            $distrito = $linea['distrito'];
            $cluster = $linea['cluster'];
            $decil = $linea['decil'];
        }

        switch($option){
            case 'Asistencia':
                $usuario = $_POST['usuarioo'];
                $selfie = '';
                $CA = 0;
                $ym = $yyyy.'_'.$mm;
                $patch='evidencias/asistencia/';
                $TM = time();
                $nombrearchivo = str_replace(" ","",$TM.'_'.$tienda.'_'.$_POST['act'].$_FILES['foto']['name']);
                $max_ancho = 1280;
                $max_alto = 900;
                if($_FILES['foto']['type']=='image/png' || $_FILES['foto']['type']=='image/jpeg' || $_FILES['foto']['type']=='image/gif'){
                    $medidasimagen= getimagesize($_FILES['foto']['tmp_name']);
                    if($medidasimagen[0] < 1280 && $_FILES['foto']['size'] < 100000){
                        move_uploaded_file($_FILES['foto']['tmp_name'], $patch.'/'.$nombrearchivo);
                    }
                    
                    else {
                        $rtOriginal=$_FILES['foto']['tmp_name'];
                        if($_FILES['foto']['type']=='image/jpeg'){
                            $original = imagecreatefromjpeg($rtOriginal);
                        }
                        else if($_FILES['foto']['type']=='image/png'){
                            $original = imagecreatefrompng($rtOriginal);
                        }
                        else if($_FILES['foto']['type']=='image/gif'){
                            $original = imagecreatefromgif($rtOriginal);
                        }
                
                        list($ancho,$alto)=getimagesize($rtOriginal);
                        $x_ratio = $max_ancho / $ancho;
                        $y_ratio = $max_alto / $alto;
                        if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){
                            $ancho_final = $ancho;
                            $alto_final = $alto;
                        }
                        elseif (($x_ratio * $alto) < $max_alto){
                            $alto_final = ceil($x_ratio * $alto);
                            $ancho_final = $max_ancho;
                        }
                        else{
                            $ancho_final = ceil($y_ratio * $ancho);
                            $alto_final = $max_alto;
                        }
                
                        $lienzo=imagecreatetruecolor($ancho_final,$alto_final); 
                        imagecopyresampled($lienzo,$original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto);
                        $cal=8;
                
                        if($_FILES['foto']['type']=='image/jpeg'){
                        imagejpeg($lienzo,$patch."/".$nombrearchivo);
                        }
                        else if($_FILES['foto']['type']=='image/png'){
                        imagepng($lienzo,$patch."/".$nombrearchivo);
                        }
                        else if($_FILES['foto']['type']=='image/gif'){
                        imagegif($lienzo,$patch."/".$nombrearchivo);
                        }
                    }
                    $selfie = 'http://levantamientos.com.mx/demos/evidencias/asistencia/'.$nombrearchivo;
                }


                if($_POST['act'] == 'Llegada a Tienda'){
                    $consulta = $pdo->prepare("SELECT * FROM asistencia WHERE tienda='$tienda' AND usuario='$usuario' AND fecha='$fecha'");
                    $consulta->execute();
                    $CA = $consulta->rowCount();
                    if($CA == 0){
                        $NRT = $_POST['tienda2'];
                        $fraseA = $_POST['frase'];
                        if($NRT != 'TIENDA FUERA DE RUTEO'){
                            $NRT = 'EN RUTEO';
                        }
                        if($_POST['acc'] == 'Si'){
                            $sql = $pdo->prepare("INSERT INTO asistencia(fecha,usuario,nombre,usuario_supervisor,supervisor,usuario_supervisor2,supervisor2,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,hora_llegada,coordenada_llegada,foto_llegada,activo,covid,gerente,distrito,cluster,decil,animo_entrada,puesto,acceso_tienda,marca_R,frase_entrada) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                            $sql->execute([$fecha,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$username_supervisor2,$nombre_supervisor2,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$hora,$_POST['coord'],$selfie,1,$_POST['covid'],$gerente,$distrito,$cluster,$decil,"Sin estado",$puesto,"Si",$marcaR,$fraseA]);
                        }
                        if($_POST['acc'] == 'No'){
                            $sql = $pdo->prepare("INSERT INTO asistencia(fecha,usuario,nombre,usuario_supervisor,supervisor,usuario_supervisor2,supervisor2,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,hora_llegada,coordenada_llegada,foto_llegada,activo,covid,gerente,distrito,cluster,decil,animo_entrada,puesto,acceso_tienda,marca_R,hora_salida,coordenada_salida,foto_salida,estadia,animo_salida,frase_entrada,frase_salida) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                            $sql->execute([$fecha,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$username_supervisor2,$nombre_supervisor2,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$hora,$_POST['coord'],$selfie,0,$_POST['covid'],$gerente,$distrito,$cluster,$decil,"Sin Estado",$puesto,$_POST['acc'],$marcaR,$hora,$_POST['coord'],$selfie,0,$_POST['eda'],$fraseA,$fraseA]);
                        }
                    }
                    $sq2 = $pdo->prepare("UPDATE tiendas SET apego=1 WHERE fecha='$fecha' AND username='$usuario' AND tienda='$tienda'");
                    $sq2->execute();
                }

                if($_POST['act'] == 'Salida de Tienda'){
                    $mid = $_POST['row'];
                    $consulta = $pdo->prepare("SELECT * FROM asistencia WHERE id='$mid'");
                    $consulta->execute();
                    foreach ($consulta as $lineaH) {
                        $HE = $lineaH['hora_llegada'];
                    }

                    $HH1 = date('H',strtotime($HE));
                    $MM1 = date('i',strtotime($HE));
                    $SS1 = date('s',strtotime($HE));
                    $HH2 = date('H');
                    $MM2 = date('i');
                    $SS2 = date('s');
                    $AS1 = ($HH1*3600)+($MM1*60)+$SS1;
                    $AS2 = ($HH2*3600)+($MM2*60)+$SS2;
                    $esta = ROUND(($AS2-$AS1)/3600,2);

                    $mid = $_POST['row'];
                    $r1 = $_POST['coord'];
                    $eda = $_POST['eda'];
                    $fraseA = $_POST['frase'];
                    $consulta = $pdo->prepare("SELECT * FROM asistencia WHERE id='$mid' AND hora_salida!=''");
                    $consulta->execute();
                    $CA = $consulta->rowCount();
                    if($CA == 0){
                        $sq2 = $pdo->prepare("UPDATE asistencia SET hora_salida='$hora',coordenada_salida='$r1',foto_salida='$selfie',estadia='$esta',activo='0',animo_salida='$eda',frase_salida='$fraseA' WHERE id='$mid'");
                        $sq2->execute();
                    }
                }



                if($CA == 0){
                    echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$_POST['act'].
                    '<br>enviado en tienda: '.$tienda.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                    ';
                }

                if($CA == 1){
                    unlink('evidencias/'.$nombrearchivo);
                    echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$_POST['act'].
                    '<br>enviado anteriormente en tienda: '.$tienda.
                    '
                    </h1>
                    </div>
                    </div>
                    ';
                }


            break;


            case 'Inventarios':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO inventarios(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,inventario,caducidad,gerente,distrito,cluster,decil,marca_R,tipo_inventario) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $marca = $linea['marca'];
                            $categoria = $linea['categoria'];
                            $subcategoria = $linea['subcategoria'];
                            $sku = $linea['sku'];
                            $sku_desc = $linea['sku_desc'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,$_POST['b'.$xx],$_POST['c'.$xx],$gerente,$distrito,$cluster,$decil,$marcaR,$_POST['tinv']]);
                    }
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;



            case 'Agotados':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO agotados(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,agotado,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                if($_POST['ago'] == 'SI'){
                    for($xx=1;$xx<=($_POST['ttl']);$xx++){
                        if(isset($_POST['a'.$xx])){
                            $marca = '';
                            $categoria = '';
                            $subcategoria = '';
                            $sku = '';
                            $sku_desc = '';
                            $IDP = $_POST['a'.$xx];
                            $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                            $consulta->execute();
                            foreach ($consulta as $linea){
                                $marca = $linea['marca'];
                                $categoria = $linea['categoria'];
                                $subcategoria = $linea['subcategoria'];
                                $sku = $linea['sku'];
                                $sku_desc = $linea['sku_desc'];
                            }
                            $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,'SI',$gerente,$distrito,$cluster,$decil,$marcaR]);
                        }
                    }
                }

                if($_POST['ago'] == 'NO'){
                    $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,'SIN AGOTADOS','SIN AGOTADOS','SIN AGOTADOS','SIN AGOTADOS','SIN AGOTADOS','SIN AGOTADOS',$gerente,$distrito,$cluster,$decil,$marcaR]);
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;

            case 'Precios':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO precios(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,precio,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $marca = $linea['marca'];
                            $categoria = $linea['categoria'];
                            $subcategoria = $linea['subcategoria'];
                            $sku = $linea['sku'];
                            $sku_desc = $linea['sku_desc'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,$_POST['b'.$xx],$gerente,$distrito,$cluster,$decil,$marcaR]);
                    }
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;

            case 'SOS':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO sos(folio,folio2,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,marca_R,frentes,gerente,distrito,cluster,decil,porcentaje) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    $mmc = strtoupper($_POST['a'.$xx]);
                    $mitot = $_POST['total'];
                    $numm = $_POST['b'.$xx];
                    $porcentaje = 0;
                    if($numm > 0){
                        $porcentaje = round(($numm/$mitot),2)*100;
                        $rtp3 = explode('-',$mmc);
                        $sql->execute([$TM,$TM.$xx,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$rtp3[0],$rtp3[1],$rtp3[2],$marcaR,$numm,$gerente,$distrito,$cluster,$decil,$porcentaje]);
                    }
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;

            case 'Ventas':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO ventas(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,ventas,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $marca = $linea['marca'];
                            $categoria = $linea['categoria'];
                            $subcategoria = $linea['subcategoria'];
                            $sku = $linea['sku'];
                            $sku_desc = $linea['sku_desc'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,$_POST['b'.$xx],$gerente,$distrito,$cluster,$decil,$marcaR]);
                    }
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;


            case 'Degustacion':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO degustacion(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,degustacion,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $marca = $linea['marca'];
                            $categoria = $linea['categoria'];
                            $subcategoria = $linea['subcategoria'];
                            $sku = $linea['sku'];
                            $sku_desc = $linea['sku_desc'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,$_POST['b'.$xx],$gerente,$distrito,$cluster,$decil,$marcaR]);
                    }
                }

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;


            case 'Canjes':
                $TM = time();
                $patch='evidencias';
                $nombrearchivo = str_replace(" ","",$TM.'_'.$tienda.'_canje_'.$_FILES['foto']['name']);
                $max_ancho = 1280;
                $max_alto = 900;
                if($_FILES['foto']['type']=='image/png' || $_FILES['foto']['type']=='image/jpeg' || $_FILES['foto']['type']=='image/gif'){
                    $medidasimagen= getimagesize($_FILES['foto']['tmp_name']);
                    if($medidasimagen[0] < 1280 && $_FILES['foto']['size'] < 100000){
                        move_uploaded_file($_FILES['foto']['tmp_name'], $patch.'/'.$nombrearchivo);
                    }
                    
                    else {
                        $rtOriginal=$_FILES['foto']['tmp_name'];
                        if($_FILES['foto']['type']=='image/jpeg'){
                            $original = imagecreatefromjpeg($rtOriginal);
                        }
                        else if($_FILES['foto']['type']=='image/png'){
                            $original = imagecreatefrompng($rtOriginal);
                        }
                        else if($_FILES['foto']['type']=='image/gif'){
                            $original = imagecreatefromgif($rtOriginal);
                        }
                
                        list($ancho,$alto)=getimagesize($rtOriginal);
                        $x_ratio = $max_ancho / $ancho;
                        $y_ratio = $max_alto / $alto;
                        if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){
                            $ancho_final = $ancho;
                            $alto_final = $alto;
                        }
                        elseif (($x_ratio * $alto) < $max_alto){
                            $alto_final = ceil($x_ratio * $alto);
                            $ancho_final = $max_ancho;
                        }
                        else{
                            $ancho_final = ceil($y_ratio * $ancho);
                            $alto_final = $max_alto;
                        }
                
                        $lienzo=imagecreatetruecolor($ancho_final,$alto_final); 
                        imagecopyresampled($lienzo,$original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto);
                        $cal=8;
                
                        if($_FILES['foto']['type']=='image/jpeg'){
                        imagejpeg($lienzo,$patch."/".$nombrearchivo);
                        }
                        else if($_FILES['foto']['type']=='image/png'){
                        imagepng($lienzo,$patch."/".$nombrearchivo);
                        }
                        else if($_FILES['foto']['type']=='image/gif'){
                        imagegif($lienzo,$patch."/".$nombrearchivo);
                        }
                    }
                    $selfie = 'http://levantamientos.com.mx/demos/evidencias/'.$nombrearchivo;
                }

                $sql = $pdo->prepare("INSERT INTO canjes(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,mecanica,canje,canjes,gerente,distrito,cluster,decil,marca_R,foto_ticket) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                for($xx=0;$xx<=0;$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM canjes_lista WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $mecanica = $linea['mecanica'];
                            $canje = $linea['canje'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$mecanica,$canje,1,$gerente,$distrito,$cluster,$decil,$marcaR,$selfie]);
                    }
                }

                $sql = $pdo->prepare("INSERT INTO canjes_ventas(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,marca,categoria,subcategoria,sku,sku_desc,ventas,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                for($xx=1;$xx<=($_POST['ttl']);$xx++){
                    if(isset($_POST['a'.$xx])){
                        $marca = '';
                        $categoria = '';
                        $subcategoria = '';
                        $sku = '';
                        $sku_desc = '';
                        $IDP = $_POST['a'.$xx];
                        $consulta = $pdo->prepare("SELECT * FROM productos WHERE id = '$IDP'");
                        $consulta->execute();
                        foreach ($consulta as $linea){
                            $marca = $linea['marca'];
                            $categoria = $linea['categoria'];
                            $subcategoria = $linea['subcategoria'];
                            $sku = $linea['sku'];
                            $sku_desc = $linea['sku_desc'];
                        }
                        $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$marca,$categoria,$subcategoria,$sku,$sku_desc,$_POST['b'.$xx],$gerente,$distrito,$cluster,$decil,$marcaR]);
                    }
                }


                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;

            case 'Encuesta':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO encuesta(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,escuchado_p1,comprado_p2,volver_comprar_p3,porque_p4,porque_no_comprado_p5,compro_lala_p6,porqueno_compro_lala_p7,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$_POST['p1'],$_POST['p2'],$_POST['p3'],$_POST['p4'],$_POST['p5'],$_POST['p6'],$_POST['p7'],$gerente,$distrito,$cluster,$decil,$marcaR]);

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;

            case 'Encuesta Promocionales':
                $TM = time();
                $sql = $pdo->prepare("INSERT INTO encuesta_promocionales(folio,fecha,hora,semana,usuario,nombre,usuario_supervisor,supervisor,area,territorio,subterritorio,canal,holding,formato,num_tienda,sap,tienda,promocional_regalo,productos,gerente,distrito,cluster,decil,marca_R) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $sql->execute([$TM,$fecha,$hora,$week,$usuario,$nombre,$username_supervisor,$nombre_supervisor,$area,$territorio,$subterritorio,$canal,$holding,$formato,$num_tienda,$sap,$tienda,$_POST['p1'],$_POST['p2'],$gerente,$distrito,$cluster,$decil,$marcaR]);

                echo '
                    <div style="position: relative;padding:100px 50px 20px 20px">
                    <div class="card-panel form-events transparent">
                    <h1>
                    Registro de '.$option.
                    '<br>enviado en tienda: '.$tienda.
                    '<br>folio captura: '.$TM.
                    '<br>dia '.$fecha.
                    '<br>a las '.$hora.
                    '</h1>
                    </div>
                    </div>
                ';
            break;
        }

        $RPTev = $_POST['reporte'];
        if($RPTev == 'Asistencia'){
            $RPTev = $_POST['act'];
        }
        $sql3rc = $pdo->prepare("INSERT INTO capturas(fecha,hora,usuario,tienda,reporte) VALUES (?,?,?,?,?)");
        $sql3rc->execute([$fecha,$hora,$_POST['usuarioo'],$tienda,$RPTev]);
    }


    if($horaH >= 23 || $horaH < 6){
        echo '
            <div style="position: relative;padding:100px 50px 20px 20px">
            <div class="card-panel form-events transparent">
            <h1>
            Registro de '.$option.
            '<br>NO ENVIADO POR SER <b>'.$hora.
            '</b></h1>
            </div>
            </div>
        ';
    }
}
?>