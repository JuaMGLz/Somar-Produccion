<?php
    $pdo = '';
    // $host     = 'localhost';
    // $db       = 'demo_if';
    // $user     = 'root';
    // $password = '';

 
    $host     = '72.167.79.75';
    $db       = 'promotorias';
    $user     = 'promotoriasedicion';
    $password = 'promotoriasedicion';

    $charset  = 'utf8mb4';
    $connection = "mysql:host=" .$host. ";dbname=" .$db. ";charset=" .$charset;
    $pdo = new PDO($connection,$user,$password);
?>