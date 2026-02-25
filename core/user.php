<?php
// Usamos __DIR__ para asegurar que encuentre conexion.php sin importar desde dónde se llame
include_once __DIR__ . '/../config/conexion.php';

if (!class_exists('User')) {
    class User {
        private $nombre;
        private $username;
        private $puesto;
        private $marca;
        private $db;

        public function __construct() {
            // Importamos la variable $pdo definida en conexion.php
            global $pdo; 
            
            // Verificamos si la conexión existe, si no, lanzamos un error claro
            if (!$pdo) {
                die("Error: La variable de conexión \$pdo no está definida. Revisa includes/conexion.php");
            }
            $this->db = $pdo;
        }

        public function userExists($user, $pass){
            // Ahora usamos $this->db que ya tiene la conexión validada
            $query = $this->db->prepare('SELECT * FROM usuarios WHERE username = :user AND password = :pass');
            $query->execute(['user' => $user, 'pass' => $pass]);
            
            return $query->rowCount() > 0;
        }

        public function setUser($user){
            $query = $this->db->prepare('SELECT * FROM usuarios WHERE username = :user');
            $query->execute(['user' => $user]);
            
            foreach ($query as $currentUser) {
                $this->nombre   = $currentUser['nombre'];
                $this->username = $currentUser['username'];
                $this->puesto   = $currentUser['puesto'] ?? 'Promotor'; 
                $this->marca    = $currentUser['marca'] ?? 'San Marcos';
            }
        }

        public function getNombre(){ return $this->nombre; }
        public function getUser(){ return $this->username; }
        public function getPuesto(){ return $this->puesto; }
        public function getMarca(){ return $this->marca; }
        public function misRPTS(){ return 0; } 
    }
}
?>