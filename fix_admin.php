<?php
require_once 'config/conexion.php';
// Nueva contraseña con Mayúscula, número y el guion bajo (_)
$pass_plana = 'Admin_Peluches1';
$hash = password_hash($pass_plana, PASSWORD_DEFAULT);

$pdo->query("UPDATE usuarios SET password = '$hash', rol = 'admin' WHERE correo = 'admin@peluches.com'");

echo "<h2 style='color: green;'>¡ÉXITO! La contraseña del admin ha sido reparada.</h2>";
echo "<p>Correo: <b>admin@peluches.com</b></p>";
echo "<p>Nueva Contraseña: <b>$pass_plana</b></p>";
echo "<p>Ya puedes borrar este archivo y probar el Login.</p>";
?>