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
        <a href="admin_roles.php" class="navbar-brand">Editor de roles de usuarios</a>
        </div>
    </div>
</nav>

<div class="container p-4">

    <div class="row">
        
        <div class="col-md-4">
            
            <div class="card card-body">
                <form action="php/admin/save_task_admin_roles.php" method="POST">
                    <div class="form-group">
                        <!-- Autofocus is a characteristic that makes our input obtain a pointer that blinks -->
                        <input type="text" name="dni_user" class="form-control mb-2" placeholder="DNI del usuario" maxlength="30" autofocus>
                    </div>
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <label class="input-group-text" for="inputGroupSelect01">ROL</label>
                            <select name="role_user" class="form-select">
                            <option hidden selected value="empty_option">Seleccione un rol</option>
                                <option value="Admin">Admin</option>
                                <option value="Data Entry">Data Entry</option>
                                <option value="Operario">Operario</option>
                            </select>
                        </div>
                        <!-- <input type="text" name="role_user" class="form-control mb-2" placeholder="Rol del usuario" maxlength="30" autofocus> -->
                        <!-- A textarea is basically a text box or an input but larger -->
                        <!-- <textarea name="description" rows="2" id="" class="form-control mb-2" placeholder="Peso por unidad" pattern="[0-9]+"></textarea> -->
                    </div>
                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-success " name="save_task" value="Guardar">
                    </div>
                </form>
            </div>

        </div>

        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre del usuario</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "CALL sp_show_table_users();";
                    while(mysqli_next_result($connection)){;}
                    $result_tasks = mysqli_query($connection, $query);
                    while($row = mysqli_fetch_array($result_tasks)) { ?>
                        <tr>
                            <td><?php echo $row['dni_user'] ?></td>
                            <td><?php echo $row['full_name_user'] ?></td>
                            <td><?php echo $row['role_user'] ?></td>
                            <td>

                                <!-- Borrar echos? -->
                                <a href="./php/admin/edit_task_admin_roles.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-primary">Editar</a>

                                <a href="./php/admin/delete_task_admin_roles.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-danger">Borrar</a>
                            </td>
                        </tr> 
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>
</body>