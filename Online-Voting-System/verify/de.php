<?php
include '../admin/config.php';
session_start();
if(!isset($_SESSION['de_user'])){
    header("location:login_de.php");
}
if (isset($_POST['add_vote'])) {
	$name = $_POST['name'];
	$user_id = $_POST['user_id'];
    // Retrieve the current count
    $query = "SELECT * FROM candidates WHERE name='$name'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $currentCount = $row['count_votes'];
    // Increment the count
    $newCount = $currentCount + 1;
    // Update the database
    $query_update = "UPDATE candidates SET count_votes = $newCount  WHERE name='$name'";
    $result_update =  mysqli_query($conn, $query_update);
	if ($result_update) {
        $sql3 = "UPDATE votes SET is_vote = '2' WHERE user_id='$user_id'";
        $result3 = mysqli_query($conn, $sql3);
        if ($result3) {
		    header("Location: de.php");
        }else{
            echo "<script>alert('$user_id')</script>"; 
        }
	} else {
		echo "<script>alert('$user_id')</script>";
	}
}

// Check the connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

// Function to decrypt data using recipient's private key
function decryptData($encryptedData, $privateKey, $passphrase)
{
    $privateKey = openssl_pkey_get_private($privateKey, $passphrase);
    $decryptedData = '';
    openssl_private_decrypt($encryptedData, $decryptedData, $privateKey);
    return $decryptedData;
}

// Retrieve the recipient's private key
$recipientPrivateKey = '-----BEGIN RSA PRIVATE KEY-----
MIICWgIBAAKBgFOokcAGjgrRq0OaZkcHoLfQV0rI/KDeUF6SjreJ+v7qsy6rmytG
zY+pCLg7Kf6UQBs+v01nfy5u7j5R04M2VvZhwyIIbthfGEl9mahefriY92H3mdtv
fhcYmEneRipntUGLBB3g1Ii4OapBXqRMPpKackp9btos+7BMlR2LPZgbAgMBAAEC
gYBADcqC78HkMMNkAJ0c948sDn43yYn8lhuNPcO+bgxbEFLfgg9N5GlR/MerX8l4
ngQzmCibWIo9gDw0RSygw4NzQsYnFhMOoyhTsXa6fh+0aIa/emDVaffyIL9w7Stc
Mwqb69AoldvO5M/ccuMIhJJfIRLmjkboDlZNAofmKyf70QJBAKO0Pl8wZqFm+SWX
XEUdr57/FlJohrPdqWzl5h2zY8Y+mASG41uuHdvsn6v8h24GVW21/zDG/GBNeSuq
OtuSMbkCQQCC0yyYKFB/OidCtQLj1dd5HqKQGwrlgUbWfL8fB9Ac4CAfjRFEc/Ry
M46NKXIa0ZQI3XUSUKU68Uk9mEebxFJzAkB/v93YnMXKeLg/LKI10ZfGhRwfTTCp
Vnar47CzRtW61Af/qF/uoK7ue/aS2Wu6Ybjy987gerhiUrMXby2lQa4JAkAJ8OoO
leGoCU86bm7NyU4aUg2gTa3CStSLL+eGAB38U7udKicJwJXup6RJbcDR8OMC2XEv
9xjXJcae+5dVatGpAkBc2O4InHirEE0VOesO7miGl5E9IskTR1Sjur8I2kuq9e/t
W+SSTZ+ZQHp/hES8ULIVGkpkXm/9Mkgje9joeA7M
-----END RSA PRIVATE KEY-----';

$passphrase = "zaxscdvf"; // Passphrase used for decrypting private key
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.gif">
    <link rel="stylesheet" href="ed.css">
    <title>ed</title>
</head>
<body>
    <div class="containe">
        <ul>
        <h2>list users</h2>
            <li>
                <div class="item">
                    <p style="width: 8%;">Id</p>
                    <p>Id voter</p>
                    <p>Result vote</p>
                    <p style="width: 11%;">Accept</p>
                </div>
            </li>
        <?php 
            $sql = "SELECT * FROM votes WHERE is_vote ='1'";
            $result =  mysqli_query($conn , $sql);
            while($row = mysqli_fetch_assoc($result)){
                $encryptedVote = base64_decode($row["encrypted_vote"]);
                $decryptedVote = decryptData($encryptedVote, $recipientPrivateKey, $passphrase);
            ?>
            <li>
                <div class="item">
                    <p style="width: 8%;">
                    <?php echo $row['id'] ?></p>
                    <p><?php echo $row['user_id'] ?></p>
                    <p><?php echo $decryptedVote ?></p>
                    <button onclick="add_vote('<?php echo trim($decryptedVote)?>','<?php echo $row['user_id']?>')">Add Vote</button>
                </div>
            </li>
            <?php
                }
                ?>
        </ul>
    <form action="de.php" method="POST" hidden>
        <input type="text" id="name" name="name">
        <input type="text" id="user_id" name="user_id">
        <button id="add_vote" name="add_vote"></button>
    </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js" ></script>
    <script type="text/javascript">
        function add_vote(input,user_id){
            document.querySelector("#name").value=input;
            document.querySelector("#user_id").value=user_id;
            document.querySelector("#add_vote").click();
        }
	</script>
</body>
</html>