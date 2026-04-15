<?php
require_once "conexion.php";

$sql = "SELECT * FROM clientes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Clientes - Todas las columnas</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f4f4;
      padding: 20px;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
      white-space: nowrap;
    }

    th {
      background: #007bff;
      color: white;
    }

    h2 {
      text-align: center;
    }
  </style>
</head>

<body>

<div class="container">
  <h2>Clientes - Todas las columnas</h2>

  <table>
    <thead>
      <tr>
        <th>ID Cliente</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Dirección</th>
        <th>Teléfono</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= $c["id_cliente"] ?></td>
          <td><?= $c["nombres"] ?></td>
          <td><?= $c["apellidos"] ?></td>
          <td><?= $c["direccion"] ?></td>
          <td><?= $c["telefono"] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>

</body>
</html>