<?php
include '../../config/database.php';
include '../../models/Titulo.php';

$pdoConexion = new database();
$db = $pdoConexion->getConexion();

$tituloModel = new Titulo($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = $_POST['id_titulo'];

    $tituloModel->delete($id);

    header("Location: index.php");
    exit;
}
else
{
    header("Location: index.php");
    exit;
}
?>