<?php

session_start();

include("../includes/page_validation.php");

if (isset($_GET['id_maquina'])) {
    $id_maquina = $_GET['id_maquina'];
    $sp_delete_maquina = mysqli_query($connection, "CALL sp_delete_maquina('$id_maquina')");
    if (!$sp_delete_maquina) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡La máquina se ha eliminado con éxito!");
        window.location="production.php";
    </script>
    '
    ;
}

?>