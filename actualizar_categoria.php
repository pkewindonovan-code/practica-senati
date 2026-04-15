<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id_categoria"] ?? "";
    $descripcion = $_POST["descripcion"] ?? "";

    if ($id != "" && $descripcion != "") {
        $sql = "UPDATE categoria 
                SET descripcion = :descripcion 
                WHERE id_categoria = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            $mensaje = "Categoría actualizada correctamente";
        } else {
            $mensaje = "Error al actualizar";
        }
    } else {
        $mensaje = "Complete todos los campos";
    }
}

$sql = "SELECT * FROM categoria";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$categorias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Categoría</title>
</head>
<body>

<h2>Actualizar Categoría</h2>

<?php if ($mensaje != "") echo "<p>$mensaje</p>"; ?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Descripción</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($categorias as $c): ?>
    <tr>
        <form method="POST">
            <td>
                <?= $c["id_categoria"] ?>
                <input type="hidden" name="id_categoria" value="<?= $c["id_categoria"] ?>">
            </td>
            <td>
                <input type="text" name="descripcion" value="<?= $c["descripcion"] ?>">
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