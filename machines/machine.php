<?php

session_start();

include("../includes/page_validation.php");
include("../includes/machine_page_header.php");

?>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../welcome.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Máquinas</a>
        </div>
    </div>
</nav>

<div class="container p-4">
    <div class="col-md-8">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre de la máquina</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sp_bring_maquina_table = mysqli_query($connection, "CALL sp_bring_maquina_table()");
                while($row = mysqli_fetch_array($sp_bring_maquina_table)) { ?>
                    <tr>
                        <td><?php echo $row['nombre_maquina'] ?></td>
                        <td>
                            <a href="edit_maquina.php?id_maquina=<?php echo $row['id_maquina']?>" class="btn btn-primary">Editar</a>
                            <a href="edit_maquina.php?id_maquina=<?php echo $row['id_maquina']?>" class="btn btn-danger">Borrar</a>
                        </td>
                    </tr> 
                <?php } ?>
            </tbody>
        </table>
        <div class="col-md-4">
            <a href="add_maquina.php" class="btn btn-success mx-2">Añadir una nueva máquina</a>
        </div>
    </div>
</div>

</body>
</html>  