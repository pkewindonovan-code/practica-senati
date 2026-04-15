<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $razonsocial = $_POST["razonsocial"] ?? "";
    $direccion   = $_POST["direccion"] ?? "";
    $telefono    = $_POST["telefono"] ?? "";

    if ($razonsocial != "" && $direccion != "" && $telefono != "") {

        $sql = "INSERT INTO proveedor (razonsocial, direccion, telefono) 
                VALUES (:razonsocial, :direccion, :telefono)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":razonsocial", $razonsocial);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":telefono", $telefono);

        if ($stmt->execute()) {
            $mensaje = "Proveedor insertado correctamente";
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
    <title>Insertar Proveedor</title>
</head>
<body>

<h2>Insertar Proveedor</h2>

<?php if ($mensaje != "") echo "<p>$mensaje</p>"; ?>

<form method="POST">
    <input type="text" name="razonsocial" placeholder="Razón Social"><br><br>
    <input type="text" name="direccion" placeholder="Dirección"><br><br>
    <input type="text" name="telefono" placeholder="Teléfono"><br><br>

    <button type="submit">Guardar Proveedor</button>
</form>

</body>
</html>