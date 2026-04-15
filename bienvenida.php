<?php
session_start();
require 'db.php';

if (!isset($_SESSION['docente'])) {
    header("Location: login.php");
    exit();
}

//Agregar estudiante
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre_estudiante'];
    $nota = $_POST['nota'];
    $stmt = $pdo->prepare("INSERT INTO estudiantes (nombre, nota) VALUES (?, ?)");
    $stmt->execute([$nombre, $nota]);
    header("Location: bienvenida.php"); // Recargar para limpiar el POST
}

//Eliminar estudiante
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: bienvenida.php");
}

//Obtener lista actualizada
$stmt = $pdo->query("SELECT * FROM estudiantes ORDER BY id DESC");
$estudiantes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Gestión de Notas</title>
</head>
<body>
    <header style="text-align: center;">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['docente']); ?></h1>
        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
    </header>

    <hr style="width: 100%; margin: 20px 0;">

    <section>
        <h3>Registrar Nueva Nota</h3>
        <form method="POST" style="max-width: 600px; display: flex; gap: 10px; flex-direction: row; align-items: center;">
            <input type="text" name="nombre_estudiante" placeholder="Nombre del alumno" required>
            <input type="number" step="0.1" name="nota" placeholder="Nota" required style="width: 100px;">
            <button type="submit" name="agregar" style="width: auto;">Guardar</button>
        </form>
    </section>

    <section style="width: 100%; display: flex; flex-direction: column; align-items: center;">
        <h3>Listado de Estudiantes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Nota</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td>#<?php echo $e['id']; ?></td>
                    <td><?php echo htmlspecialchars($e['nombre']); ?></td>
                    <td><strong><?php echo $e['nota']; ?></strong></td>
                    <td>
                        <a href="bienvenida.php?eliminar=<?php echo $e['id']; ?>" 
                           onclick="return confirm('¿Seguro que deseas eliminar esta nota?')" 
                           style="color: #e74c3c;">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</body>
</html>>Nota Final</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td><?php echo $e['nombre']; ?></td>
                    <td><strong><?php echo $e['nota']; ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>