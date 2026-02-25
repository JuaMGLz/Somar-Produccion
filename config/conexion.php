<?php
/*
    // CÓDIGO PREVIO (NUBE) - MANTENER PARA PRODUCCIÓN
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

    $host     = 'localhost:3307';
    $db       = 'promotorias';
    $user     = 'root';
    $password = '';
*/

// --- CONFIGURACIÓN PARA LOCAL (XAMPP PUERTO 3307) ---
$host     = '127.0.0.1'; 
$port     = '3307';      
$db       = 'promotorias'; // Asegúrate que este nombre sea igual al de phpMyAdmin
$user     = 'root';
$password = ''; // Pon aquí la contraseña si le pusiste una en Workbench/XAMPP
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

try {
    // Definimos la variable $pdo que requiere user.php
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // echo "Conexión local establecida en puerto 3307"; 
} catch (PDOException $e) {
    die("Error de conexión local: " . $e->getMessage());
}
?>