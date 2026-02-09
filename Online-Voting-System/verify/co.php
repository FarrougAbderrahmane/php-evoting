<?php
include '../admin/config.php';
session_start();
if(!isset($_SESSION['co_user'])){
    header("location:login_co.php");
}
if (isset($_POST['vote'])) {
	$user_id = $_POST['user_id'];
	$sql = "UPDATE votes SET is_vote = '1' WHERE user_id='$user_id'";
	$result = mysqli_query($conn, $sql);
	if ($result) {
		header("Location: co.php");
	} else {
		echo "<script>alert('Oops ! Email or password is incorrect.')</script>";
	}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.gif">
    <link rel="stylesheet" href="co.css">
    <title>co</title>
</head>
<body>
    <div class="containe">
         <div class="lift">
            <h2>List users</h2>
            <ul>
                <li>
                    <div class="item">
                      <p style="width: 8%;">Id</p>
                      <p>Name voter</p>
                      <p>Id voter</p>
                      <p>Date</p>
                      <p style="width: 11%;">Vote</p>
                    </div>
                </li>
            <?php 
                $sql = "SELECT * FROM users";
                $result =  mysqli_query($conn , $sql);
                while($row = mysqli_fetch_assoc($result)){
                ?>
                <li>
                    <div class="item">
                        <p style="width: 8%;">
                        <?php echo $row['id'] ?></p>
                        <p><?php echo $row['name'].' '.$row['last_name'] ?></p>
                        <p><?php echo $row['id_user'] ?></p>
                        <p><?php echo $row['date'] ?></p>
                        <button onclick="is_vote('<?php echo $row['id_user'] ?>')">Accept Vote</button>
                    </div>
                </li>
                <?php
                    }
                    ?>
            </ul>
         </div>
         <div class="right">
            <h2>List votes</h2>
            <ul>
                <li>
                    <div class="item">
                      <p>Name voter</p>
                      <p>Id voter</p>
                      <p style="width: 11%;">Result</p>
                    </div>
                </li>
            <?php 
                $sql = "SELECT * FROM votes WHERE is_vote ='0'";
                $result =  mysqli_query($conn , $sql);
                while($row = mysqli_fetch_assoc($result)){
                    $iduser = $row['user_id'];
                    $sql2 = "SELECT * FROM users WHERE id_user ='$iduser'";
                    $result2 =  mysqli_query($conn , $sql2);
                    $row2 = mysqli_fetch_assoc($result2);
                ?>
                <li>
                    <div class="item">
                        <p><?php echo $row2['name'].' '.$row2['last_name'] ?></p>
                        <p><?php echo $iduser ?></p>
                        <button onclick="convertSetToPDF('<?php echo $row['encrypted_vote']  ?>')">Open</button>
                    </div>
                </li>
                <?php
                    }
                    ?>
            </ul>
         </div>
    </div>
    <form action="co.php" method="POST">
        <input type="text" id="user_id" name="user_id">
        <button id="vote" name="vote"></button>
    </form>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js" ></script>
    <script type="text/javascript">
        function is_vote(input){
            document.querySelector("#user_id").value=input;
            document.querySelector("#vote").click();
        }
        function convertSetToPDF(eve){
            html2pdf().from("<p style='word-wrap: break-word;'>"+eve+"</p>").save();
        }
	</script>
</body>
</html>