<?php
session_start();

if (isset($_POST["faumentar"])) {

$total = $_POST["total"];
if ($total == "") {
$total = 200;
}
$array_productos = $_SESSION["productos"];
for ($i = 0; $i < count($array_productos); $i++) {
$array_productos[$i]["preu"] += $total;
}
$_SESSION["productos"] = $array_productos;

echo "se ha aumentado el preu de todos los productos en $total euros.<br>";
echo "<a href='productos.php'>Volver al inicio</a>";

} else {
    echo "Error de navegación. <a href='productos.php'>Volver al inicio</a>";
}
?>
