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
        <a href="admin_edit.php" class="navbar-brand">Editor usuarios</a>
        </div>
    </div>
</nav>

<div class="container p-4">

        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre del usuario</th>
                        <th>Email</th>
                        <th>Cuenta</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while(mysqli_next_result($connection)){;}
                    $sp_bring_users_query = mysqli_query($connection, "CALL sp_bring_users_query()");
                    while($row = mysqli_fetch_array($sp_bring_users_query)) { ?>
                        <tr>
                            <td><?php echo $row['dni_user'] ?></td>
                            <td><?php echo $row['full_name_user'] ?></td>
                            <td><?php echo $row['adress_user'] ?></td>
                            <td><?php echo $row['account_name_user'] ?></td>
                            <td>
                                <!-- Borrar echos? -->
                                <a href="./php/admin/edit_users.php?id_user=<?php echo $row['id_user']?>" class="btn btn-primary">Editar</a>
                            </td>
                        </tr> 
                    <?php } ?>
                </tbody>
            </table>
        </div>
</div>
</body>