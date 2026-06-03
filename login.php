<?php
session_start();
include 'db.php';

$nombre = $_POST['nombre'];
$contrasenya = $_POST['contrasenya'];


$stmt = $conn->prepare(
	"SELECT id, nombre, grupo, contrasenya FROM usuario WHERE nombre = ?"
);
$stmt->bind_param("s", $nombre);
$stmt->execute();

$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) { if (password_verify($contrasenya, $user['contrasenya'])) {

$_SESSION['id'] = $user['id'];
$_SESSION['nombre'] = $user['nombre'];
$_SESSION['grupo'] = $user['grupo'];

header("Location: productos.php");
exit;
    }
}

echo "Usuario o contraseña incorrectos";


?>
