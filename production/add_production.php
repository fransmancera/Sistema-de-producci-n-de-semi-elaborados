<?php

session_start();

include("../includes/page_validation.php");
include("../includes/production_page_header.php");

if(isset($_POST['add_production'])) {
    $fecha_produccion = $_POST['fecha_produccion'];
    $id_personal = $_POST['id_personal'];
    $turno_produccion = $_POST['turno_produccion'];
    $peso_descarte_produccion = $_POST['peso_descarte_produccion'];
    $golpes_produccion = $_POST['golpes_produccion'];
    $id_maquina = $_POST['id_maquina'];
    $id_matriz = $_POST['id_matriz'];
    $id_producto = $_POST['id_producto'];

    //Validación 1: Comprobar si la fecha de la producción es NULL
    if(empty($fecha_produccion)) {
        echo '
            <script>
                alert("Debes introducir la fecha de la producción.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 2: Comprobar si el id del personal es NULL
    if(empty($id_personal) || $id_personal == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre del personal.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 3: Comprobar si el turno de la producción es NULL
    if(empty($turno_produccion) || $turno_produccion == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el turno de la producción.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 4: Comprobar si el peso de descarte de la producción es NULL
    if(empty($peso_descarte_produccion)) {
        echo '
            <script>
                alert("Debes introducir el peso de descarte de la producción.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 5: Comprobar si el numero de golpes de la producción es NULL
    if(empty($golpes_produccion)) {
        echo '
            <script>
                alert("Debes introducir el número de golpes de la producción.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 6: Comprobar si el id de la máquina es NULL
    if(empty($id_maquina) || $id_maquina == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre de la máquina.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 7: Comprobar si el id de la matriz es NULL
    if(empty($id_matriz) || $id_matriz == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre de la matriz.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Validación 8: Comprobar si el id del producto es NULL
    if(empty($id_producto) || $id_producto == 'empty_option') {
        echo '
            <script>
                alert("Debes introducir el nombre del producto.");
                window.location="add_production.php";
            </script>'
        ;
        exit(); 
    }

    //Ejecución del procedure para añadir una producción
    $sp_add_new_produccion = mysqli_query($connection,"CALL sp_add_new_produccion('$golpes_produccion', '$turno_produccion', '$peso_descarte_produccion', '$fecha_produccion', '$id_producto', '$id_maquina', '$id_matriz', '$id_personal')");

    //Verificación de la ejecución del procedure para añadir una producción
    if(!$sp_add_new_produccion){
        die("Query failed");
    }
    echo '
        <script>
             alert("¡La producción ha sido añadida exitosamente!");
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
            <a class="navbar-brand">Añadir producción</a>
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
                        <!-- date -->
                        <input type="date" name="fecha_produccion" class="form-control mb-2" placeholder="Fecha de producción" maxlength="30" autofocus>
                        <!-- personal -->
                        <select name="id_personal" class="form-control mb-2">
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
                        <!-- turno -->
                        <select name="turno_produccion" class="form-control mb-2">
                            <option hidden selected value="empty_option">Selecciona un turno</option>
                            <option value="mañana">Mañana</option>
                            <option value="tarde">Tarde</option>
                            <option value="noche">Noche</option>
                        </select>
                        <!-- Peso de descarte -->
                        <input type="text" name="peso_descarte_produccion" class="form-control mb-2" placeholder="Peso de descarte" maxlength="30" autofocus>
                        <!-- Golpes de máquina -->
                        <input type="text" name="golpes_produccion" class="form-control mb-2" placeholder="Número de golpes" maxlength="30" autofocus>
                        <!-- Nombre de la máquina -->
                        <select name="id_maquina" class="form-control mb-2">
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
                        <!-- matriz -->
                        <select name="id_matriz" class="form-control mb-2">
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
                        <!-- producto -->
                        <select name="id_producto" class="form-control mb-2">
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
                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-success " name="add_production" value="Guardar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>