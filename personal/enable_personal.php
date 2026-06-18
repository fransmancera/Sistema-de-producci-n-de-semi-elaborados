<?php

session_start();

include("../includes/page_validation.php");
include("../includes/personal_page_header.php");

//Obtención de los datos del personal para habilitarlo
if (isset($_GET['dni_user'])) {
    $dni_user = $_GET['dni_user'];
    $sp_enable_user_personal = mysqli_query($connection, "CALL sp_enable_user_personal('$dni_user')");
    if (!$sp_enable_user_personal) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡El personal se ha habilitado con éxito!");
        window.location="personal.php";
    </script>
    '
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
        <a class="navbar-brand">Habilitar personal</a>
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
                $sp_bring_personal_table_to_enable = mysqli_query($connection, "CALL sp_bring_personal_table_to_enable()");
                while($row = mysqli_fetch_array($sp_bring_personal_table_to_enable)) { ?>
                    <tr>
                        <td><?php echo $row['nombre_completo_personal'] ?></td>
                        <td><?php echo $row['dni_user'] ?></td>
                        <td>
                            <a href="./enable_personal.php?dni_user=<?php echo $row['dni_user']?>" class="btn btn-danger" name="enable_personal">Habilitar</a>
                        </td>
                    </tr> 
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>