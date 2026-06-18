<?php

session_start();

include("../includes/page_validation.php");

if (isset($_GET['id_matriz'])) {
    $id_matriz = $_GET['id_matriz'];
    $sp_delete_matriz = mysqli_query($connection, "CALL sp_delete_matriz('$id_matriz')");
    if (!$sp_delete_matriz) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡La matriz se ha eliminado con éxito!");
        window.location="production.php";
    </script>
    '
    ;
}

?>