<?php
// Incluir la clase UserSession desde su nueva ubicación
require_once __DIR__ . '/../core/user_session.php';

$userSession = new UserSession();
$userSession->closeSession();

// Redirigir al login (raíz del proyecto)
header("Location: /somar/index.php");
exit();
?>