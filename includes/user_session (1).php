<?php
class UserSession{
    public function __construct(){
        // $session_lifetime = 3600 * 24 * 2; // 2 days
        // session_set_cookie_params ($session_lifetime);
        
        ini_set('10',10800);
        session_set_cookie_params(10800);

        # Enable session garbage collection with a 1% chance of
        # running on each session_start()
        ini_set('session.gc_probability', 1);
        ini_set('session.gc_divisor', 100);

        session_start();
        // $_SESSION['timeout'] = time()+3600*24*2;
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