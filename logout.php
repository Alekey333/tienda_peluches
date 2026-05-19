<?php
// Iniciar la sesión para poder destruirla
session_start();

// Eliminar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión completamente
session_destroy();

// Redirigir al login
header("Location: login.php");
exit();
?>