<?php

session_start();

include("../includes/page_validation.php");
include("../includes/personal_page_header.php");

if (isset($_GET['dni_user'])) {
    $dni_user = $_GET['dni_user'];
    $sp_disable_user_personal = mysqli_query($connection, "CALL sp_disable_user_personal('$dni_user')");
    if (!$sp_disable_user_personal) {
        die("Query Failed");
    }
    
    echo
    '
    <script>
        alert("¡El personal se ha desahabilitado con éxito!");
        window.location="personal.php";
    </script>
    '
    ;
}

?>