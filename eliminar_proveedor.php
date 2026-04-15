<?php
require_once "conexion.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM proveedor WHERE id_proveedor = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        echo "Proveedor eliminado";
    } else {
        echo "Error al eliminar";
    }
}

$sql = "SELECT * FROM proveedor";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$proveedores = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Proveedor</title>
</head>
<body>

<h2>Eliminar Proveedor</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Razón Social</th>
        <th>Dirección</th>
        <th>Teléfono</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($proveedores as $p): ?>
    <tr>
        <td><?= $p["id_proveedor"] ?></td>
        <td><?= $p["razonsocial"] ?></td>
        <td><?= $p["direccion"] ?></td>
        <td><?= $p["telefono"] ?></td>
        <td>
            <a href="?id=<?= $p["id_proveedor"] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>