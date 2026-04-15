<?php
require_once "conexion.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM clientes WHERE id_cliente = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        echo "Cliente eliminado";
    } else {
        echo "Error al eliminar";
    }
}

$sql = "SELECT * FROM clientes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Clientes</title>
</head>
<body>

<h2>Eliminar Clientes</h2>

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
        <td><?= $c["id_cliente"] ?></td>
        <td><?= $c["nombres"] ?></td>
        <td><?= $c["apellidos"] ?></td>
        <td><?= $c["direccion"] ?></td>
        <td><?= $c["telefono"] ?></td>
        <td>
            <a href="?id=<?= $c["id_cliente"] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>