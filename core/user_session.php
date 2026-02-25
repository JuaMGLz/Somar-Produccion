<?php
class UserSession{
    public function __construct(){
        // Configuración y arranque de sesión SOLO si aún no está activa
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.gc_maxlifetime', 10800);
            ini_set('session.cookie_lifetime', 10800);
            ini_set('session.gc_probability', 1);
            ini_set('session.gc_divisor', 100);
            session_set_cookie_params(10800);
            session_start();
        }
    }
    public function setCurrentUser($user){
        $_SESSION['user'] = $user;
        // setcookie('user',$user,time()+3600*24*2);
    }
    public function getCurrentUser(){
        return $_SESSION['user'];
    }
    public function closeSession(){
        session_unset();
        session_destroy();
    }
}
?>
