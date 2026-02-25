<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/core/user_session.php';
    $userSession = new UserSession();
    $user = new User();
    if(isset($_SESSION['user'])){
    //echo "hay sesion";
    $user->setUser($userSession->getCurrentUser());
?>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/config/a_config.php";?>
<!DOCTYPE html>
<html>
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/head-content.php";?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#myform').submit(function(){
                $("#con-form").css("display","none");
                $("#loader").css("display","");
            });
        });

        $(document).ready(function(){
            // $('#tienda').on('change', function(){
                var tienda = $('#tienda').val();
                var muser = $('#usuarioo').val();
                if(tienda != ''){
                $('#tienda').prop("disabled",true);
                var option = 'DATA_VENTAS';
                $('#DT').html('');
                $.ajax({
                    type:'POST',
                    url:'/Somar/procesos/ajax/ajaxdep.php',
                    data:{option:option,tienda:tienda,muser:muser},
                    success:function(html){
                        $('#DT').html(html);
                        $('#tienda').prop("disabled", false );
                    }
                });
                }
            // });
        });


        function CBX(N){
          var ttl = parseInt(document.getElementById('ttl').value);
          var cc = '';
          document.getElementById('ENVIO').disabled = true;

          document.getElementById('b'+N).readOnly = true;
          document.getElementById('b'+N).required = false;
          document.getElementById('b'+N).value = '';
          if(document.getElementById('a'+N).checked){
            document.getElementById('b'+N).readOnly = false;
            document.getElementById('b'+N).required = true;
          }

          for(var cx=1;cx<=ttl;cx++){
            if(document.getElementById('a'+cx).checked){
              cc++;
            }
          }

          if(cc > 0){
            for(var cx=1;cx<=ttl;cx++){
              document.getElementById('ENVIO').disabled = false;
            }
          }
        }
    </script>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>
    
    <?php echo $user->PAGok();?>

    <div id="con-form">
        <div style="position: relative;padding:100px 50px 20px 20px">
            <div class="card-panel form-events transparent">
                <form action="/Somar/0envioform.php" id="myform" method="POST" enctype="multipart/form-data" class="col s12 m12 l12">
                    <h4  class="center-align title-events">Ventas</h4>
                    
                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                            <h5>Selecciona Tienda</h5>
                            <select name="tienda" id="tienda" class="browser-default" required style="padding-left:12px;">
                                <option value="" disabled selected>Selecciona una tienda</option>
                                <?php
                                    include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
                                    $u_actual = $user->getUser();
                                    try {
                                        $stmtT = $pdo->prepare("SELECT DISTINCT tienda FROM universo_tiendas WHERE username = ? ORDER BY tienda ASC");
                                        $stmtT->execute([$u_actual]);
                                        foreach ($stmtT as $t) {
                                            $tienda = htmlspecialchars($t['tienda']);
                                            echo "<option value=\"$tienda\">$tienda</option>";
                                        }
                                    } catch (Exception $e) {
                                        // silencioso
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div id="DT">
                    </div>

                    <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser();?>" readonly>
                    <input type="hidden" name="reporte" value="Ventas" readonly>

                </form>
            </div>
        </div>
    </div>

    <div id="loader" style="display:none">
        <section>
            <div class="content-mc">
            <div class="preloader-wrapper big active">
                    <div class="spinner-layer spinner-blue-only">
                      <div class="circle-clipper left">
                        <div class="circle"></div>
                      </div><div class="gap-patch">
                        <div class="circle"></div>
                      </div><div class="circle-clipper right">
                        <div class="circle"></div>
                      </div>
                    </div>
                </div>
                <div class="preloader-wrapper big active">
                    <div class="spinner-layer spinner-blue-only">
                      <div class="circle-clipper left">
                        <div class="circle"></div>
                      </div><div class="gap-patch">
                        <div class="circle"></div>
                      </div><div class="circle-clipper right">
                        <div class="circle"></div>
                      </div>
                    </div>
                </div>
                <p>Cargando...</p>
                <div class="progress">
                    <div class="indeterminate"></div>
                </div>
            </div>
        </section>
    </div>

</body>
</html>

<?php }
    else if(isset($_POST['username']) && isset($_POST['password'])){
    
        $userForm = $_POST['username'];
        $passForm = $_POST['password'];
        $user = new User();
        if($user->userExists($userForm, $passForm)){
            //echo "Existe el usuario";
            $userSession->setCurrentUser($userForm);
            $user->setUser($userForm);
            include_once 'vistas/home.php';
      
        }else{
            //echo "No existe el usuario";
            $errorLogin = '<font class="error_login">Nombre de usuario y/o password incorrecto</font>';
            include_once 'vistas/login.php';
        }
    }else{
        //echo "login";
        include_once 'vistas/login.php';
    }
    ?>
