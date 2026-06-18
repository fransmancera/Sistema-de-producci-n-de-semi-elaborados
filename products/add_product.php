<?php

session_start();

include("../includes/page_validation.php");
include("../includes/product_page_header.php");

if(isset($_POST['add_product'])) {
    $nombre_producto = $_POST['nombre_producto'];
    $peso_unidad_producto = $_POST['peso_unidad_producto'];

    //Validación 1: Comprobar si el nombre del producto es NULL
    if(empty($nombre_producto)) {
        echo '
            <script>
                alert("Debes introducir el nombre del producto.");
                window.location="add_product.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 2: Comprobar si el peso del producto es NULL
    if(empty($peso_unidad_producto)) {
        echo '
            <script>
                alert("Debes introducir el peso del producto.");
                window.location="add_product.php";
            </script>'
        ;
        exit(); 
    }
    
    //Validación 3: Comprobar si el nombre del producto ya existe
    $sp_add_product_validation_1 = mysqli_query($connection,"CALL sp_add_product_validation_1('$nombre_producto')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_add_product_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre del producto ya existe.");
                window.location="add_product.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para añadir productos
    $sp_add_new_product = mysqli_query($connection,"CALL sp_add_new_product('$nombre_producto', '$peso_unidad_producto')");

    //Verificación de la ejecución del procedure para añadir productos
    if(!$sp_add_new_product){
        die("Query failed");
    }
    echo '
        <script>
            alert("¡El producto ha sido añadido exitosamente!");
            window.location="product.php";
        </script>'
    ;

}

?>

<!-- NAV -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="product.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Añadir productos</a>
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
                        <input type="text" name="nombre_producto" class="form-control mb-2" placeholder="Nombre del producto" maxlength="30" autofocus>
                        <input type="text" name="peso_unidad_producto" class="form-control mb-2" placeholder="Peso del producto por unidad" maxlength="30" autofocus>
                    </div>
                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-success " name="add_product" value="Guardar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
