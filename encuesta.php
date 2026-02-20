<?php
    include_once 'includes/user.php';
    include_once 'includes/user_session.php';
    $userSession = new UserSession();
    $user = new User();
    if(isset($_SESSION['user'])){
    //echo "hay sesion";
    $user->setUser($userSession->getCurrentUser());
?>

<?php include("includes/a_config.php");?>
<!DOCTYPE html>
<html>
<head>
    <?php include("includes/head-content.php");?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#myform').submit(function(){
                $("#con-form").css("display","none");
                $("#loader").css("display","");
            });
        });

        function SN1(N){
          var SN = document.getElementById('p'+N).value;
          document.getElementById('dv'+N).innerHTML = ''
          +'<input type="hidden" name="p2" id="p2" readonly>'
          +'<input type="hidden" name="p3" id="p3" readonly>'
          +'<input type="hidden" name="p4" id="p4" readonly>'
          +'<input type="hidden" name="p5" id="p5" readonly>'
          +'<h3>SPEECH</h3>'
          +'<div class="row">'
          +'<div class="input-field col s12 m8 l6">'
          +'<h5 class="title">Compró lala premia?</h5>'
          +'<select name="p6" id="p6" class="browser-default transparent" onchange="SN6(6)" required>'
          +'<option value="" disabled selected>Selecciona</option>'
          +'<option value="SI">SI</option>'
          +'<option value="NO">NO</option>'
          +'</select>'
          +'</div>'
          +'</div>'
          +'<div id="dv6">'
          +'</div>';

          if(SN == 'SI'){
            document.getElementById('dv'+N).innerHTML = ''
            +'<input type="hidden" name="p6" id="p6" readonly>'
            +'<input type="hidden" name="p7" id="p7" readonly>'
            +'<div class="row">'
            +'<div class="input-field col s12 m8 l6">'
            +'<h5 class="title">Lo habías Comprado Antes?'
            +'</h5>'
            +'<select name="p2" id="p2" class="browser-default transparent" onchange="SN2(2)" required>'
            +'<option value="" disabled selected>Selecciona</option>'
            +'<option value="SI">SI</option>'
            +'<option value="NO">NO</option>'
            +'</select>'
            +'</div>'
            +'</div>'
            +'<div id="dv2">'
            +'</div>'
          }
        }

        function SN2(N){
          var SN = document.getElementById('p'+N).value;
          document.getElementById('dv'+N).innerHTML = ''
          +'<input type="hidden" name="p3" id="p3" readonly>'
          +'<input type="hidden" name="p4" id="p4" readonly>'
          +'<div class="row"> '
          +'<div class="input-field col s12 m8 l6">'
          +'<h5 class="title">Porque no lo habías comprado?</h5>'
          +'<input type="text" name="p5" required>'
          +'</div>'
          +'</div>'
          +'<div class="row">'
          +'<button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4">ENVIAR</button>'
          +'</div>'

          if(SN == 'SI'){
            document.getElementById('dv'+N).innerHTML = ''
            +'<input type="hidden" name="p5" id="p5" readonly>'
            +'<div class="row">'
            +'<div class="input-field col s12 m8 l6">'
            +'<h5 class="title">Lo volverías a Comprar?</h5>'
            +'<select name="p3" id="p3" class="browser-default transparent" required>'
            +'<option value="" disabled selected>Selecciona</option>'
            +'<option value="SI">SI</option>'
            +'<option value="NO">NO</option>'
            +'</select>'
            +'</div>'
            +'</div>'
            +'<div class="row"> '
            +'<div class="input-field col s12 m8 l6">'
            +'<h5 class="title">Porqué?</h5>'
            +'<input type="text" name="p4" required>'
            +'</div>'
            +'</div>'
            +'<div class="row">'
            +'<button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4">ENVIAR</button>'
            +'</div>'
          }
        }

        function SN6(N){
          var SN = document.getElementById('p'+N).value;
          document.getElementById('dv'+N).innerHTML = ''
          +'<div class="row"> '
          +'<div class="input-field col s12 m8 l6">'
          +'<h5 class="title">Por qué?</h5>'
          +'<input type="text" name="p7" required>'
          +'</div>'
          +'</div>'
          +'<div class="row">'
          +'<button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4">ENVIAR</button>'
          +'</div>'

          if(SN == 'SI'){
            document.getElementById('dv'+N).innerHTML = ''
            +'<input type="hidden" name="p7" id="p7" readonly>'
            +'<div class="row">'
            +'<button type="submit" class="waves-effect waves-light btn save-event col s4 m4 l4 offset-s4 offset-m4 offset-l4">ENVIAR</button>'
            +'</div>'
          }
        }
    </script>
</head>

<body>
    <?php include("includes/navigation.php");?>
    
    <?php echo $user->PAGok();?>

    <div id="con-form">
        <div style="position: relative;padding:100px 50px 20px 20px">
            <div class="card-panel form-events transparent">
                <form action="0envioform.php" id="myform" method="POST" enctype="multipart/form-data" class="col s12 m12 l12">
                    <h4  class="center-align title-events">Encuesta</h4>
                    
                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                            <h5>Selecciona Tienda</h5>
                            <select name="tienda" id="tienda" class="browser-default" required>
                                <?php echo $user->mistiendas_ACT();?>
                            </select>
                        </div>
                    </div>

                    <div class="row"> 
                        <div class="input-field col s12 m8 l6">
                            <h5>Habia escuchado hablar de lala premia?</h5>
                            <select name="p1" id="p1" class="browser-default transparent" onchange="SN1(1)" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>

                    <div id="dv1">
                    </div>

                    <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser();?>" readonly>
                    <input type="hidden" name="reporte" value="Encuesta" readonly>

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