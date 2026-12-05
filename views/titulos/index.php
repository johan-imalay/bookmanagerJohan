<!--Index Titulo-->
<?php
    $basePath = "../../";
    include '../../includes/header.php';
    include '../../config/database.php';
    include '../../models/Titulo.php';
    
    $pdoConexion = new database();
    $db = $pdoConexion->getConexion();

    $tituloModel = new Titulo($db);

    $titulos = $tituloModel->getAll();
?>

<section class="content-section bg-light" id="about">
    <div class="container px-4 px-lg-5 text-center">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10">
                <h2>Libros</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>titulo</th>
                            <th>tipo</th>
                            <th>id_pub</th>
                            <th>Editorial</th>
                            <th>precio</th>
                            <th>avance</th>
                            <th>total_ventas</th>
                            <th>notas</th>
                            <th>fecha_pub</th>
                            <th>contrato</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($titulos as $titulo): ?>
                        <tr>
                            <td><?= $titulo['id_titulo'] ?></td>
                            <td><?= $titulo['titulo'] ?></td>
                            <td><?= $titulo['tipo'] ?></td>
                            <td><?= $titulo['id_pub'] ?></td>
                            <td><?= $titulo['nombre_pub'] ?></td>
                            <td><?= $titulo['precio'] ?></td>
                            <td><?= $titulo['avance'] ?></td>
                            <td><?= $titulo['total_ventas'] ?></td>
                            <td><?= $titulo['notas'] ?></td>
                            <td><?= $titulo['fecha_pub'] ?></td>
                            <td><?= $titulo['contrato'] ?></td>
                            <td>
                                <form action="editar.php" method="POST">
                                    <input type="hidden" name="id_titulo" value="<?= $titulo['id_titulo']; ?>">
                                    <a href="editar.php?id=<?= $titulo['id_titulo']; ?>" class="btn btn-warning">Editar</a>
                                    
                                </form>
                            </td>
                            <td>
                                <form action="eliminar.php" method="POST">
                                    <input type="hidden" name="id_titulo" value="<?= $titulo['id_titulo']; ?>">
                                    <button type="submit" onclick="return confirm('¿Desea eliminar esta titulo?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="lead mb-5">
                    Puedes agregar un nuevo titulo pulsando el boton.
                </p>
                <a class="btn btn-dark btn-xl" href="crear.php">Crear</a>                
            </div>
        </div>
    </div>
</section>
           
<?php include '../../includes/footer.php'; ?>
