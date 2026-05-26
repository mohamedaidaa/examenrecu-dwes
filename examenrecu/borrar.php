<html>
<head>
<title>Borrar</title>
</head>
<body>

<?php
session_start();
if (isset($_POST["borrar"])){
        $posicion = $_POST["posicion"];
        $array_productos = $_SESSION["productos"];
	unset($array_productos[$posicion]);
	$_SESSION["productos"] = array_values($array_productos);
}

header("Location:productos.php");

?>
</body>
</html>
