<html>
<head>
<title>Venta de productos</title>
</head>
<body>

<h2>Listado de productos en venta</h2>
<br/>

<?php
session_start();

include 'db.php';

if (!isset($_SESSION['nombre'])) {
?>

<form action="login.php" method="POST">
Usuario: <input type="text" name="nombre"/>
Contraseña: <input type="password" name="contrasenya"/>
<input type="submit" name="iniciarsesion" value="Iniciar sesión"/>
</form>

<?php
} else {

    echo "Hola " . $_SESSION["nombre"] . " " . $_SESSION["apellido"];
?>

<br><br>

<form action="addproduct.php" method="POST">
    <input type="submit" name="add" value="Nuevo producto"/>
</form>
<form action="reset.php" method="POST">
    <input type="submit" name="logout" value="Cerrar sesión">
</form>
<?php
if (isset($_SESSION['nombre']) && $_SESSION['grupo'] == 'admin') {

    echo "<b>Añadir nuevo usuario</b><br/>";

    echo "<form action='anyadirusuario.php' method='POST'>";
    echo "<input type='submit' name='anyadirusuario' value='Nuevo usuario'/>";
    echo "</form>";
}
?>
<form action="lista_por_cate.php" method="POST">
    Categoria:
    <input type="text" name="categoria">
    <input type="submit" value="Buscar">
</form>

<?php
}
 
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    echo "<ul>";

    while($row = $result->fetch_assoc()) {

        echo "<li>";
        echo "codi: " . $row["codi"] . " | ";
        echo "nom: " . $row["nom"] . " | ";
        echo "distribuidor: " . $row["distribuidor"] . " | ";
        echo "preu: " . $row["preu"] . "€ | ";
        echo "stock: " . $row["stock"] . " | ";
        echo "categoria: " . $row["categoria"];
        echo "</li>";

        // BOTÓN DETALLES
        echo "<form action='detalle.php' method='POST'>";
        echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
        echo "<input type='submit' name='detalle' value='Detalles'>";
        echo "</form>";

        // SI ESTÁ LOGUEADO
        if (isset($_SESSION['nombre'])) {

            // BORRAR
            echo "<form action='borrar.php' method='POST'>";
            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
            echo "<input type='submit' name='borrar' value='Borrar'>";
            echo "</form>";

            // EDITAR
            echo "<form action='editar.php' method='POST'>";
            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
            echo "<input type='submit' name='editar' value='Editar'>";
            echo "</form>";
        }

        echo "<br>";
    }

    echo "</ul>";

} else {

    echo "No hay productos.";

}



$conn->close();
?>

</body>
</html>
