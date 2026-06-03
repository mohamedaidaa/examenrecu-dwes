<html>
<head>
<title>Editar producto</title>
</head>
<body>

<h2>Editar producto</h2>

<?php
session_start();

if (isset($_POST["editar"])) {
    $posicion = $_POST["posicion"];
    $array_productos = $_SESSION["productos"];
    $producto = $array_productos[$posicion];
?>
    <form action="editar.php" method="POST">
        <input type="hidden" name="posicion" value="<?php echo $posicion; ?>"/>
        codi: <input type="text" name="codi" value="<?php echo $producto['codi']; ?>"/><br/>
        nom: <input type="text" name="nom" value="<?php echo $producto['nom']; ?>"/><br/>
        distribuidor: <input type="text" name="distribuidor" value="<?php echo $producto['distribuidor']; ?>"/><br/>
        preu: <input type="text" name="preu" value="<?php echo $producto['preu']; ?>"/><br/>
        stock: <input type="text" name="stock" value="<?php echo $producto['stock']; ?>"/><br/>
        categoria: <input type="text" name="categoria" value="<?php echo $producto['categoria']; ?>"/><br/>
        pais: <input type="text" name="pais" value="<?php echo $producto['pais']; ?>"/><br/>
        marca: <input type="text" name="marca" value="<?php echo $producto['marca']; ?>"/><br/>



        <input type="submit" name="guardar" value="Guardar cambios"/>
    </form>
<?php
} else if (isset($_POST["guardar"])) {
    $posicion = $_POST["posicion"];
    $array_productos = $_SESSION["productos"];

    $array_productos[$posicion]["codi"] = $_POST["codi"];
    $array_productos[$posicion]["nom"] = $_POST["nom"];
    $array_productos[$posicion]["distribuidor"] = $_POST["distribuidor"];
    $array_productos[$posicion]["preu"] = $_POST["preu"];
    $array_productos[$posicion]["stock"] = $_POST["stock"];
    $array_productos[$posicion]["categoria"] = $_POST["categoria"];
    $array_productos[$posicion]["pais"] = $_POST["pais"];
    $array_productos[$posicion]["marca"] = $_POST["marca"];




    $_SESSION["productos"] = $array_productos;

    header("Location: productos.php");
    exit;
} else {
    echo "Error de navegación. <a href='productos.php'>Vuelva al inicio</a>.";
}
?>

</body>
</html>

