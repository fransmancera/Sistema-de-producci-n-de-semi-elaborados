<?php

  session_start();

  include("./php/connection_be.php");

  include("./includes/session_validation_admin.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Link to bootstrap -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles_admin.css">
  <!-- Link to bootstrap js -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <title>Administration</title>
</head>

<body>

  <nav class="navbar navbar-dark bg-dark">
      <div class="row">
          <div class="col">
              <a href="welcome.php" class="btn btn-success mx-2">Atrás</a>
          </div>
          <div class="col mt-1">
          <a href="admin.php" class="navbar-brand">Herramientas de administrador</a>
          </div>
      </div>
  </nav>
  <div class="scrollspy-example p-3 rounded-2">
    <h4 id="scrollspyHeading1">Introducción</h4>
    <p>En esta sección podras encontrar todas las herramientas necesarias para administrar el sitio.</p>
    <p>Tal como, asignar roles a los nuevos usuarios, editar los datos de los distintos usuarios y por último poder eliminar otros usuarios.</p>
    <br>
    <br>
    <h4 id="scrollspyHeading2">Usuarios</h4>
    <p>La administración de usuarios nos permite entregar roles a los distintos usuarios que ingresan a nuestro sistema, así como también crearlos y eliminarlos.</p>
    <div class="cards_container_admin">
      <!-- Card 1 -->
      <div class="card cards_admin" style="width: 18rem;">
        <img src="assets/img/icon_rol_user.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Asignar roles</h5>
          <p class="card-text">Asignar los roles a los usuarios.</p>
          <a href="admin_roles.php" class="btn btn-primary">Asignar</a>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="card cards_admin" style="width: 18rem;">
        <img src="assets/img/icon_edit_user.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Editar usuarios</h5>
          <p class="card-text">Editar los datos de los usuarios.</p>
          <a href="admin_edit.php" class="btn btn-primary">Editar</a>
        </div>
      </div>
      <!-- Card 3 -->
      <div class="card cards_admin" style="width: 18rem;">
        <img src="assets/img/icon_erase_user.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Eliminar/Habilitar usuarios</h5>
          <p class="card-text">Eliminar o habilitar usuarios.</p>
          <a href="admin_admission.php" class="btn btn-primary">Eliminar/Habilitar</a>
        </div>
      </div>
    </div>
</body>
</html>


<!-- LOGOUT
<a href="php/logout.php">Logout</a> -->

