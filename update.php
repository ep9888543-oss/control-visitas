<?php
require 'config/Database.php';
require 'models/Visita.php';

$db = (new Database())->connect();
$visita = new Visita($db);

$data = [
    ':nombre' => $_POST['nombre'],
    ':visitado' => $_POST['visitado'],
    ':fecha' => $_POST['fecha'],
    ':entrada' => $_POST['entrada'],
    ':salida' => $_POST['salida'] ?? null,
    ':id' => $_POST['id']
];

$visita->update($_POST['id'], $data);

header("Location: index.php");