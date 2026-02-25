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
    </script>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/Somar/includes/navigation.php";?>
    
    <?php echo $user->PAGok();?>

    <div id="con-form">
        <div style="position: relative;padding:100px 50px 20px 20px">
            <div class="card-panel form-events transparent">
                <form action="/Somar/0envioform.php" id="myform" method="POST" enctype="multipart/form-data" class="col s12 m12 l12">
                    <h4  class="center-align title-events">Dashboard</h4>
                    
                    <iframe width="100%" height="950" src="https://datastudio.google.com/embed/reporting/fe127340-1f22-4ec7-8cde-0ab712f7c3f5/page/cPhnC" frameborder="0" style="border:0" allowfullscreen></iframe>
                    
                    <input type="hidden" name="usuarioo" id="usuarioo" value="<?php echo $user->getUser();?>" readonly>
                    <input type="hidden" name="reporte" value="Dashboard" readonly>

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
