<?php
    session_start();
    if(isset($_SESSION['admin_id'])){
        include_once "connection.php";
        session_unset();
        session_destroy();
        header("location: login.php");
    }
?>