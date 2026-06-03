<html>
<head>
<title>producto</title>
</head>
<body>

<h2>Información del producto</h2>
<?php
session_start();

if (isset($_POST["detalle"])){
        $posicion = $_POST["posicion"];
        $array_productos = $_SESSION["productos"];
        echo "<ul>";
        echo "<li> codi: ".$array_productos[$posicion]["codi"]."</li>";
        echo "<li> nom: ".$array_productos[$posicion]["nom"]."</li>";
        echo "<li> distribuidor: ".$array_productos[$posicion]["distribuidor"]."</li>";
        echo "<li> preu: ".$array_productos[$posicion]["preu"]."</li>";
        echo "<li> stock: ".$array_productos[$posicion]["stock"]."</li>";
        echo "<li> categoria: ".$array_productos[$posicion]["categoria"]."</li>";
        echo "<li> pais: ".$array_productos[$posicion]["pais"]."</li>";
        echo "<li> marca: ".$array_productos[$posicion]["marca"]."</li>";

	echo "</ul>";

}
 echo "<br></br>";
 echo "<a href='productos.php'> Vuelva al inicio </a>.";
 


?>
</body>
</html>
