<?php

session_start();

include("../includes/page_validation.php");

if (isset($_GET['id_producto'])) {
    $id_producto = $_GET['id_producto'];
    $sp_delete_product = mysqli_query($connection, "CALL sp_delete_product('$id_producto')");
    if (!$sp_delete_product) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡El producto se ha eliminado con éxito!");
        window.location="production.php";
    </script>
    '
    ;
}

?>