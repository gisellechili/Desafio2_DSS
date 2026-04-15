<?php
$host = 'localhost';
$db   = 'sistema_notas';
$user = 'root';
$pass = ''; 
try {
    //objeto de conexion reutilizable en los otros archivos
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: Inténtelo más tarde.");
}
?>