<?php

    //Redirige al usuario a la página principal si ya está logueado
    session_start();

    if(isset($_SESSION['email'])){
        header("location: welcome.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Register</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    
    <main>

        <div class="container__all">
            <div class="background__box">
                <div class="background__box-login">
                    <h3>¿Ya tienes una cuenta?</h3>
                    <p>Inicia sesión para ingresar a la página</p>
                    <button id="btn__login">Iniciar Sesión</button>
                </div>
                <div class="background__box-register">
                    <h3>¿Aún no tienes una cuenta?</h3>
                    <p>Regístrate para ingresar a la página</p>
                    <button id="btn__register">Registrarse</button>
                </div>
            </div>
            <!-- Login and Register form -->
            <div class="container__login-register">
                <!-- Login -->
                <form action="php/login_user_be.php" method="POST" class="form__login">
                    <h2>Iniciar Sesión</h2>
                    <input type="text" placeholder="Correo electónico" name="email">
                    <input type="password" placeholder="Contraseña" name="password">
                    <button>Ingresar</button>
                </form>
                <!-- Register -->
                <!-- To connect the php code to the html, or reference it, we have to use "action" -->
                <!-- We use "method="POST" to send the data to the php code, because we are using POST in the php code -->
                <!-- Normally, the data is sent by using the method="GET", it shows the data in the url -->
                <form action="php/register_user_be.php" method="POST" class="form__register">
                    <h2>Registrarse</h2>
                    <!-- Utilizamos 'name' para luego guardar las entradas en una variable -->
                    <input type="text" placeholder="Nombre completo" name="full_name">
                    <input type="text" placeholder="Correo electônico" name="email">
                    <input type="text" placeholder="Usuario" name="username">
                    <input type="password" placeholder="Contraseña" name="password">
                    <input type="text" placeholder="Número de DNI" name="dni">
                    <!-- The default action of a button is submit, so, it will send the data to the php code -->
                    <button>Registrarse</button>
                </form>
            </div>
        </div>

    </main>

    <script src="assets/js/script.js"></script>

</body>
</html>