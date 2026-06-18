<?php

    //"!" means "if it doesn't exist"
    if(!isset($_SESSION['email'])){
        echo '
            <script>
                alert("Para acceder, primero debes iniciar sesión.");
                window.location="../../index.php";
            </script>'
        ;
        //"session_destroy" destroys all the data related to the session
        session_destroy();
        //"Die" has the same use a "exit()", in this case, it will stop the script of HTML
        die();
    }

    $email = $_SESSION['email'];

    $sp_session_validation_admin = mysqli_query($connection, "CALL sp_session_validation_admin('$email')");
    while(mysqli_next_result($connection)){;}

    if(!mysqli_num_rows($sp_session_validation_admin) > 0){
        echo '
          <script>
              alert("No eres un administrador.");
              window.location="../../index.php";
          </script>'
    ;
    }