<!DOCTYPE html>
<html>
<head>
    <title>Registrar Visita</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="form-container">
    <h2>Registrar Visita</h2>

    <form action="store.php" method="POST">

        <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>

        <input type="text" name="visitado" class="form-control" placeholder="Persona visitada" required>

        <input type="date" name="fecha" class="form-control" required>

        <input type="time" name="entrada" class="form-control" required>

        <button type="submit" class="btn">Guardar</button>

    </form>

    <a href="index.php" class="back-btn">← Volver</a>
</div>

</body>
</html>