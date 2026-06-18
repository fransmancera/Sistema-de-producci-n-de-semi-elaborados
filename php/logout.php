<?php
    
    //When we are working with session, we always have to use session_start()
    session_start();
    session_destroy();
    header("location: ../index.php");

?>