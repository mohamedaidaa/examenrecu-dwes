<html>
<head>
<title>producto</title>
</head>
<body>

<h2>Información del producto</h2>
<?php
session_start();

include 'db.php';

if (isset($_POST["detalle"])){
$id = $_POST["id"];

$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?;");
$stmt->bind_param('d',$id);
$stmt->execute();

$result= $stmt->get_result();
if ($result->num_rows == 1){
	$row = $result->fetch_assoc();
	echo "<ul>";
        echo "<li> codi: ".$row["codi"]."</li>";
        echo "<li> nom: ".$row["nom"]."</li>";
        echo "<li> distribuidor: ".$row["distribuidor"]."</li>";
        echo "<li> preu: ".$row["preu"]."</li>";
        echo "<li> stock: ".$row["stock"]."</li>";
        echo "<li> categoria: ".$row["categoria"]."</li>";

        echo "</ul>";
} else {
	echo "Ha ocurrido un error inesperado.";
}
}

 echo "<br></br>";
 echo "<a href='productos.php'> Vuelva al inicio</a>.";


?>
</body>
</html>

