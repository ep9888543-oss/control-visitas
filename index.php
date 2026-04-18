<?php
require 'config/Database.php';
require 'models/Visita.php';

date_default_timezone_set('America/Mexico_City');

$db = (new Database())->connect();
$visita = new Visita($db);
$datos = $visita->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Visitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Control de Visitas</h2>

<a href="create.php" class="btn btn-success mb-3">Nueva Visita</a>

<table class="table table-striped">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Visitado</th>
<th>Fecha</th>
<th>Entrada</th>
<th>Salida</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php foreach($datos as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nombre_completo'] ?></td>
<td><?= $row['persona_visitada'] ?></td>
<td><?= $row['fecha'] ?></td>
<td><?= $row['hora_entrada'] ?></td>
<td><?= $row['hora_salida'] ?></td>
<td><?= $row['hora_salida'] ? " Fuera :(" : " Dentro :)" ?></td>

<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
<a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('¿Eliminar registro?')" 
class="btn btn-danger btn-sm">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>