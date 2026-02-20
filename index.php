<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();

if(isset($_SESSION['user'])){
    $user->setUser($userSession->getCurrentUser());
    header("Location: home.php");
    exit();
} else if(isset($_POST['username']) && isset($_POST['password'])){
    
    $userForm = $_POST['username'];
    $passForm = $_POST['password'];

    if($user->userExists($userForm, $passForm)){
        $userSession->setCurrentUser($userForm);
        $user->setUser($userForm);
        header("Location: home.php");
        exit();
    } else {
        $errorLogin = "Usuario o contraseña incorrectos";
        include_once 'vistas/login.php';
    }
} else {
    include_once 'vistas/login.php';
}
?>