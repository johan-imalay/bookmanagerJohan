<!--Crear Tiendas-->
<?php
$basePath = "../../";
include '../../includes/header.php';
include '../../config/database.php';
include '../../models/Tienda.php';

$pdoConexion = new database();
$db = $pdoConexion->getConexion();

$tiendaModel = new Tienda($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $tiendaModel->create($_POST);

    header("Location: index.php");
    exit;
}
?>

<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">
                
            <h2>Crear Tienda</h2>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">ID:</label>
                    <input type="text" name="id_tienda" class="form-control" maxlength="4" required>
                </div>
    
                <div class="mb-3">
                    <label class="form-label">Nombre:</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required>
                </div>
    
                <div class="mb-3">
                    <label class="form-label">Dirección:</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required>
                </div>
    
                <div class="mb-3">
                    <label>Ciudad:</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15" required>
                </div>

                <div class="mb-3">
                    <label>Estado:</label>
                    <input type="text" name="estado" class="form-control" maxlength="2" required>
                </div>

                <div class="mb-3">
                    <label>País:</label>
                    <input type="text" name="pais" class="form-control" maxlength="3" required>
                </div>

                <div class="mb-3">
                    <label>Código Postal:</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5" required>
                </div>

                <div class="mb-3">
                    <label>Términos:</label>
                    <input type="text" name="terminos" class="form-control" maxlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>

                <a href="index.php" class="btn btn-secondary">Volver</a>

            </form>
            </div>
        </div>
    </div>
</section>               
<?php include '../../includes/footer.php'; ?>

