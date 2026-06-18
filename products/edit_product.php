<?php

session_start();

include("../includes/page_validation.php");
include("../includes/product_page_header.php");

//Obtención de los datos del producto envíados a través del método GET
if (isset($_GET['id_producto'])) {
    $id_producto = $_GET['id_producto'];
    $sp_obtain_product = mysqli_query($connection, "CALL sp_obtain_product('$id_producto')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_obtain_product) == 1) {
        $row = mysqli_fetch_array($sp_obtain_product);
        $id_producto = $row['id_producto'];
        $nombre_producto = $row['nombre_producto'];
        $peso_unidad_producto = $row['peso_unidad_producto'];
        $state_producto = $row['state_producto'];
    }
}

//Obtención de los nuevos datos del producto a través del método POST
if(isset($_POST['update_product'])) {
    $id_producto = $_GET['id_producto'];
    $nombre_producto_new = $_POST['nombre_producto_new'];
    $peso_unidad_producto_new = $_POST['peso_unidad_producto_new'];

    //Validación 1: Comprobar si el nombre del producto es NULL
    if(empty($nombre_producto_new)) {
        echo '
            <script>
                alert("Debes introducir el nombre del producto.");
                window.location="product.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 2: Comprobar si el peso del producto es NULL
    if(empty($peso_unidad_producto_new)) {
        echo '
            <script>
                alert("Debes introducir el peso del producto.");
                window.location="product.php";
            </script>'
            ;
        exit(); 
    }

    //Validación 3: Comprobar si el nombre del producto está en uso
    $sp_edit_product_validation_1 = mysqli_query($connection,"CALL sp_edit_product_validation_1('$id_producto', '$nombre_producto_new')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_edit_product_validation_1) > 0) {
        echo '
            <script>
                alert("El nombre del producto ya existe.");
                window.location="product.php";
            </script>'
        ;
        exit(); 
    }

    //Actualización del registro
    $sp_upgrade_product = mysqli_query($connection,"CALL sp_upgrade_product('$id_producto', '$nombre_producto_new', '$peso_unidad_producto_new')");
    while(mysqli_next_result($connection)){;}
    //Verificación de la ejecución del procedure para añadir productos
    if(!$sp_upgrade_product){
        die("Query failed");
    }
    echo '
        <script>
            alert("¡El producto ha sido editado exitosamente!");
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
        <a class="navbar-brand">Editar productos</a>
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
                            <div class="form-group p-2"><p>Nombre del producto: <b><?php echo $row['nombre_producto'] ?></b></p></div>
                            <div class="form-group p-2"><p>Peso del producto (unidad): <b><?php echo $row['peso_unidad_producto'] ?></b></p></div>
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
                <form action="edit_product.php?id_producto=<?php echo $_GET['id_producto']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <div class="form-group px-2 pt-3 pb-2 "><input value="<?php echo $row['nombre_producto'] ?>" type="text" name="nombre_producto_new" placeholder="Nombre del producto" maxlength="30" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $row['peso_unidad_producto'] ?>"type="text" name="peso_unidad_producto_new" placeholder="Peso por unidad del producto" maxlength="30" size="60"></div>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2 mx-2" name="update_product"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>
