<?php

session_start();

include("../includes/page_validation.php");
include("../includes/matriz_page_header.php");

if(isset($_POST['add_matriz'])) {
    $nombre_matriz = $_POST['nombre_matriz'];
    $n_piezas_matriz = $_POST['n_piezas_matriz'];
    $porcentaje_no_productivo_matriz = $_POST['porcentaje_no_productivo_matriz'];
    $id_producto = $_POST['id_producto'];

    //Validación 1: Comprobar si el nombre de la matriz es NULL
    if(empty($nombre_matriz)) {
        echo '
            <script>
                alert("Debes introducir el nombre de la matriz.");
                window.location="add_matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 2: Comprobar si el número de piezas de la matriz es NULL
    if(empty($n_piezas_matriz)) {
        echo '
            <script>
                alert("Debes introducir el número de piezas de la matriz.");
                window.location="add_matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 3: Comprobar si el porcentaje no productivo de la matriz es NULL
    if(empty($porcentaje_no_productivo_matriz)) {
        echo '
            <script>
                alert("Debes introducir el porcentaje no productivo de la matriz.");
                window.location="add_matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 4: Comprobar si el id del producto es NULL
    if(empty($id_producto) || $id_producto == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre del producto.");
                window.location="add_matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 4: Comprobar si el nombre del producto ya existe
    $sp_add_matriz_validation_1 = mysqli_query($connection,"CALL sp_add_matriz_validation_1('$nombre_matriz')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_add_matriz_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre de la matriz ya existe.");
                window.location="add_matriz.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para añadir matrices
    $sp_add_new_matriz = mysqli_query($connection,"CALL sp_add_new_matriz('$nombre_matriz', '$n_piezas_matriz', '$porcentaje_no_productivo_matriz', '$id_producto')");

    //Verificación de la ejecución del procedure para añadir productos
    if(!$sp_add_new_matriz){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La matriz ha sido añadida exitosamente!");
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
            <a class="navbar-brand">Añadir matriz</a>
        </div>
    </div>
</nav>

<!-- Form -->
<div class="container p-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-body">
                <form action="#" method="POST">
                    <div class="form-group">
                        <input type="text" name="nombre_matriz" class="form-control mb-2" placeholder="Nombre de la matriz" maxlength="30" autofocus>
                        <input type="text" name="n_piezas_matriz" class="form-control mb-2" placeholder="Número de piezas" maxlength="30" autofocus>
                        <input type="text" name="porcentaje_no_productivo_matriz" class="form-control mb-2" placeholder="Porcentaje no productivo" maxlength="30" autofocus>
                        <select name="id_producto" class="form-control mb-2">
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
                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-success " name="add_matriz" value="Guardar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
