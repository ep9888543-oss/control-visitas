<?php
require 'config/Database.php';
require 'models/Visita.php';

$db = (new Database())->connect();
$visita = new Visita($db);

$data = [
    ':nombre' => $_POST['nombre'],
    ':visitado' => $_POST['visitado'],
    ':fecha' => $_POST['fecha'],
    ':entrada' => date('H:i:s')
];

$visita->create($data);

header("Location: index.php");