<?php
require_once 'config/conexion.php';
require_once 'core/user.php';
require_once 'core/user_session.php';

$userSession = new UserSession();
$user = new User();

if (isset($_SESSION['user'])) {
    $user->setUser($userSession->getCurrentUser());
    header("Location: vistas/home.php");  // <-- Cambiar a vistas/home.php
    exit();
} elseif (isset($_POST['username']) && isset($_POST['password'])) {
    $userForm = $_POST['username'];
    $passForm = $_POST['password'];

    if ($user->userExists($userForm, $passForm)) {
        $userSession->setCurrentUser($userForm);
        $user->setUser($userForm);
        header("Location: vistas/home.php");  // <-- Cambiar a vistas/home.php
        exit();
    } else {
        $errorLogin = "Usuario o contraseña incorrectos";  // <-- Corregir texto
        include_once 'vistas/login.php';
    }
} else {
    include_once 'vistas/login.php';
}
?>
