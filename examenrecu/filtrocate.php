<html>
<body>

<?php
session_start();
if (isset($_POST['categoria']) && !empty($_POST['categoria'])) {
        $categoria = $_POST['categoria'];
        $array_productos = $_SESSION['productos'];
        $cuentacategoria = 0;

        echo "<ul>";
        for ($indice = 0; $indice < count($array_productos); $indice++) {
            if ($array_productos[$indice]['categoria'] == $categoria) {
                echo "<li>codi: " . $array_productos[$indice]['codi'];
                echo " - nom: " . $array_productos[$indice]['nom'];
                echo " - categoria: " . $array_productos[$indice]['categoria'];
                echo " - preu: " . $array_productos[$indice]['preu'];
                echo "</li>";
                $cuentacategoria++;
            }
        }
        if ($cuentacategoria == 0) {
            echo "No se encontraron productos de categoria:  " . $categoria;
        } else { 
		echo "Hay ".$cuentacategoria." productos de la categoria: " .$categoria;
	}
        echo "<ul>";
        echo "<a href='productos.php'> Vuelva al inicio</a>";
    } else {
	echo "Error de navegacion- <a href='productos.php'> Vuelva al inicio</a>. ";

}
    ?>

</body>
</html>
