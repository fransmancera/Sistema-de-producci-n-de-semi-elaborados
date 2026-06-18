<?php

session_start();

include("../includes/page_validation.php");
include("../includes/machine_page_header.php");

//Obtención de los datos de la máquina envíados a través del método GET
if (isset($_GET['id_maquina'])) {
    $id_maquina = $_GET['id_maquina'];
    $sp_obtain_maquina = mysqli_query($connection, "CALL sp_obtain_maquina('$id_maquina')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_obtain_maquina) == 1) {
        $row = mysqli_fetch_array($sp_obtain_maquina);
        $nombre_maquina = $row['id_maquina'];
    }
}

//Obtención de los nuevos datos del producto a través del método POST
if(isset($_POST['update_machine'])) {
    $id_maquina = $_GET['id_maquina'];
    $nombre_maquina_new = $_POST['nombre_maquina_new'];

    //Validación 1: Comprobar si el nombre de la máquina es NULL
    if(empty($nombre_maquina_new)) {
        echo '
            <script>
                alert("Debes introducir el nombre de la máquina");
                window.location="machine.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 2: Comprobar si el nombre de la máquina ya existe
    $sp_add_maquina_validation_1 = mysqli_query($connection,"CALL sp_add_maquina_validation_1('$nombre_maquina_new')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_add_maquina_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre de la máquina ya existe.");
                window.location="machine.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para editar máquinas
    $sp_update_maquina = mysqli_query($connection,"CALL sp_update_maquina('$id_maquina', '$nombre_maquina_new')");

    //Verificación de la ejecución del procedure para añadir máquinas
    if(!$sp_update_maquina){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La máquina ha sido editada exitosamente!");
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
        <a class="navbar-brand">Editar máquina</a>
        </div>
    </div>
</nav>

<!-- Form -->
<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form>
                    <div class="form-group">
                        <tr>
                            <div class="form-group p-2"><p>Nombre de la máquina: <b><?php echo $row['nombre_maquina'] ?></b></p></div>
                        </tr>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form action="edit_maquina.php?id_maquina=<?php echo $_GET['id_maquina']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <div class="form-group px-2 pt-3 pb-2 "><input value="<?php echo $row['nombre_maquina'] ?>" type="text" name="nombre_maquina_new" placeholder="Nombre de la máquina" maxlength="30" size="60"></div>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2 mx-2" name="update_machine"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>