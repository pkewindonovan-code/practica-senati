<?php
require_once "conexion.php";

$sql = "SELECT id_cliente, nombres FROM clientes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado Clientes</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f4f4;
      padding: 20px;
    }

    .container {
      background: white;
      padding: 20px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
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
      background: #007bff;
      color: white;
    }
  </style>
</head>

<body>

<div class="container">
  <h2>Listado de Clientes</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombres</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= $c["id_cliente"] ?></td>
          <td><?= $c["nombres"] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>