<?php
require 'config/Database.php';
require 'models/Visita.php';

$db = (new Database())->connect();
$visita = new Visita($db);

$visita->delete($_GET['id']);

header("Location: index.php");