<?php

session_start();
require_once("config.php");
$name = mysqli_real_escape_string($conn, $_POST['name']);
$id_candidate = rand(time(), 100000000);
if(isset($_FILES['image'])){
    $img_name = $_FILES['image']['name'];
    $img_type = $_FILES['image']['type'];
    $tmp_name = $_FILES['image']['tmp_name'];
    
    $img_explode = explode('.',$img_name);
    $img_ext = end($img_explode);

    $extensions = ["jpeg", "png", "jpg"];
    if(in_array($img_ext, $extensions) === true){
        $types = ["image/jpeg", "image/jpg", "image/png"];
        if(in_array($img_type, $types) === true){
            $time = time();
            $new_img_name = $time.$img_name;
            if(move_uploaded_file($tmp_name,"images/".$new_img_name)){
                $sql = "INSERT INTO candidates (name,id_candidate,profile) 
                VALUES ('$name', '$id_candidate', '$new_img_name')";
                mysqli_query($conn , $sql);
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }else{
            echo "Please upload an image file - jpeg, png, jpg";
        }
    }
}


?>