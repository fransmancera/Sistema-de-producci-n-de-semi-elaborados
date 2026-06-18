<?php

session_start();

include("../includes/page_validation.php");
include("../includes/matriz_page_header.php");

//Obtención de los datos del producto envíados a través del método GET
if (isset($_GET['id_matriz'])) {
    $id_matriz = $_GET['id_matriz'];
    $sp_obtain_matriz = mysqli_query($connection, "CALL sp_obtain_matriz('$id_matriz')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_obtain_matriz) == 1) {
        $row = mysqli_fetch_array($sp_obtain_matriz);
        $id_matriz = $row['id_matriz'];
        $nombre_matriz = $row['nombre_matriz'];
        $n_piezas_matriz = $row['n_piezas_matriz'];
        $porcentaje_no_productivo_matriz = $row['porcentaje_no_productivo_matriz'];
        $id_producto = $row['id_producto'];
        $state_matriz = $row['state_matriz'];
    }
}

//Obtención de los nuevos datos del producto a través del método POST
if(isset($_POST['update_matriz'])) {
    $id_matriz = $_GET['id_matriz'];
    $nombre_matriz_new = $_POST['nombre_matriz_new'];
    $n_piezas_matriz_new = $_POST['n_piezas_matriz_new'];
    $porcentaje_no_productivo_matriz_new = $_POST['porcentaje_no_productivo_matriz_new'];
    $id_producto_new = $_POST['id_producto_new'];

    //Validación 1: Comprobar si el nombre de la matriz es NULL
    if(empty($nombre_matriz_new)) {
        echo '
            <script>
                alert("Debes introducir el nombre de la matriz.");
                window.location="matriz.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 2: Comprobar si el porcentaje no productivo es NULL
    if(empty($porcentaje_no_productivo_matriz_new)) {
        echo '
            <script>
                alert("Debes introducir el porcentaje no productivo de la matriz.");
                window.location="matriz.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 3: Comprobar si el producto de la matriz es NULL
    if(empty($id_producto_new) || $id_producto_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el producto que produce la matriz.");
                window.location="matriz.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 4: Comprobar si el número de piezas de la matriz es NULL
    if(empty($n_piezas_matriz_new)) {
        echo '
            <script>
                alert("Debes introducir el número de piezas de la matriz.");
                window.location="matriz.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 5: Comprobar si el nombre del producto ya existe
    $sp_add_matriz_validation_1 = mysqli_query($connection,"CALL sp_add_matriz_validation_1('$nombre_matriz_new')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_add_matriz_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre de la matriz ya existe.");
                window.location="matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para actualizar matrices
    $sp_upgrade_matriz = mysqli_query($connection,"CALL sp_upgrade_matriz('$id_matriz', '$nombre_matriz_new', '$n_piezas_matriz_new', '$porcentaje_no_productivo_matriz_new', '$id_producto_new')");

    //Verificación de la ejecución del procedure para añadir productos
    if(!$sp_upgrade_matriz){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La matriz ha sido editada exitosamente!");
             window.location="matriz.php";
        </script>'
    ;
}

?>

<!-- NAV -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="matriz.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Editar matrices</a>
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
                            <div class="form-group p-2"><p>Nombre de la matriz: <b><?php echo $row['nombre_matriz'] ?></b></p></div>
                            <div class="form-group p-2"><p>Número de piezas de la matriz: <b><?php echo $row['n_piezas_matriz'] ?></b></p></div>
                            <div class="form-group p-2"><p>Porcentaje no productivo de la matriz: <b><?php echo $row['porcentaje_no_productivo_matriz'] ?></b></p></div>
                            <div class="form-group p-2"><p>Nombre del producto: <b><?php
                            include("../php/connection_be.php");
                            $sp_bring_product = mysqli_query($connection,"CALL sp_bring_product('$id_producto')");
                            while($row = mysqli_fetch_array($sp_bring_product)) {
                                $nombre_producto_used = $row['nombre_producto'];
                            ?>
                            <?php echo $nombre_producto_used ?>
                            <?php
                            }
                            ?>
                            </b></p></div>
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
                <form action="edit_matriz.php?id_matriz=<?php echo $_GET['id_matriz']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <div class="form-group px-2 pt-3 pb-2 "><input value="<?php echo $nombre_matriz ?>" type="text" name="nombre_matriz_new" placeholder="Nombre de la matriz" maxlength="30" size="60"></div>                            
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $n_piezas_matriz ?>"type="text" name="n_piezas_matriz_new" placeholder="Número de piezas" maxlength="30" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $porcentaje_no_productivo_matriz ?>"type="text" name="porcentaje_no_productivo_matriz_new" placeholder="Número de piezas" maxlength="30" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="id_producto_new" class="form-control mb-2">
                                <?php
                                include("../php/connection_be.php");
                                $sp_bring_products = mysqli_query($connection,"CALL sp_bring_products()");
                                while($row = mysqli_fetch_array($sp_bring_products)) {
                                    $id_producto = $row['id_producto'];
                                    $nombre_producto = $row['nombre_producto'];
                                ?>
                                <option hidden selected value="empty_option">Selecciona una opción</option>
                                <option value="<?php echo $id_producto; ?>"><?php echo $nombre_producto ?></option>
                                <?php
                                }
                                ?>
                                </select>
                            </div>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2 mx-2" name="update_matriz"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>
