<?php
session_start();
require_once("config.php");
error_reporting(0);
$rollno = $_GET['id'];
$query =  "DELETE from candidates where id = '$rollno'";
$data = mysqli_query($conn, $query);
if($data){
    header('location:index.php');
}else{
    echo "<font color='red'>failed to deleted form database";   
}
?>