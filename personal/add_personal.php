<?php

session_start();

include("../includes/page_validation.php");
include("../includes/personal_page_header.php");

//Obtención de los datos del usuario que se quiere habilitar para el personal
if (isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];
    $sp_obtain_user_personal = mysqli_query($connection, "CALL sp_obtain_user_personal('$id_user')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_obtain_user_personal) == 1) {
        $row = mysqli_fetch_array($sp_obtain_user_personal);
        $dni_user = $row['dni_user'];
        $full_name_user = $row['full_name_user'];
        echo $dni_user." ".$full_name_user;
    }

    //Ejecución del procedure para habilitar un usuario a personal
    $sp_add_new_personal = mysqli_query($connection,"CALL sp_add_new_personal('$dni_user', '$full_name_user')");
    while(mysqli_next_result($connection)){;}

    //Verificación de la ejecución del procedure para añadir productos
    if(!$sp_add_new_personal){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡El personal ha sido habilitado exitosamente!");
             window.location="./personal.php";
        </script>'
    ;
}
?>

<!-- NAV -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="./personal.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Añadir nuevo personal</a>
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
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sp_bring_personal_unabled = mysqli_query($connection, "CALL sp_bring_personal_unabled()");
                while($row = mysqli_fetch_array($sp_bring_personal_unabled)) { ?>
                <tr>
                    <td><?php echo $row['dni_user'] ?></td>
                    <td><?php echo $row['full_name_user'] ?></td>
                    <td>
                        <a href="./add_personal.php?id_user=<?php echo $row['id_user']?>" class="btn btn-primary" name="enable_personal">Habilitar</a>
                    </td>
                </tr> 
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>