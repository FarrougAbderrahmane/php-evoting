
<?php
session_start();
include_once "../config.php";
$msj = '';
if (isset($_POST['sinup'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    if(!empty($name) && !empty($email) && !empty($password) && !empty($date)){
        if(filter_var($email, FILTER_VALIDATE_EMAIL)){
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
            if(mysqli_num_rows($sql) > 0){
                $msj = "$email - This email already exist!";
            }else{
                $ran_id = rand(time(), 100000000);
                $insert_query = mysqli_query($conn, "INSERT INTO users (id_user, name, email, password, last_name,date)
                VALUES ({$ran_id}, '{$name}', '{$email}', '{$password}', '{$last_name}', '{$date}')");
                if($insert_query){
                    $select_sql2 = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
                    if(mysqli_num_rows($select_sql2) > 0){
                        $result = mysqli_fetch_assoc($select_sql2);
                        header("Location: ../index.php");
                    }else{
                        $msj = "This email address not Exist!";
                    }
                }else{
                    $msj = "Something went wrong. Please try again!";
                }
            }
        }else{
            $msj = "$email is not a valid email!";
        }
    }else{
        $msj = "All input fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Voter</title>
    <link rel="shortcut icon" type="image/x-icon" href="../../assets/images/logo.gif">
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="signup-box">
      <h1>Sign Up Voter</h1>
      <form action="index.php" method="POST" enctype="multipart/form-data" autocomplete="off">
        <label>First Name</label>
        <input type="text" name="name" placeholder="" />
        <label>Last Name</label>
        <input type="text" name="last_name" placeholder="" />
        <label>Date of birth</label>
        <input type="date" name="date" placeholder="" />
        <label>Email</label>
        <input type="email" name="email" placeholder="" />
        <label>Password</label>
        <input type="password" name="password" placeholder="" />
        <button name="sinup" >Submit</button>
        <p><?php echo $msj ?></p>
      </form>
    </div>
  </body>
</html>