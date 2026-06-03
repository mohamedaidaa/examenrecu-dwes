<html>
<body>

<?php
session_start();
if (isset($_POST['fpreu'])) {
$min = $_POST['min'];
$max = $_POST['max'];

$array_productos = $_SESSION['productos'];
$cuentapreu = 0;

echo "<ul>";
for ($indice = 0; $indice<count($array_productos);$indice++) {
$preu = $array_productos[$indice]["preu"];
if ($preu >= $min && $preu <= $max) {
            
echo "<li>codi: " . $array_productos[$indice]['codi'];
echo " - nom: " . $array_productos[$indice]['nom'];
echo " - preu: " . $array_productos[$indice]['preu'];
echo " - stock: " . $array_productos[$indice]['stock'];
echo "</li>";
$cuentapreu++;
}
}
if ($cuentapreu == 0) {
echo "no hay productos con preu entre ese rango";
} else { 
echo "hay estos ".$cuentapreu." productos entre ese rango";
}

echo "<a href='productos.php'> Vuelva al inicio</a>";
} else {
echo "Error de navegacion- <a href='productos.php'> Vuelva al inicio</a>. ";

}
    ?>

</body>
</html>
