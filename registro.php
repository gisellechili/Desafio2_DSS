<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    //hashear contraseña
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_completo, correo, password) VALUES (?, ?, ?)");

    
    if ($stmt->execute([$nombre, $correo, $pass])) {
        header("Location: login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="estilos.css">
    <title>Registro Docente</title>
</head>
<body>
    <h1>Crear Cuenta Docente</h1>
    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre Completo" required>
        <input type="email" name="correo" placeholder="Correo Electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</body>
</html>