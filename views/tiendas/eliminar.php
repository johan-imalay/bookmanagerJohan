<?php
include '../../config/database.php';
include '../../models/Tienda.php';

$pdoConexion = new database();
$db = $pdoConexion->getConexion();

$tiendaModel = new Tienda($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = $_POST['id_tienda'];

    $tiendaModel->delete($id);

    header("Location: index.php");
    exit;
}
?>