<?php

    //It creates or resumes a session based on a GET or POST (POST in this case) by using a cookie
    session_start();

    include("connection_be.php");

    //Variables from the login form
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sp_hashed_password_query = mysqli_query($connection, "CALL sp_hashed_password_query('$email')");
    while(mysqli_next_result($connection)){;}

    //Verifying if there are no empty fields
    // if(empty($email) || empty($password)){
    //     echo '
    //         <script>
    //             alert("Por favor, rellena todos los campos.");
    //             window.location="../index.php";
    //         </script>';
    //     //This will stop the code, or the script, so it doesn't register the user
    //     exit();
    //     mysqli_close($connection);  
    // }

    if (mysqli_num_rows($sp_hashed_password_query) > 0) {
        $row = mysqli_fetch_array($sp_hashed_password_query, MYSQLI_ASSOC);
        $hashed_password = $row['password_user'];
        if (password_verify($password, $hashed_password)) {
            $_SESSION['email'] = $email;
            echo '
                <script>
                    alert("¡Ha iniciado sesión con éxito!");
                    window.location="../welcome.php";
                </script>';
        } else {
            echo '
                <script>
                    alert("Usuario o contraseña incorrectos, vuelve a intentarlo.");
                    window.location="../index.php";
                </script>';
        }
    }

    // //Verifying if there are no empty fields
    // if(empty($email) || empty($password)){
    //     echo '
    //         <script>
    //             alert("Por favor, rellena todos los campos.");
    //             window.location="../index.php";
    //         </script>';
    //     //This will stop the code, or the script, so it doesn't register the user
    //     exit();
    //     mysqli_close($connection);  
    // }

    // // $sp_login_user_query = "CALL sp_login_user_query($email, $password)";
    // $sp_login_user_query = "CALL sp_login_user_query('$email', '$password')";
    // $validate_login = mysqli_query($connection, $sp_login_user_query);

    // if(mysqli_num_rows($validate_login) > 0){
    //     //We use this so it's secure, because anyone could just use the url to gey to the page "welcome", without being logged in
    //     //$_SESSION is an array that contains all session variables
    //     //If there  is a session, we will be able to access other pages
    //     $_SESSION['email'] = $email;
    //     echo '
    //     <script>
    //          alert("¡Ha iniciado sesión con éxito!");
    //          window.location="../welcome.php";
    //     </script>';
    // }
    // else{
    //     echo '
    //         <script>
    //             alert("Usuario o contraseña incorrectos, vuelve a intentarlo.");
    //             window.location="../index.php";
    //         </script>';
    //     exit();
    // }

?>