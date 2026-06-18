<?php

session_start();

include("../includes/page_validation.php");
include("../includes/personal_page_header.php");

?>

<!-- NAV -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../welcome.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Personal</a>
        </div>
    </div>
</nav>

<!-- Table -->
<div class="container p-4">
    <div class="col-md-8">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre del personal</th>
                    <th>DNI</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sp_bring_personal_table = mysqli_query($connection, "CALL sp_bring_personal_table()");
                while($row = mysqli_fetch_array($sp_bring_personal_table)) { ?>
                    <tr>
                        <td><?php echo $row['nombre_completo_personal'] ?></td>
                        <td><?php echo $row['dni_user'] ?></td>
                        <td>
                            <a href="./delete_personal.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-danger">Deshabilitar</a>
                        </td>
                    </tr> 
                <?php } ?>
            </tbody>
        </table>
        <div class="d-grid gap-2 d-md-block">
            <a href="./add_personal.php" class="btn btn-success mx-2">Añadir una nuevo personal</a>
            <a href="./enable_personal.php" class="btn btn-primary mx-2">Habilitar personal</a>
        </div>
    </div>
</div>

</body>
</html>  