<?php

session_start();

include("../connection_be.php");
include("../../includes/session_validation_admin_intern.php");

if (isset($_POST['save_task'])) {
    $dni_user = $_POST['dni_user'];
    $role_user = $_POST['role_user'];
    // echo $role_user;
    // echo $dni_user;

    if($role_user == "Seleccione un rol"){
         unset($role_user);
    }

    // Validación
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
    
    // Ejecución del procedure
    $sql_insert_role = "CALL sp_insertar_role_user('$dni_user', '$role_user')";
    mysqli_query($connection, $sql_insert_role);
    if(!$sql_insert_role){
        die("Query failed");
    }

    $sql_query_validation_user = mysqli_query($connection, ("CALL sql_query_validation_user('$dni_user')"));
    
    // Validación
    if(mysqli_num_rows($sql_query_validation_user) > 0){
        echo 
            '
            <script>
                alert("¡El rol se ha guardado con éxito!");
                window.location="../../admin_roles.php";
            </script>
            '
            ;
    }else{
        echo 
            '
            <script>
                alert("¡El DNI ingresado no existe!");
                window.location="../../admin_roles.php";
            </script>
            '
            ;
    }
}

