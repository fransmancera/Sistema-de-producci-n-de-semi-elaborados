<?php

include("../connection_be.php");

if (isset($_GET['dni_user'])) {
    $dni = $_GET['dni_user'];
    while(mysqli_next_result($connection)){;}
    $query = "CALL sp_delete_role_user($dni)";
    $result = mysqli_query($connection, $query);
    if (!$result) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡El rol se ha eliminado con exito!");
        window.location="../../admin_roles.php";
    </script>
    '
    ;
}

?>