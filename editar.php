<html>
<title>Modificar</title>
<body>
<?php
session_start();
include 'db.php';

if (isset($_POST['editar'])) {
		$posicion = $_POST['id'];
		$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
		$stmt->bind_param('d', $posicion);
		$stmt->execute();
		$result = $stmt->get_result();
		if ($result->num_rows == 1) {
				$row = $result->fetch_assoc();
?>


<h2>Editar producto</h2>

<form action="editar.php" method="POST">
codi: <input type="text" name="codi" value="<?= $row['codi'] ?>"><br/>
nom: <input type="text" name="nom" value="<?= $row['nom'] ?>"><br/>
distribuidor: <input type="text" name="distribuidor" value="<?= $row['distribuidor'] ?>"><br/>
preu: <input type="text" name="preu" value="<?= $row['preu'] ?>"><br/>
stock: <input type="text" name="stock" value="<?= $row['stock'] ?>"><br/>
categoria: <input type="text" name="categoria" value="<?= $row['categoria'] ?>"><br/>


<input type="hidden" name="posicion" value="<?= $posicion ?>">
<input type="submit" name="guardarproducto" value="Actualizar">
</form>
<?php
	}
}
else if(isset($_POST['guardarproducto'])){
        $posicion = $_POST['posicion'];
        
        $codi = $_POST['codi'];
        $nom = $_POST['nom'];
        $distribuidor = $_POST['distribuidor'];
        $preu = $_POST['preu'];
        $stock = $_POST['stock'];
            $categoria = $_POST['categoria'];


$stmt = $conn->prepare("UPDATE productos 
SET codi=?, nom=?, distribuidor=?, preu=?, stock=?, categoria=? 
WHERE id=?");

$stmt->bind_param(
    'sssdisi',
    $codi,
    $nom,
    $distribuidor,
    $preu,
    $stock,
    $categoria,
    $posicion
);
        $stmt->execute();
        $stmt->close();

header("Location: productos.php");

} else{
        echo "<a href='productos.php'> Vuelve al inicio </a>";
      }

$conn->close();
?>


</body>
</html>

