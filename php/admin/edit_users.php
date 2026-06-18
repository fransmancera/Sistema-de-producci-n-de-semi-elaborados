<?php

session_start();

include("../connection_be.php");
include("../../includes/session_validation_admin_intern.php");

if (isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];
    $query = "SELECT * FROM users WHERE id_user = $id_user";
    $result = mysqli_query($connection, $query);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $dni_user = $row['dni_user'];
        $full_name_user = $row['full_name_user'];
        $adress_user = $row['adress_user'];
        $account_name_user = $row['account_name_user'];
    }
}

if(isset($_POST['edit_user'])) {
    $id_user = $_GET['id_user'];
    $dni_user_new = $_POST['dni_user_new'];
    $full_name_user_new = $_POST['full_name_user_new'];
    $adress_user_new = $_POST['adress_user_new'];
    $account_name_user_new = $_POST['account_name_user_new'];

    //Controlar si el DNI no se repite en otro usuario
    $sp_edit_user_control_1 = "CALL sp_edit_user_control_1('$id_user', '$dni_user_new')";
    $sp_edit_user_control_1_result = mysqli_query($connection, $sp_edit_user_control_1);
    while(mysqli_next_result($connection)){;}
    //TEST
    //echo mysqli_num_rows($sp_edit_user_control_1_result);
    
    if (mysqli_num_rows($sp_edit_user_control_1_result) > 0) {
        echo '
            <script>
                alert("¡El DNI ya pertenece a otro usuario!");
                window.location="../../admin_edit.php";
            </script>'
            ;
        exit(); 
    }

    //Controlar si el EMAIL no se repite en otro usuario
    $sp_edit_user_control_2 = "CALL sp_edit_user_control_2('$id_user', '$adress_user_new')";
    $sp_edit_user_control_2_result = mysqli_query($connection, $sp_edit_user_control_2);
    while(mysqli_next_result($connection)){;}
    //TEST
    //echo mysqli_num_rows($sp_edit_user_control_2_result);
    
    if (mysqli_num_rows($sp_edit_user_control_2_result) > 0) {
        echo '
            <script>
                alert("¡El EMAIL ya pertenece a otro usuario!");
                window.location="../../admin_edit.php";
            </script>'
            ;
        exit(); 
    }

    //Controlar si el NOMBRE DE USUARIO no se repite en otro usuario
    $sp_edit_user_control_3 = "CALL sp_edit_user_control_3('$id_user', '$account_name_user_new')";
    $sp_edit_user_control_3_result = mysqli_query($connection, $sp_edit_user_control_3);
    while(mysqli_next_result($connection)){;}
    //TEST
    //echo mysqli_num_rows($sp_edit_user_control_3_result);
    
    if (mysqli_num_rows($sp_edit_user_control_3_result) > 0) {
        echo '
            <script>
                alert("¡El NOMBRE DE USUARIO ya pertenece a otro usuario!");
                window.location="../../admin_edit.php";
            </script>'
            ;
        exit(); 
    }

    //Ejecución del procedure para editar usuarios
    $sp_edit_user = "CALL sp_edit_user('$id_user', '$dni_user_new', '$full_name_user_new', '$adress_user_new', '$account_name_user_new')";
    $sp_edit_user_result = mysqli_query($connection, $sp_edit_user);
    while(mysqli_next_result($connection)){;}

    //Verifica si se ejecuto el procedure para editar usuarios
    if(!$sp_edit_user){
        die("Query failed");
    }
    echo '
        <script>
            alert("¡El usuario ha sido editado exitosamente!");
            window.location="../../admin_edit.php";
        </script>'
    ;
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
            <a href="../../admin_edit.php" class="btn btn-success mx-2">Atrás</a>
        </div>
        <div class="col mt-1">
        <a class="navbar-brand">Editor de usuarios</a>
        </div>
    </div>
</nav>

<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form>
                    <div class="form-group">
                        <tr>
                            <div class="form-group p-2"><p>DNI: <b><?php echo $row['dni_user'] ?></b></p></div>
                            <div class="form-group p-2"><p>Nombre completo: <b><?php echo $row['full_name_user'] ?></b></p></div>
                            <div class="form-group p-2"><p>Correo: <b><?php echo $row['adress_user'] ?></b></p></div>
                            <div class="form-group p-2"><p>Usuario: <b><?php echo $row['account_name_user'] ?></b></p></div>
                        </tr>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="container p-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body">
                <form action="edit_users.php?id_user=<?php echo $_GET['id_user']; ?>" method="POST">
                    <div class="form-group">
                        <tr>
                            <div class="form-group px-2 pt-3 pb-2 "><input value="<?php echo $row['dni_user'] ?>" type="text" name="dni_user_new" placeholder="Nuevo DNI" maxlength="30" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $row['full_name_user'] ?>"type="text" name="full_name_user_new" placeholder="Nuevo nombre completo" maxlength="50" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $row['adress_user'] ?>" type="text" name="adress_user_new" placeholder="Nuevo correo" maxlength="50" size="60"></div>
                            <div class="form-group px-2 pt-3 pb-2"><input value= "<?php echo $row['account_name_user'] ?>" type="text" name="account_name_user_new" placeholder="Nuevo usuario" maxlength="50" size="60"></div>
                        </tr>
                    </div>
                    <button class="btn btn-success mt-2 mb-2 mx-2" name="edit_user"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>                    