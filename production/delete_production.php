<?php

session_start();

include("../includes/page_validation.php");
include("../includes/production_page_header.php");

if (isset($_GET['id_produccion'])) {
    $id_produccion = $_GET['id_produccion'];
    $sp_delete_production = mysqli_query($connection, "CALL sp_delete_production('$id_produccion')");
    if (!$sp_delete_production) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡La producción se ha eliminado con éxito!");
        window.location="production.php";
    </script>
    '
    ;
}

?>
