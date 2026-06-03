<?php
session_start();
include 'db.php';

if (isset($_POST['borrar'])) {

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
}

$conn->close();
header("Location: productos.php");
exit;





