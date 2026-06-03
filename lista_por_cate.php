<html>
<head>
<title>Detalle Coches</title> 
<style>
    		body{
    			background-color: red;
    		}
</style>
</head>
<body>
<h2>Detalle producto por categoria</h2>
	    
<?php
session_start();
include 'db.php';
		
if (isset($_POST['categoria'])) {

$categoria = $_POST['categoria'];
$stmt = $conn->prepare("SELECT * FROM productos WHERE categoria=?;");
$stmt->bind_param('s', $categoria);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0){				
echo "<ul>";
while ($row = $result->fetch_assoc()){
    echo "<li>";
        echo "codi: " . $row["codi"] . " | ";
        echo "nom: " . $row["nom"] . " | ";
        echo "distribuidor: " . $row["distribuidor"] . " | ";
        echo "preu: " . $row["preu"] . "€ | ";
        echo "stock: " . $row["stock"] . " | ";
        echo "categoria: " . $row["categoria"];
        echo "</li>";
				}

				echo "</ul>";
			}
			$stmt->close();
		}
		$conn->close();

		echo "<a href='productos.php'> Vuelve al inicio </a>";
		?>
	</body>
</html>
