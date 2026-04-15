<?php
require_once "conexion.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM categoria WHERE id_categoria = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        echo "Categoría eliminada";
    } else {
        echo "Error al eliminar";
    }
}

$sql = "SELECT * FROM categoria";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$categorias = $stmt->fetchAll();
?>

<h2>Eliminar Categoría</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Descripción</th>
    <th>Acción</th>
</tr>

<?php foreach ($categorias as $c): ?>
<tr>
    <td><?= $c["id_categoria"] ?></td>
    <td><?= $c["descripcion"] ?></td>
    <td>
        <a href="?id=<?= $c["id_categoria"] ?>">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>