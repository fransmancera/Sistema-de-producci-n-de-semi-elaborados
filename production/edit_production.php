<?php

session_start();

include("../includes/page_validation.php");
include("../includes/production_page_header.php");

//Obtención de los datos de la producción
if (isset($_GET['id_produccion'])) {
    $id_produccion = $_GET['id_produccion'];
    $sp_obtain_produccion = mysqli_query($connection, "CALL sp_obtain_produccion('$id_produccion')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_obtain_produccion) == 1) {
        $row = mysqli_fetch_array($sp_obtain_produccion);
        $fecha_produccion = $row['fecha_produccion'];
        $id_personal = $row['id_personal'];
        $turno_produccion = $row['turno_produccion'];
        $peso_descarte_produccion = $row['peso_descarte_produccion'];
        $golpes_produccion = $row['golpes_produccion'];
        $id_maquina = $row['id_maquina'];
        $id_matriz = $row['id_matriz'];
        $id_producto = $row['id_producto'];
    }
}

//Obtención de los nuevos datos de la producción modificada
if(isset($_POST['update_production'])) {
    $id_produccion = $_GET['id_produccion'];
    $fecha_produccion_new = $_POST['fecha_produccion_new'];
    $id_personal_new = $_POST['id_personal_new'];
    $turno_produccion_new = $_POST['turno_produccion_new'];
    $peso_descarte_produccion_new = $_POST['peso_descarte_produccion_new'];
    $golpes_produccion_new = $_POST['golpes_produccion_new'];
    $id_maquina_new = $_POST['id_maquina_new'];
    $id_matriz_new = $_POST['id_matriz_new'];
    $id_producto_new = $_POST['id_producto_new'];

    //Validación 1: Comprobar si la fecha de la producción es NULL
    if(empty($fecha_produccion_new)) {
        echo '
            <script>
                alert("Debes introducir la fecha de la producción.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 2: Comprobar si el id del personal es NULL
    if(empty($id_personal_new) || $id_personal_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre del personal.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 3: Comprobar si el turno de la producción es NULL
    if(empty($turno_produccion_new) || $turno_produccion_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el turno de la producción.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 4: Comprobar si el peso de descarte de la producción es NULL
    if(empty($peso_descarte_produccion_new)) {
        echo '
            <script>
                alert("Debes introducir el peso de descarte de la producción.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 5: Comprobar si el numero de golpes de la producción es NULL
    if(empty($golpes_produccion_new)) {
        echo '
            <script>
                alert("Debes introducir el número de golpes de la producción.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 6: Comprobar si el id de la máquina es NULL
    if(empty($id_maquina_new) || $id_maquina_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre de la máquina.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 7: Comprobar si el id de la matriz es NULL
    if(empty($id_matriz_new) || $id_matriz_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre de la matriz.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 8: Comprobar si el id del producto es NULL
    if(empty($id_producto_new) || $id_producto_new == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre del producto.");
                window.location="production.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para añadir una producción
    $sp_edit_produccion = mysqli_query($connection,"CALL sp_edit_produccion( '$id_produccion', '$golpes_produccion_new', '$turno_produccion_new', '$peso_descarte_produccion_new', '$fecha_produccion_new', '$id_producto_new', '$id_maquina_new', '$id_matriz_new', '$id_personal_new')");

    //Verificación de la ejecución del procedure para añadir una producción
    if(!$sp_edit_produccion){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La producción ha sido editada exitosamente!");
             window.location="production.php";
        </script>'
    ;
}

?>

<!-- nav -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="production.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
            <a class="navbar-brand">Editar producción</a>
        </div>
    </div>
</nav>

<!-- Data show -->
<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form>
                    <div class="form-group">
                        <tr>
                            <!-- Fecha -->
                            <div class="form-group p-2"><p>Fecha: <b><?php echo $fecha_produccion ?></b></p></div>
                            <!-- Personal -->
                            <div class="form-group p-2"><p>Personal: <b><?php
                            include("../php/connection_be.php");
                            $sp_bring_personal = mysqli_query($connection,"CALL sp_bring_personal('$id_personal')");
                            while($row = mysqli_fetch_array($sp_bring_personal)) {
                                $nombre_personal_used = $row['nombre_completo_personal'];
                            ?>
                            <?php echo $nombre_personal_used ?>
                            <?php
                            }
                            ?>
                            </b></p></div>
                            <!-- Turno -->
                            <div class="form-group p-2"><p>Turno: <b><?php echo $turno_produccion ?></b></p></div>
                            <!-- Peso descarte -->
                            <div class="form-group p-2"><p>Peso descarte(kg): <b><?php echo $peso_descarte_produccion ?></b></p></div>
                            <!-- Golpes -->
                            <div class="form-group p-2"><p>Golpes: <b><?php echo $golpes_produccion ?></b></p></div>
                            <!-- Maquina -->
                            <div class="form-group p-2"><p>Máquina: <b><?php
                            include("../php/connection_be.php");
                            $sp_bring_maquina = mysqli_query($connection,"CALL sp_bring_maquina('$id_maquina')");
                            while($row = mysqli_fetch_array($sp_bring_maquina)) {
                                $nombre_maquina_used = $row['nombre_maquina'];
                            ?>
                            <?php echo $nombre_maquina_used ?>
                            <?php
                            }
                            ?>
                            </b></p></div>
                            <!-- Matriz -->
                            <div class="form-group p-2"><p>Matriz: <b><?php
                            include("../php/connection_be.php");
                            $sp_bring_matriz = mysqli_query($connection,"CALL sp_bring_matriz('$id_matriz')");
                            while($row = mysqli_fetch_array($sp_bring_matriz)) {
                                $nombre_matriz_used = $row['nombre_matriz'];
                            ?>
                            <?php echo $nombre_matriz_used ?>
                            <?php
                            }
                            ?>
                            </b></p></div>
                            <!-- Producto -->
                            <div class="form-group p-2"><p>Producto: <b><?php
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

<!-- Form -->
<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form action="edit_production.php?id_produccion=<?php echo $_GET['id_produccion']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <!-- Fecha -->
                            <div class="form-group px-2 pt-3 pb-3 "><input value="<?php echo $fecha_produccion ?>" type="date" name="fecha_produccion_new" placeholder="Fecha" maxlength="30" size="60"></div>
                            <!-- Personal -->                       
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="id_personal_new" class="form-control mb-2">
                                    <?php
                                    include("../php/connection_be.php");
                                    $sp_bring_personal_produccion = mysqli_query($connection,"CALL sp_bring_personal_produccion()");
                                    while($row = mysqli_fetch_array($sp_bring_personal_produccion)) {
                                        $id_personal = $row['id_personal'];
                                        $nombre_completo_personal = $row['nombre_completo_personal'];
                                    ?>
                                    <option hidden selected value="empty_option">Selecciona un personal</option>
                                    <option value="<?php echo $id_personal; ?>"><?php echo $nombre_completo_personal ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- Turno -->
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="turno_produccion_new" class="form-control mb-2">
                                    <option hidden selected value="empty_option">Selecciona un turno</option>
                                    <option value="mañana">Mañana</option>
                                    <option value="tarde">Tarde</option>
                                    <option value="noche">Noche</option>
                                </select>
                            </div>
                            <!-- Peso descarte -->
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $peso_descarte_produccion ?>"type="text" name="peso_descarte_produccion_new" placeholder="Peso descarte" maxlength="30" size="60"></div>
                            <!-- Golpes -->
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $golpes_produccion ?>"type="text" name="golpes_produccion_new" placeholder="Golpes" maxlength="30" size="60"></div>
                            <!-- Maquina -->
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="id_maquina_new" class="form-control mb-2">
                                    <?php
                                    include("../php/connection_be.php");
                                    $sp_bring_machine_produccion = mysqli_query($connection,"CALL sp_bring_machine_produccion()");
                                    while($row = mysqli_fetch_array($sp_bring_machine_produccion)) {
                                        $id_maquina = $row['id_maquina'];
                                        $nombre_maquina = $row['nombre_maquina'];
                                    ?>
                                    <option hidden selected value="empty_option">Selecciona una máquina</option>
                                    <option value="<?php echo $id_maquina; ?>"><?php echo $nombre_maquina ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- Matriz -->
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="id_matriz_new" class="form-control mb-2">
                                    <?php
                                    include("../php/connection_be.php");
                                    $sp_bring_matriz_production = mysqli_query($connection,"CALL sp_bring_matriz_production()");
                                    while($row = mysqli_fetch_array($sp_bring_matriz_production)) {
                                        $id_matriz = $row['id_matriz'];
                                        $nombre_matriz = $row['nombre_matriz'];
                                    ?>
                                    <option hidden selected value="empty_option">Selecciona una matriz</option>
                                    <option value="<?php echo $id_matriz; ?>"><?php echo $nombre_matriz ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- Producto -->
                            <div class="form-group px-2 pt-3 pb-2">
                                <select name="id_producto_new" class="form-control mb-2">
                                    <?php
                                    include("../php/connection_be.php");
                                    $sp_bring_products = mysqli_query($connection,"CALL sp_bring_products()");
                                    while($row = mysqli_fetch_array($sp_bring_products)) {
                                        $id_producto = $row['id_producto'];
                                        $nombre_producto = $row['nombre_producto'];
                                    ?>
                                    <option hidden selected value="empty_option">Selecciona un producto</option>
                                    <option value="<?php echo $id_producto; ?>"><?php echo $nombre_producto ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2 mx-2" name="update_production"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>