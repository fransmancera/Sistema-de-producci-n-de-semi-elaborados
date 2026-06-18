<?php

    //This allow us to connect to the database
    //We are including the connection_be.php
    //This would be the key to the database
    include("connection_be.php");

    //Variables from the registration form
    //$_POST is used to get the data from the HTML and send it to the database
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dni = $_POST['dni'];
    // $encrypted_password = md5($password);

    //Verifying if there are no empty fields
    if(empty($full_name) || empty($email) || empty($username) || empty($password) || empty($dni)){
        echo '
            <script>
                alert("Por favor, rellena todos los campos.");
                window.location="../index.php";
            </script>';
        //This will stop the code, or the script, so it doesn't register the user
        exit();
        mysqli_close($connection);  
    }

    //Verifying if the adress is already in use
    $sp_verify_adress_register = mysqli_query($connection, "CALL sp_verify_adress_register('$email')"); 
    while(mysqli_next_result($connection)){;}
    if(mysqli_num_rows($sp_verify_adress_register) > 0){
        echo '
            <script>
                alert("El email ya está registrado, vuelve a intentarlo.");
                window.location="../index.php";
            </script>';
        //This will stop the code, or the script, so it doesn't register the user
        exit();
        mysqli_close($connection);  
    }

    //Verifying if the email adress is valid
    //If the email is not valid, the alert pops up and the code stops
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo '
            <script>
                alert("Por favor, introduce un email valido.");
                window.location="../index.php";
            </script>';
        //This will stop the code, or the script, so it doesn't register the user
        exit();
        mysqli_close($connection);  
    }

    //Verifying if the username is already in use
    $sp_verify_username_register = mysqli_query($connection, "CALL sp_verify_username_register('$username')");
    while(mysqli_next_result($connection)){;} 
    if(mysqli_num_rows($sp_verify_username_register) > 0){
        echo '
            <script>
                alert("El usuario ya existe, vuelve a intentarlo.");
                window.location="../index.php";
            </script>';
        //This will stop the code, or the script, so it doesn't register the user
        exit();
        mysqli_close($connection);  
    }

    //Verifying if the dni is already in use
    $sp_verify_dni_register = mysqli_query($connection, "CALL sp_verify_dni_register('$dni')"); 
    while(mysqli_next_result($connection)){;}
    if(mysqli_num_rows($sp_verify_dni_register) > 0){
        echo '
            <script>
                alert("El dni ya está en uso, vuelve a intentarlo. Si el problema persiste, contacte con un administrador.");
                window.location="../index.php";
            </script>';
        //This will stop the code, or the script, so it doesn't register the user
        exit();
        mysqli_close($connection);  
    }

    //Query to insert the user into the database
    

    $sp_query_register = mysqli_query($connection, "CALL sp_query_register('$full_name', '$email', '$username', '$password', '$dni')");
    while(mysqli_next_result($connection)){;}

    //Checking if the user was registered
    //"Window" will make us go back to  the index page
    if($sp_query_register){
        echo $password." ".$email;
        // echo '
        //     <script>
        //         alert("¡Usuario registrado de forma exitosa!");
        //         window.location="../index.php";
        //     </script>';
    }else{
        echo '  
            <script>
                alert("Error al registrar el usuario, vuelve a intentarlo.");
            </script>'; 
    }

    //Closing the connection with the db
    //It is recommended to do this
    mysqli_close($connection);  

?>