<?php

session_start();

include("../includes/page_validation.php");
include("../includes/production_page_header.php");

if(isset($_POST['date_filter'])) {
    $fecha_desde = $_POST['fecha_desde'];
    $fecha_hasta = $_POST['fecha_hasta'];
    $filtrar_fechas = true;
}

?>

<!-- nav -->
<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../welcome.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Producción</a>
        </div>
    </div>
</nav>

<!-- Form -->
<div class="col-md-2 pt-4 px-4">
    <div class="card card-body">
        <form action="#" method="POST">
            <div class="form-group">
                <input type="date" name="fecha_desde" class="form-control mb-2" placeholder="Fecha desde" maxlength="30" autofocus value="<?php echo $fecha_desde; ?>">
                <input type="date" name="fecha_hasta" class="form-control mb-2" placeholder="Fecha hasta" maxlength="30" autofocus value="<?php echo $fecha_hasta; ?>">
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-success mt-2 mb-2 mx-2" name="date_filter"> Filtrar </button>
            </div>
        </form>
    </div>
</div>

<!-- tabla -->
<div class="p-4">
    <div class="col-md-12">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Turno</th>
                    <th>Personal</th>
                    <th>Producto</th>
                    <th>Peso fleje(kg)</th>
                    <th>Peso productivo(kg)</th>
                    <th>Peso no productivo(kg)</th>
                    <th>Peso descarte(kg)</th>
                    <th>Golpes</th>
                    <th>Unidades(totales)</th>
                    <th>Unidades(en condiciones)</th>
                    <th>Unidades(descartadas)</th>
                    <th>Maquina</th>
                    <th>Matriz</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(isset($filtrar_fechas))
                {
                $sp_bring_produccion_table_filtered = mysqli_query($connection, "CALL sp_bring_produccion_table_filtered('$fecha_desde', '$fecha_hasta')");
                while($row = mysqli_fetch_array($sp_bring_produccion_table_filtered)) { ?>
                    <tr>
                        <td><?php echo $row['fecha_produccion'] ?></td>
                        <td><?php echo $row['turno_produccion'] ?></td>
                        <td><?php echo $row['nombre_completo_personal'] ?></td>
                        <td><?php echo $row['nombre_producto'] ?></td>
                        <td><?php echo $row['peso_fleje_produccion'] ?></td>
                        <td><?php echo $row['peso_material_productivo_produccion'] ?></td>
                        <td><?php echo $row['peso_material_no_productivo_produccion'] ?></td>
                        <td><?php echo $row['peso_descarte_produccion'] ?></td>
                        <td><?php echo $row['golpes_produccion'] ?></td>
                        <td><?php echo $row['unidades_producidas_produccion'] ?></td>
                        <td><?php echo $row['unidades_producidas_reales_produccion'] ?></td>
                        <td><?php echo $row['unidades_descartadas_produccion'] ?></td>
                        <td><?php echo $row['nombre_maquina'] ?></td>
                        <td><?php echo $row['nombre_matriz'] ?></td>
                        <td>
                            <a href="edit_production.php?id_produccion=<?php echo $row['id_produccion']?>" class="btn btn-primary">Editar</a>
                            <a href="delete_production.php?id_produccion=<?php echo $row['id_produccion']?>" class="btn btn-danger p-1">Eliminar</a>
                        </td>
                    </tr> 
                <?php $filtrar_fechas = false;}?> 
                <?php }else
                {
                $sp_bring_produccion_table = mysqli_query($connection, "CALL sp_bring_produccion_table()");
                while($row = mysqli_fetch_array($sp_bring_produccion_table)) { ?>
                    <tr>
                        <td><?php echo $row['fecha_produccion'] ?></td>
                        <td><?php echo $row['turno_produccion'] ?></td>
                        <td><?php echo $row['nombre_completo_personal'] ?></td>
                        <td><?php echo $row['nombre_producto'] ?></td>
                        <td><?php echo $row['peso_fleje_produccion'] ?></td>
                        <td><?php echo $row['peso_material_productivo_produccion'] ?></td>
                        <td><?php echo $row['peso_material_no_productivo_produccion'] ?></td>
                        <td><?php echo $row['peso_descarte_produccion'] ?></td>
                        <td><?php echo $row['golpes_produccion'] ?></td>
                        <td><?php echo $row['unidades_producidas_produccion'] ?></td>
                        <td><?php echo $row['unidades_producidas_reales_produccion'] ?></td>
                        <td><?php echo $row['unidades_descartadas_produccion'] ?></td>
                        <td><?php echo $row['nombre_maquina'] ?></td>
                        <td><?php echo $row['nombre_matriz'] ?></td>
                        <td>
                            <a href="edit_production.php?id_produccion=<?php echo $row['id_produccion']?>" class="btn btn-primary p-1">Editar</a>
                            <a href="delete_production.php?id_produccion=<?php echo $row['id_produccion']?>" class="btn btn-danger p-1">Eliminar</a>
                        </td>
                    </tr> 
                <?php } }?>
            </tbody>
        </table>
        <div class="col-md-4">
            <a href="add_production.php" class="btn btn-success mx-2">Añadir una nueva producción</a>
        </div>
    </div>
</div>

</body>
</html>