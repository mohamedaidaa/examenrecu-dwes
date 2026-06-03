
<?php
include 'db.php';

$nombre = 'admin';
$contrasenya = '1234';
$grupo = 'admin';

$passHash = password_hash($contrasenya, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usuario (nombre, grupo, contrasenya) VALUES (?, ?, ?);");
$stmt->bind_param('sss', $nombre, $grupo, $passHash);
$stmt->execute();

$stmt->close(); 
$conn->close(); 
?>

