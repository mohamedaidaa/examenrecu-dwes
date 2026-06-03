
<html>
<body>

<?php
session_start();

if (isset($_GET["fmarca"])) {
    $marca = $_GET["marca"];
    $array_productos = $_SESSION["productos"];
    $contador = 0;
    echo "<ul>";

    for ($indice = 0; $indice < count($array_productos); $indice++) {
        if ($array_productos[$indice]["marca"] == $marca) {
            echo "<li>";
            echo "codi: " . $array_productos[$indice]["codi"];
            echo " - nom: " . $array_productos[$indice]["nom"];
            echo " - distribuidor: " . $array_productos[$indice]["distribuidor"];
            echo " - preu: " . $array_productos[$indice]["preu"];
            echo "</li>";
            $contador++;
        }
    }

    echo "</ul>";
    if ($contador == 0) {
        echo "no hay productos de esa marca";
    } else {
        echo "Hay " . $contador . " productos con esa marca.";
    }
echo "<a href='productos.php'> Vuelva al inicio</a>";
} else {

    echo "Error de navegación.";

}

?>


</body>
</html>
