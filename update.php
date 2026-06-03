<html>
<head>
<title>Modificar</title>
</head>
<body>

<?php
session_start();

include 'db.php';

if(isset($_POST["editar"])) {
	$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?;");
	
?>
<form action="update.php" method= "POST">
codi: <input type="text" name="codi" value="<?=$row['codi']  ?>" /><br/>
nom: <input type="text" name="nom" value="<?=$row['nom']  ?>" /><br/>
distribuidor: <input type="text" name="distribuidor" value="<?=$row['distribuidor']  ?>" /><br/>
preu: <input type="text" name="preu" value="<?=$row['preu']  ?>" /><br/>
stock: <input type="text" name="stock" value="<?=$row['stock']  ?>" /><br/>
categoria: <input type="text" name="categoria" value="<?=$row['categoria']  ?>" /><br/>


<input type="hidden" name="posicion" value="<?= $posicion?>"/>
<input type="submit" name="guardarproducto" value="Actualizar">
<?php

	$stmt->close();
	} else {
		echo "Ha habido un error inesperado- <a href='productos.php'> Vuelva al inicio</a>"; 
		}


$conn->close();
?>
</body>
</html>
