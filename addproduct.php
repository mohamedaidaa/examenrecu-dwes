<html>
<head>
<title>producto</title>
</head>
<body>

<h2>Inserte aquí el nuevo producto</h2>

<form action="addproduct.php" method="POST">
codi: <input type="text" name="codi"/><br/>
nom: <input type="text" name="nom"/><br/>
distribuidor: <input type="text" name="distribuidor"/><br/>
preu <input type="text" name="preu"/><br/>
stock: <input type="text" name="stock"/><br/>
categoria: <input type="text" name="categoria"/><br/>

<input type="submit" name ="nuevo" value="Guardar">
</form>
<?php
session_start();

if (isset($_POST["nuevo"])){
include 'db.php';

$stmt = $conn->prepare("INSERT INTO productos (codi, nom, distribuidor, preu, stock, categoria)
VALUES (?, ?, ?, ?, ?, ?)");

$codi = $_POST['codi'];
$nom = $_POST['nom'];
$distribuidor = $_POST['distribuidor'];
$preu = $_POST['preu'];
$stock = $_POST['stock'];
$categoria = $_POST['categoria'];

$stmt->bind_param('sssdis', $codi, $nom, $distribuidor, $preu, $stock, $categoria);

$stmt->execute();

echo "Consulta ejecutada";

$stmt->close(); 
$conn->close(); 

header("Location:productos.php");
exit;

} else {
 echo "<a href= 'productos.php'> Vuelva al inicio</a>. ";
}
?>
</body>
</html>

