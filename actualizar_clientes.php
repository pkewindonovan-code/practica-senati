<?php
require_once "conexion.php";

$mensaje = "";

// ACTUALIZAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id_cliente"] ?? "";
    $nombres = $_POST["nombres"] ?? "";
    $apellidos = $_POST["apellidos"] ?? "";
    $direccion = $_POST["direccion"] ?? "";
    $telefono = $_POST["telefono"] ?? "";

    if ($id != "" && $nombres != "" && $apellidos != "" && $direccion != "" && $telefono != "") {

        $sql = "UPDATE clientes 
                SET nombres = :nombres, apellidos = :apellidos, direccion = :direccion, telefono = :telefono
                WHERE id_cliente = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nombres", $nombres);
        $stmt->bindParam(":apellidos", $apellidos);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            $mensaje = "Cliente actualizado correctamente";
        } else {
            $mensaje = "Error al actualizar";
        }

    } else {
        $mensaje = "Complete todos los campos";
    }
}

// MOSTRAR DATOS
$sql = "SELECT * FROM clientes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Clientes</title>
</head>
<body>

<h2>Actualizar Clientes</h2>

<?php if ($mensaje != "") echo "<p>$mensaje</p>"; ?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Dirección</th>
        <th>Teléfono</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($clientes as $c): ?>
    <tr>
        <form method="POST">
            <td>
                <?= $c["id_cliente"] ?>
                <input type="hidden" name="id_cliente" value="<?= $c["id_cliente"] ?>">
            </td>
            <td>
                <input type="text" name="nombres" value="<?= $c["nombres"] ?>">
            </td>
            <td>
                <input type="text" name="apellidos" value="<?= $c["apellidos"] ?>">
            </td>
            <td>
                <input type="text" name="direccion" value="<?= $c["direccion"] ?>">
            </td>
            <td>
                <input type="text" name="telefono" value="<?= $c["telefono"] ?>">
            </td>
            <td>
                <button type="submit">Actualizar</button>
            </td>
        </form>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>