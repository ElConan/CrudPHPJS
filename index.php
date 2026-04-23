<?php
// parte 1
include 'conexion.php';

if (isset($_GET['eliminar'])) {
    $idEliminar = $_GET['eliminar'];

    $sql = "DELETE FROM usuario WHERE id = $idEliminar";
    $conexion->query($sql);

    header("Location: index.php");
}

$editando = false;
$usuario = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM usuario WHERE id = $id";
    $result = $conexion->query($sql);
    $usuario = $result->fetch_assoc();
    $editando = true;
}

if ($_POST) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $fecha = $_POST['fecha_nacimiento'];
    $edad = $_POST['edad'];

    if ($id) {
        $sql = "UPDATE usuario SET 
            nombre='$nombre',
            email='$email',
            direccion='$direccion',
            fecha_nac='$fecha',
            edad='$edad'
            WHERE id=$id";
    } else {
        $sql = "INSERT INTO usuario (nombre, email, direccion, fecha_nac, edad)
                VALUES ('$nombre', '$email', '$direccion', '$fecha', '$edad')";
    }

    $conexion->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h1>Usuarios</h1>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= $usuario['id'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre"
            value="<?= $usuario['nombre'] ?? '' ?>" required>

        <input type="email" name="email" placeholder="Email"
            value="<?= $usuario['email'] ?? '' ?>" required>

        <input type="text" name="direccion" placeholder="Dirección"
            value="<?= $usuario['direccion'] ?? '' ?>" required>

        <input type="date" name="fecha_nacimiento"
            value="<?= $usuario['fecha_nac'] ?? '' ?>" required>

        <input type="number" name="edad" placeholder="Edad"
            value="<?= $usuario['edad'] ?? '' ?>" required>

        <button type="submit">
            <?= $editando ? "Actualizar Usuario" : "Crear Usuario" ?>
        </button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>Fecha de Nacimiento</th>
                <th>Edad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'conexion.php';

            $sql = "SELECT * FROM usuario";
            $result = $conexion->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . $row["nombre"]. "</td><td>" . $row["email"]. "</td><td>" . $row["direccion"]. "</td><td>" . $row["fecha_nac"]. "</td><td>" . $row["edad"]. "</td><td><a href='index.php?id=" . $row["id"] . "'>Editar</a> | <a href='index.php?eliminar=" . $row["id"] . "' 
   onclick=\"return confirm('¿Seguro que deseas eliminar?')\">
   Eliminar
</a></td></tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No hay usuarios registrados</td></tr>";
            }

            $conexion->close();
            ?>

        </tbody>
    </table>

    
<!-- parte2 -->
<h2>Usuarios (API)</h2>

<!-- BUSCADOR -->
<input type="text" id="buscar" placeholder="Buscar por nombre">

<!-- FILTRO -->
<select id="filtro">
    <option value="">Todas las ciudades</option>
</select>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Ciudad</th>
        </tr>
    </thead>
    <tbody id="tabla"></tbody>
</table>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
<script src="app.js"></script>
</body>
</html>