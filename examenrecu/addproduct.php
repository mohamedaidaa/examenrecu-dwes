<html>
<head>
<title>producto</title>
</head>
<body>

<h2>Inserte aquí el nuevo producto</h2>
<?php
session_start();

if (isset($_POST["add"])){
?>

<form action="addproduct.php" method="POST">

codi: <input type="text" name="codi"/><br/>
nom: <input type="text" name="nom"/><br/>
distribuidor: <input type="text" name="distribuidor"/><br/>
preu <input type="text" name="preu"/><br/>
stock: <input type="text" name="stock"/><br/>
categoria: <input type="text" name="categoria"/><br/>
pais: <input type="text" name="pais"/><br/>
marca: <input type="text" name="marca"/><br/>


<input type="submit" name ="nuevoproducto" value="Guardar">
</form>
<?php
} else if (isset($_POST["nuevoproducto"])){
$producto = [];
$producto["codi"] = $_POST["codi"];
$producto["nom"] = $_POST["nom"];
$producto["distribuidor"] = $_POST["distribuidor"];
$producto["preu"] = $_POST["preu"];
$producto["stock"] = $_POST["stock"];
$producto["categoria"] = $_POST["categoria"];
$producto["pais"] = $_POST["pais"];
$producto["marca"] = $_POST["marca"];


$array_productos = $_SESSION["productos"];
array_push($array_productos,$producto);
$_SESSION["productos"] = $array_productos;



header("Location:productos.php");
exit;

} else {
 echo "Error de navegación. <a href= 'productos.php'> Vuelva al inicio</a>. ";
}
?>
</body>
</html>
