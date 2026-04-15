<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombres   = $_POST["nombres"] ?? "";
    $apellidos = $_POST["apellidos"] ?? "";
    $direccion = $_POST["direccion"] ?? "";
    $telefono  = $_POST["telefono"] ?? "";

    if ($nombres != "" && $apellidos != "" && $direccion != "" && $telefono != "") {

        $sql = "INSERT INTO clientes (nombres, apellidos, direccion, telefono) 
                VALUES (:nombres, :apellidos, :direccion, :telefono)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nombres", $nombres);
        $stmt->bindParam(":apellidos", $apellidos);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":telefono", $telefono);

        if ($stmt->execute()) {
            $mensaje = "Cliente insertado correctamente";
        } else {
            $mensaje = "Error al insertar";
        }

    } else {
        $mensaje = "Complete todos los campos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Cliente</title>
</head>
<body>

<h2>Insertar Cliente</h2>

<?php if ($mensaje != "") echo "<p>$mensaje</p>"; ?>

<form method="POST">
    <input type="text" name="nombres" placeholder="Nombres"><br><br>
    <input type="text" name="apellidos" placeholder="Apellidos"><br><br>
    <input type="text" name="direccion" placeholder="Dirección"><br><br>
    <input type="text" name="telefono" placeholder="Teléfono"><br><br>

    <button type="submit">Guardar Cliente</button>
</form>

</body>
</html>