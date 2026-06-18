<?php

include("../connection_be.php");

if (isset($_GET['dni_user'])) {
    $dni = $_GET['dni_user'];
    $query = "CALL sp_disable_user($dni)";
    $result = mysqli_query($connection, $query);
    if (!$result) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡El usuario se ha desahabilitado con éxito!");
        window.location="../../admin_admission.php";
    </script>
    '
    ;
}

?>