<?php

session_start();

include("../includes/page_validation.php");
include("../includes/product_page_header.php");

?>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../welcome.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Productos</a>
        </div>
    </div>
</nav>

<div class="container p-4">
    <div class="col-md-8">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre del Producto</th>
                    <th>Peso por unidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sp_bring_products_table = mysqli_query($connection, "CALL sp_bring_products_table()");
                while($row = mysqli_fetch_array($sp_bring_products_table)) { ?>
                    <tr>
                        <td><?php echo $row['nombre_producto'] ?></td>
                        <td><?php echo $row['peso_unidad_producto'] ?></td>
                        <td>
                            <a href="edit_product.php?id_producto=<?php echo $row['id_producto']?>" class="btn btn-primary">Editar</a>
                            <a href="delete_product.php?id_producto=<?php echo $row['id_producto']?>" class="btn btn-danger">Borrar</a>
                        </td>
                    </tr> 
                <?php } ?>
            </tbody>
        </table>
        <div class="col-md-4">
            <a href="add_product.php" class="btn btn-success mx-2">Añadir un nuevo producto</a>
        </div>
    </div>
</div>

</body>
</html>                    