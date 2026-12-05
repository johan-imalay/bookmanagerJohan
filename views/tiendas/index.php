<!--Index Tiendas-->
<?php
    $basePath = "../../";
    include '../../includes/header.php';
    include '../../config/database.php';
    include '../../models/Tienda.php';
    
    $pdoConexion = new database();
    $db = $pdoConexion->getConexion();

    $tiendaModel = new Tienda($db);

    $tiendas = $tiendaModel->getAll();
?>
<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">
                <h2>Listado con tabla Tiendas</h2>

                <table class="table table-striped"> 
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre de tienda</th>
                            <th>Dirección</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>País</th>
                            <th>Codigo Postal</th>
                            <th>Terminos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($tiendas as $tienda): ?>
                        <tr>
                            <td><?= $tienda['id_tienda'] ?></td>
                            <td><?= $tienda['nombre_tienda'] ?></td>
                            <td><?= $tienda['direcc_tienda'] ?></td>
                            <td><?= $tienda['ciudad'] ?></td>
                            <td><?= $tienda['estado'] ?></td>
                            <td><?= $tienda['pais'] ?></td>
                            <td><?= $tienda['cod_postal'] ?></td>
                            <td><?= $tienda['terminos'] ?></td>
                            <td>
                                <form action="editar.php" method="POST">
                                    <input type="hidden" name="id_tienda" value="<?= $tienda['id_tienda']; ?>">
                                    <a href="editar.php?id=<?= $tienda['id_tienda']; ?>" class="btn btn-warning">Editar</a>
                                    
                                </form>
                            </td>
                            <td>
                                <form action="eliminar.php" method="POST">
                                    <input type="hidden" name="id_tienda" value="<?= $tienda['id_tienda']; ?>">
                                    <button type="submit"onclick="return confirm('¿Desea eliminar esta tienda?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="lead mb-5">
                    Puedes agregar una nueva tienda pulsando el boton.
                </p>
                <a class="btn btn-dark btn-xl" href="crear.php">Crear</a>                
            </div>
        </div>
    </div>
</section>               
<?php include '../../includes/footer.php'; ?>