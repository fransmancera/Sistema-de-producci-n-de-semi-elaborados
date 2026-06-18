<?php

session_start();

include("../includes/page_validation.php");
include("../includes/matriz_page_header.php");

?>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../welcome.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Matrices</a>
        </div>
    </div>
</nav>

<div class="container p-4">
    <div class="col-md-12">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre de la matriz</th>
                    <th>Número de piezas</th>
                    <th>Porcentaje no productivo</th>
                    <th>Produce</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sp_bring_matriz_table = mysqli_query($connection, "CALL sp_bring_matriz_table()");
                while($row = mysqli_fetch_array($sp_bring_matriz_table)) { ?>
                    <tr>
                        <td><?php echo $row['nombre_matriz'] ?></td>
                        <td><?php echo $row['n_piezas_matriz'] ?></td>
                        <td><?php echo $row['porcentaje_no_productivo_matriz'] ?></td>
                        <td><?php echo $row['nombre_producto'] ?></td>
                        <td>
                            <a href="edit_matriz.php?id_matriz=<?php echo $row['id_matriz']?>" class="btn btn-primary">Editar</a>
                            <a href="delete_matriz.php?id_matriz=<?php echo $row['id_matriz']?>" class="btn btn-danger">Borrar</a>
                        </td>
                    </tr> 
                <?php } ?>
            </tbody>
        </table>
        <div class="col-md-4">
            <a href="add_matriz.php" class="btn btn-success mx-2">Añadir una nueva matriz</a>
        </div>
    </div>
</div>

</body>
</html>                    