<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $descripcion = $_POST["descripcion"] ?? "";

    if ($descripcion != "") {

        $sql = "INSERT INTO categoria (descripcion) VALUES (:descripcion)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":descripcion", $descripcion);

        if ($stmt->execute()) {
            $mensaje = "Categoría insertada correctamente";
        } else {
            $mensaje = "Error al insertar";
        }

    } else {
        $mensaje = "Ingrese la descripción";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Categoría</title>
</head>
<body>

<h2>Insertar Categoría</h2>

<?php if ($mensaje != "") echo "<p>$mensaje</p>"; ?>

<form method="POST">
    <input type="text" name="descripcion" placeholder="Descripción de la categoría">
    <button type="submit">Guardar</button>
</form>

</body>
</html>