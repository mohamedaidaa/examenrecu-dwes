<?php
session_start();

if (isset($_POST['guardarusuario'])) {

    include 'db.php';

    $nombre = $_POST['nombre'];
    $grupo = $_POST['grupo'];
    $passHash = password_hash($_POST['contrasenya'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO usuario (nombre, grupo, contrasenya)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $nombre, $grupo, $passHash,);

    $stmt->execute();

    $stmt->close();
    $conn->close();

    header("Location: productos.php");
    exit;
}
?>

<html>
<head>
<title>Nuevo usuario</title>
</head>

<body>

<?php
if (isset($_POST['anyadirusuario'])) {
?>

<h1>Nuevo Usuario</h1>

<form action="anyadirusuario.php" method="POST">

Usuario:
<input type="text" name="nombre"><br><br>

Contraseña:
<input type="password" name="contrasenya"><br><br>



<select name="grupo">
    <option value="admin">Admin</option>
    <option value="usuario">Usuario</option>

</select>

<br><br>

<input type="submit" name="guardarusuario" value="Guardar">

</form>

<br>

<a href="productos.php">Volver al inicio</a>

<?php
} else {

    header("Location: productos.php");
    exit;
}
?>

</body>
</html>
