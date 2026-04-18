<?php
require 'config/Database.php';
require 'models/Visita.php';

$db = (new Database())->connect();
$visita = new Visita($db);

$data = $visita->getById($_GET['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Visita</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="form-container">
    <h2>Editar Visita</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label>Nombre completo</label>
        <input type="text" name="nombre" class="form-control"
        value="<?= $data['nombre_completo'] ?>" required>

        <label>Persona visitada</label>
        <input type="text" name="visitado" class="form-control"
        value="<?= $data['persona_visitada'] ?>" required>

        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control"
        value="<?= $data['fecha'] ?>" required>

        <label>Hora de entrada</label>
        <input type="time" name="entrada" class="form-control"
        value="<?= $data['hora_entrada'] ?>" required>

        <label>Hora de salida</label>

        <?php if(!$data['hora_salida']): ?>
            <input type="time" name="salida" class="form-control">
            <div class="info-text">Registrar salida del visitante</div>
        <?php else: ?>
            <input type="time" class="form-control"
            value="<?= $data['hora_salida'] ?>" disabled>
            <div class="info-text">La salida ya fue registrada</div>
        <?php endif; ?>

        <button type="submit" class="btn btn-warning">Actualizar</button>

    </form>

    <a href="index.php" class="back-btn">← Volver</a>
</div>

</body>
</html>