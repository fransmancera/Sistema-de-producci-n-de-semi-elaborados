<?php

session_start();

include("../connection_be.php");
include("../../includes/session_validation_admin_intern.php");

if (isset($_GET['dni_user'])) {
    $dni = $_GET['dni_user'];
    while(mysqli_next_result($connection)){;}
    $sp_edit_task_admin_roles_select = mysqli_query($connection, "CALL sp_edit_task_admin_roles_select('$dni')");
    while(mysqli_next_result($connection)){;}
    if (mysqli_num_rows($sp_edit_task_admin_roles_select) == 1) {
        $row = mysqli_fetch_array($sp_edit_task_admin_roles_select);
        $dni_user = $row['dni_user'];
        $full_name_user = $row['full_name_user'];
        $role_user = $row['role_user'];
    }
}

if(isset($_POST['edit_role'])) {
    $dni = $_GET['dni_user'];
    $role_user = $_POST['role_user'];

    //Validations
    if($role_user == "Seleccione un rol"){
        unset($role_user);
    }

   // Validation empty blanks
   if (empty($dni_user) || empty($role_user)) {

       echo
       '
       <script>
           alert("Por favor, inserte todos los datos.");
           window.location="../../admin_roles.php";
       </script>
       '
       ;
    }

    $sp_edit_role_user = "CALL sp_edit_role_user('$dni', '$role_user')";
    while(mysqli_next_result($connection)){;}
    mysqli_query($connection, $sp_edit_role_user);

    //Validation stored procedure
    if(!$sp_edit_role_user){
        die("Query failed");
    }
    header("Location: ../../admin_roles.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Link to bootstrap -->
  <link href="../../assets/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH">
  <link rel="stylesheet" href="../../assets/css/styles_admin.css">
  <!-- Link to bootstrap js -->
  <script src="../../assets/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"></script>
  <title>Administration</title>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="row">
        <div class="col">
            <a href="../../admin_roles.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Editor de roles de usuarios</a>
        </div>
    </div>
</nav>

<div class="container p-4">
    <div class="row">
        <div class="col-md-4 mx-auto">
            <div class="card card-body">
                <form action="edit_task_admin_roles.php?dni_user=<?php echo $_GET['dni_user']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <div class="form-group p-2"><?php echo "DNI: ".$row['dni_user'] ?></div>
                            <div class="form-group p-2"><?php echo "Nombre: ".$row['full_name_user'] ?></div>
                            <td>
                                <select name="role_user" class="form-select">
                                <option hidden selected value="empty_option">Seleccione un rol</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Data Entry">Data Entry</option>
                                    <option value="Operario">Operario</option>
                                </select>
                            </td>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2" name="edit_role"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>