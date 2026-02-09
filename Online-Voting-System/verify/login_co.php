<?php
session_start();
$msj = '';
if(isset($_POST['login'])){
  $phone = $_POST['email'];
  $pass = $_POST['password'];
  $phonev = 'co@gmail.com';
  $passv = '123456';
  if($phone == $phonev){
    if($pass == $passv){
      $_SESSION['co_user'] = 'login_co_user';
      header("location:co.php");
    }else{
      $msj = 'no valid';
    }
  }else{
    $msj = 'no valid';
  }
}
?>


<!DOCTYPE html>
<html>

	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.gif">
		<title>Online Voting System</title>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
	    <link rel="stylesheet" href="../assets/css/login.css">
	</head>
<style>
    body{
       background: url(../assets/images/ballotviv.jpg) center / cover;
       height: 100vh;
    }
</style>
	<body>
		<div class="container h-100">
			<div class="d-flex justify-content-center h-100">
				<div class="user_card">
					<div class="d-flex justify-content-center">
						<div class="brand_logo_container">
							<img src="../assets/images/logo.gif" class="brand_logo" alt="Logo">
						</div>
					</div>
					<div class="d-flex justify-content-center form_container">
						<form method="POST">
							<div class="input-group mb-3">
								<div class="input-group-append">
									<span class="input-group-text"><i class="fas fa-user"></i></span>
								</div>
								<input type="text" name="email" class="form-control input_user"  placeholder="Contact Number" require/>
							</div>
							<div class="input-group mb-2">
								<div class="input-group-append">
									<span class="input-group-text"><i class="fas fa-key"></i></span>
								</div>
								<input type="password" name="password" class="form-control input_pass"  placeholder="password" required/>
							</div>
							<span class="error-text-login"><?php echo $msj ?></span>
							<div class="d-flex justify-content-center mt-3 login_container">
								<button type="submit" name="login" class="btn login_btn">Login</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</body>

</html>