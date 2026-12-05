<?php
$basePath = "../../";
include '../../includes/header.php';
include '../../config/database.php';
include '../../models/Tienda.php';

$pdoConexion = new database();
$db = $pdoConexion->getConexion();

$tiendaModel = new Tienda($db);

//Obtener el registro
if (isset($_GET['id']))
{
    $id = $_GET['id'];

    $tienda = $tiendaModel->getById($id);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = $_POST['id_tienda'];

    $tiendaModel->update($id, $_POST);

    header("Location: index.php");
    exit;
}
?>

<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">
            
            <h2 class="mb-4">Editar Tienda</h2>        
            <form method="POST">
                <input type="hidden" name="id_tienda" value="<?= $tienda['id_tienda']; ?>">

                <div class="mb-3">
                    <label class="form-label">ID Título</label>
                    <input type="text" class="form-control" value="<?= $tienda['id_tienda']; ?>" disabled>
                </div>
                <div class="mb-3">            
                    <label class="form-label">Nombre:</label>
                    <input type="text" name="nombre_tienda" class="form-control" value="<?= $tienda['nombre_tienda']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Dirección:</label>
                    <input type="text" name="direcc_tienda" class="form-control" value="<?= $tienda['direcc_tienda']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ciudad:</label>
                    <input type="text" name="ciudad" class="form-control" value="<?= $tienda['ciudad']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Estado:</label>
                    <input type="text" name="estado" class="form-control" value="<?= $tienda['estado']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">País:</label>
                    <input type="text" name="pais" class="form-control" value="<?= $tienda['pais']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Código Postal:</label>
                    <input type="text" name="cod_postal" class="form-control" value="<?= $tienda['cod_postal']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Términos:</label>
                    <input type="text" name="terminos" class="form-control" value="<?= $tienda['terminos']; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar</button>
                
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
            </div>
        </div>
    </div>
</section>               
<?php include '../../includes/footer.php'; ?>