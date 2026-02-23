<?php
session_start();


if (!isset($_SESSION['inventario'])) {
    $_SESSION['inventario'] = array(
        "leche" => 0,
        "refresco" => 0
    );
}


if (isset($_POST['nombre'])) {
    $_SESSION['trabajador'] = $_POST['nombre'];
}

$mensaje = "";


if (isset($_POST['accion'])) {

    $producto = $_POST['producto'];
    $cantidad = intval($_POST['cantidad']);

    if ($cantidad < 0) {
        $mensaje = "Cantidad no válida.";
    } else {

        if ($_POST['accion'] == "Añadir") {
            $_SESSION['inventario'][$producto] += $cantidad;
        }

        if ($_POST['accion'] == "Quitar") {

            if ($_SESSION['inventario'][$producto] >= $cantidad) {
                $_SESSION['inventario'][$producto] -= $cantidad;
            } else {
                $mensaje = "Error: No hay suficientes unidades de " . $producto;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exercise02</title>
</head>
<body>

<h2>Gestión de Inventario</h2>


<form method="post">
    Nombre trabajador:
    <input type="text" name="nombre" required>
    <input type="submit" value="Guardar nombre">
</form>

<?php
if (isset($_SESSION['trabajador'])) {
    echo "<p>Trabajador actual: <strong>" . $_SESSION['trabajador'] . "</strong></p>";
}
?>

<hr>


<form method="post">

    Producto:
    <select name="producto">
        <option value="leche">Leche</option>
        <option value="refresco">Refresco</option>
    </select>

    Cantidad:
    <input type="number" name="cantidad" required>

    <br><br>

    <input type="submit" name="accion" value="Añadir">
    <input type="submit" name="accion" value="Quitar">
    <input type="reset" value="Reset">

</form>

<hr>

<h3>Inventario actual</h3>

Leche: <?php echo $_SESSION['inventario']['leche']; ?> <br>
Refresco: <?php echo $_SESSION['inventario']['refresco']; ?>

<br><br>

<?php
if ($mensaje != "") {
    echo "<p style='color:red;'>" . $mensaje . "</p>";
}
?>

</body>
</html>