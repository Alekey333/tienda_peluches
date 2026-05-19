<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $img = $pdo->prepare("SELECT imagen FROM productos WHERE id_producto = ?"); $img->execute([$id]); $i = $img->fetchColumn();
    
    // Borrar imagen física si no es la por defecto
    if($i && $i != 'default.png' && file_exists('uploads/'.$i)) { unlink('uploads/'.$i); }
    
    // Borrar registro
    $pdo->prepare("DELETE FROM productos WHERE id_producto = ?")->execute([$id]);
}
header("Location: admin_productos.php"); exit();
?>