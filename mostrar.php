<?php
require_once "conexion.php";

$sql = "SELECT id_cliente, nombres, apellidos, direccion, telefono FROM clientes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Clientes</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f4f4;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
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
    }

    th {
      background: #28a745;
      color: white;
    }

    h2 {
      text-align: center;
    }
  </style>
</head>

<body>

<div class="container">
  <h2>Listado Completo de Clientes</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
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