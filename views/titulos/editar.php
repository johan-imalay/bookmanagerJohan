<?php
    $basePath = "../../";
    include '../../includes/header.php';
    include '../../config/database.php';
    include '../../models/Titulo.php';
    
    $pdoConexion = new database();
    $db = $pdoConexion->getConexion();

    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();

if (isset($_GET['id']))
{
    $id = $_GET['id'];

    $titulo = $tituloModel->getById($id);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = $_POST['id_titulo'];

    $tituloModel->update($id, $_POST);

    header("Location: index.php");
    exit;
}
?>

<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">

            <h2 class="mb-4">Editar Título</h2>
            <form method="POST">

                <input type="hidden" name="id_titulo" value="<?= $titulo['id_titulo']; ?>">

                <div class="mb-3">
                    <label class="form-label">ID Título</label>
                    <input type="text" class="form-control" value="<?= $titulo['id_titulo']; ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" value="<?= $titulo['titulo']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control" value="<?= $titulo['tipo']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Editorial</label>
                    <select name="id_pub" class="form-select" required>

                        <?php foreach($publicadores as $pub): ?>
                        
                            <option value="<?= $pub['id_pub']; ?>" <?= ($pub['id_pub'] == $titulo['id_pub']) ? 'selected' : ''; ?>>
                                <?= $pub['nombre_pub']; ?>
                            </option>

                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" value="<?= $titulo['precio']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" step="0.01" name="avance" class="form-control" value="<?= $titulo['avance']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Ventas</label>
                    <input type="number" name="total_ventas" class="form-control" value="<?= $titulo['total_ventas']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"><?= $titulo['notas']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha Publicación</label>
                    <input type="datetime-local" name="fecha_pub" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($titulo['fecha_pub'])); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1" <?= ($titulo['contrato'] == '1') ? 'selected' : ''; ?>>Sí</option>
                        <option value="0" <?= ($titulo['contrato'] == '0') ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
                
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
            </div>
        </div>
    </div>
</section>
<?php include '../../includes/footer.php'; ?>