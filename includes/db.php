<?php
/*
class DB{
    private $host;
    private $db;
    private $user;
    private $password;
    private $charset;

    public function __construct(){
        // $this->host     = 'localhost';
        // $this->db       = 'demo_if';
        // $this->user     = 'root';
        // $this->password = '';

        
        $this->host     = '72.167.79.75';
        $this->db       = 'promotorias';
        $this->user     = 'promotoriasedicion';
        $this->password = 'promotoriasedicion';
        
        $this->charset  = 'utf8mb4';
    }

    function connect(){
        try{
            $connection = "mysql:host=" . $this->host . ";dbname=" . $this->db . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($connection, $this->user, $this->password, $options);

            return $pdo;
        }catch(PDOException $e){
            print_r('Error connection: ' . $e->getMessage());
        }
    }
}
*/

$this->host     = 'localhost:3307';
$this->db       = 'promotorias';
$this->user     = 'root';
$this->password = '';

?>
