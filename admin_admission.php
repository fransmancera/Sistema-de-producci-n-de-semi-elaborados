<?php

    session_start();

    include("includes/header.php");

    include("./php/connection_be.php");

    include("./includes/session_validation_admin.php");


?>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="admin.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a href="admin_admition.php" class="navbar-brand">Admisión de usuarios</a>
        </div>
    </div>
</nav>

<div class="container p-4">

        <div class="col-md-10">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre del usuario</th>
                        <th>Email</th>
                        <th>Cuenta</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sp_bring_users_admin_admission_query = "CALL sp_bring_users_admin_admission_query()";
                    while(mysqli_next_result($connection)){;}
                    $result_tasks = mysqli_query($connection, $sp_bring_users_admin_admission_query);
                    while($row = mysqli_fetch_array($result_tasks)) { ?>
                        <tr>
                            <td><?php echo $row['dni_user'] ?></td>
                            <td><?php echo $row['full_name_user'] ?></td>
                            <td><?php echo $row['adress_user'] ?></td>
                            <td><?php echo $row['account_name_user'] ?></td>
                            <td><?php echo $row['role_user'] ?></td>
                            <td><?php echo $row['state_users'] ?></td>
                            <td>
                                <!-- Borrar echos? -->
                                <a href="./php/admin/admin_enable.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-primary">Habilitar</a>

                                <a href="./php/admin/admin_disable.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-danger">Deshabilitar</a>
                            </td>
                        </tr> 
                    <?php } ?>
                </tbody>
            </table>
        </div>

</div>
</body>