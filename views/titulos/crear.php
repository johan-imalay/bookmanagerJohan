<?php
$basePath = "../../";
    include '../../includes/header.php';
    include '../../config/database.php';
    include '../../models/Titulo.php';
    
    $pdoConexion = new database();
    $db = $pdoConexion->getConexion();

    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();
    
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $tituloModel->create($_POST);

    header("Location: index.php");
    exit;
}
?>

<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">            

        <h2 class="mb-4">Crear Título</h2>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">ID Título</label>
                <input type="text" name="id_titulo" class="form-control" maxlength="6" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" maxlength="60" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo</label>
                <input type="text" name="tipo" class="form-control" maxlength="15" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Editorial</label>
                <select name="id_pub" class="form-select" required>
                    <option value=""> Seleccione una editorial </option>

                    <?php foreach($publicadores as $pub): ?>

                        <option value="<?= $pub['id_pub']; ?>">
                            <?= $pub['nombre_pub']; ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" name="precio" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Avance</label>
                <input type="number" step="0.01" name="avance" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Total Ventas</label>
                <input type="number" name="total_ventas" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Notas</label>
                <textarea name="notas" class="form-control" maxlength="255" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha Publicación</label>
                <input type="datetime-local" name="fecha_pub" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contrato</label>
                <select name="contrato" class="form-select" required>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>

            <a href="index.php" class="btn btn-secondary">Volver</a>
        </form>
       </div>
      </div>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>