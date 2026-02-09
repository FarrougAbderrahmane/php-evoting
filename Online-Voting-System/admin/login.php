<?php
session_start();
$msj = '';
if(isset($_POST['login'])){
  $phone = $_POST['email'];
  $pass = $_POST['password'];
  $phonev = 'test@gmail.com';
  $passv = '123456';
  if($phone == $phonev){
    if($pass == $passv){
      $_SESSION['admin_id'] = 'login';
      header("location:index.php");
    }else{
      $msj = 'no valid';
    }
  }else{
    $msj = 'no valid';
  }
}
?>
<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.gif">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Admin Login</title>
        <!-- CSS -->
        <link rel="stylesheet" href="login.css">                
        <!-- Boxicons CSS -->
        <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>                        
    </head>
<style>
    body{
       background: url(../assets/images/ballotviv.jpg) center / cover;
       height: 100vh;
    }
</style>
    <body>
        <section class="container forms">
            <div class="form login">
                <div class="form-content">
                    <header>Login</header>
                    <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off" class="login-form">
                        <div class="field input-field">
                            <input type="email" name="email" placeholder="Email" class="input">
                        </div>
                        <div class="field input-field">
                            <input type="password" name="password" placeholder="Password" class="password">
                        </div>
                        <div class="field button-field">
                            <button name="login">Login</button>
                        </div>
                    </form>
                    <div class="form-link" >
                        <span class="error-text-login"><?php echo $msj ?></span>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>