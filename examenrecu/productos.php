<html>
<head>
<title>Mi Formulario</title>
</head>
<body>
 <h2>Listado de Productos:</h2>


<form action="filtrocate.php" method="POST">
<input type="text" name="categoria" placeholder="Ingresa la categoria del producto" />
<input type="submit" name="fcate" value="Buscar" />
</form>

<br><br>


<form action="addproduct.php" method="POST">
<input type="submit" name="add" value="nuevo producto" />
</form>


<h1>ingressa la marca del producto</h1>

<form action="filtromarca.php" method="GET">
<input type="text" name="marca"/>
<input type="submit" name="fmarca" value="Buscar" />
</form>

<h1>precio filtro</h1>

<form action="preciofiltro.php" method="POST">
 <input type="text" name="min"/>
 <input type="text" name="max"/>
<input type="submit" name="fpreu" value="Buscar" />
</form>

<h1>aumentar</h1>

<form action="aumentar.php" method="POST">
 <input type="text" name="total"/>
<input type="submit" name="faumentar" value="Buscar" />
</form>


<?php
session_start();
if (isset($_SESSION['productos'])) {
        $array_productos = $_SESSION['productos'];
        echo "<ul>";
	for ($indice = 0; $indice < count($array_productos); $indice++) {
		echo "<li>codi: " . $array_productos[$indice]['codi'];
		echo " - nom: " . $array_productos[$indice]['nom']; 
		echo " - distribuidor: " . $array_productos[$indice]['distribuidor'] . "</li>";
		echo "<form method='POST' action='detalle.php' style='display:inline'>";
		echo "<input type='hidden' name='posicion' value='$indice' />";
		echo "<input type='submit' name='detalle' value='Detalles' />";
		echo "</form>";

		echo "<form method='POST' action='borrar.php'>";
                echo "<input type='hidden' name='posicion' value='$indice' />";
                echo "<input type='submit' name='borrar' value='Borrar' />";
                echo "</form>";

		echo "<form method='POST' action='editar.php'>";
		echo "<input type='hidden' name='posicion' value='$indice'/>";
		echo "<input type='submit' name='editar' value='Editar' />";
		echo "</form>";

		echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "No hay productos en venta almacenados.";
        $array_productos = [];
        $_SESSION['productos'] = $array_productos;
}
?>
</body>
</html>
