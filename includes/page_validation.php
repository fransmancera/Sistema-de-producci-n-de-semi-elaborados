<?php

//Validación de inicio de sesión
if(!isset($_SESSION['email'])){
    echo '
        <script>
            alert("Para acceder, primero debes iniciar sesión.");
            window.location="../php/logout.php";
        </script>'
    ;
}

include("../php/connection_be.php");

//Validación de acceso a la página
$email = $_SESSION['email'];

$sp_page_validation_1 = mysqli_query($connection, "CALL sp_page_validation_1('$email')");
while(mysqli_next_result($connection)){;}
$sp_page_validation_2 = mysqli_query($connection, "CALL sp_page_validation_2('$email')");
while(mysqli_next_result($connection)){;}

if(!mysqli_num_rows($sp_page_validation_1) > 0){
    if(!mysqli_num_rows($sp_page_validation_2) > 0){
        echo '
          <script>
              alert("No estás habilitado para ingresar a esta página.");
              window.location="../php/logout.php";
          </script>'
      ;
    }
}

?>