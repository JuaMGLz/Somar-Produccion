<?php
include_once 'conexion.php';

if (!class_exists('User')) {
    class User {
        private $nombre;
        private $username;
        private $puesto;
        private $marca;

        public function userExists($user, $pass){
            global $pdo;
            $query = $pdo->prepare('SELECT * FROM usuarios WHERE username = :user AND password = :pass');
            $query->execute(['user' => $user, 'pass' => $pass]);
            return $query->rowCount() > 0;
        }

        public function setUser($user){
            global $pdo;
            $query = $pdo->prepare('SELECT * FROM usuarios WHERE username = :user');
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