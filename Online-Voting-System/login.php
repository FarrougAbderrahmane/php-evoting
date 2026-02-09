<?php
include 'admin/config.php';
session_start();
if (isset($_POST['loginBtn'])) {
	$email = $_POST['email'];
	$password = $_POST['password'];
	$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
	$result = mysqli_query($conn, $sql);
	if ($result->num_rows > 0) {
		$row = mysqli_fetch_assoc($result);
		$_SESSION['id_user'] = $row['id_user'];
		header("Location: vote.php");
	} else {
		echo "<script>alert('Oops ! Email or password is incorrect.')</script>";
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
		<title>Voting</title>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
		<link rel="stylesheet" href="./assets/css/login.css">
	</head>
<style>
    body{
       background: url(assets/images/ballotviv.jpg) center / cover;
       height: 100vh;
    }
</style>
	<body>
		<div class="container h-100">
			<div class="d-flex justify-content-center h-100">
				<div class="user_card">
					<div class="d-flex justify-content-center">
						<div class="brand_logo_container">
							<img src="assets/images/logo.gif" class="brand_logo" alt="Logo">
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
							
							<div class="d-flex justify-content-center mt-3 login_container">
								<button type="submit" name="loginBtn" class="btn login_btn">Login</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</body>

</html>
