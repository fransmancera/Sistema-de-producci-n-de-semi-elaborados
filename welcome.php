<?php

  include("./php/connection_be.php");

  session_start();
  //"!" means "if it doesn't exist"
  if(!isset($_SESSION['email'])){
      echo '
          <script>
              alert("Para acceder, primero debes iniciar sesión.");
              window.location="index.php";
          </script>'
      ;
      //"session_destroy" destroys all the data related to the session
      session_destroy();
      //"Die" has the same use a "exit()", in this case, it will stop the script of HTML
      die();
  }

  $email = $_SESSION['email'];

  include("./includes/page_validation_main_page.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link to bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/styles_admin.css">
    <!-- Link to bootstrap js -->
    <script src="assets/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"></script>
    <title>Inicio</title>

    

</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col mt-1 mx-5">
            <a href="#" class="navbar-brand">Inicio</a>
        </div>
        <div class="col">
            <a href="admin.php" class="btn btn-light">Admin</a>
        </div>
        <div class="col">
            <a class= "btn btn-danger" href="php/logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="cards_container_admin">
    <!-- Card 1 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_product_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Productos</b></h5>
          <p class="card-text">Añadir nuevos productos</p>
          <a href="./products/product.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_matriz_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Matrices</b></h5>
          <p class="card-text">Añadir nuevas matrices</p>
          <a href="matrices/matriz.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
    <!-- Card 3 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_machine_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Máquinas</b></h5>
          <p class="card-text">Añadir nuevas máquinas</p>
          <a href="machines/machine.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
    <!-- Card 4 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_personal_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Personal</b></h5>
          <p class="card-text">Añadir nuevo personal</p>
          <a href="personal/personal.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
    <!-- Card 5 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_production_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Producción</b></h5>
          <p class="card-text">Añadir nuevo personal</p>
          <a href="production/production.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
    <!-- Card 6 -->
    <div class="card cards_admin bg-dark text-white" style="width: 18rem;">
        <img src="assets/img/icon_enterprise_welcome.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><b>Mi empresa</b></h5>
          <p class="card-text">Mi empresa</p>
          <a href="mi_empresa/mi_empresa.php" class="btn btn-primary">Acceder</a>
        </div>
    </div>
</div>
</body>
</html>


