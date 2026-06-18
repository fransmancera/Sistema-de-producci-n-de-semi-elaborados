<?php

session_start();

include("../includes/page_validation.php");
include("../includes/machine_page_header.php");

if(isset($_POST['add_maquina'])) {
    $nombre_maquina = $_POST['nombre_maquina'];

    //Validación 1: Comprobar si el nombre de la máquina es NULL
    if(empty($nombre_maquina)) {
        echo '
            <script>
                alert("Debes introducir el nombre de la máquina.");
                window.location="add_maquina.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 2: Comprobar si el nombre de la máquina ya existe
    $sp_add_maquina_validation_1 = mysqli_query($connection,"CALL sp_add_maquina_validation_1('$nombre_maquina')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_add_maquina_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre de la máquina ya existe.");
                window.location="add_maquina.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para añadir máquinas
    $sp_add_new_maquina = mysqli_query($connection,"CALL sp_add_new_maquina('$nombre_maquina')");

    //Verificación de la ejecución del procedure para añadir máquinas
    if(!$sp_add_new_maquina){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La máquina ha sido añadida exitosamente!");
             window.location="machine.php";
        </script>'
    ;
}

?>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="machine.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Añandir máquina</a>
        </div>
    </div>
</nav>

<!-- Form -->
<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form action="#" method="POST">
                    <div class="form-group">
                        <input type="text" name="nombre_maquina" class="form-control mb-2" placeholder="Nombre de la máquina" maxlength="30" autofocus>
                    </div>
                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-success " name="add_maquina" value="Guardar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
