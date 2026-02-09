<?php
session_start();
// Store the encrypted vote in the databaseif (isset($_SESSION['username'])) {
include 'admin/config.php';
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
}
$msj = '';
// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to encrypt the vote using OpenSSL
function encryptVote($vote, $publicKey)
{
    openssl_public_encrypt($vote, $encryptedVote, $publicKey);
    return base64_encode($encryptedVote);
}

// Sample usage
$vote = '';

// Encrypt the vote
$publicKey = '-----BEGIN PUBLIC KEY-----
MIGeMA0GCSqGSIb3DQEBAQUAA4GMADCBiAKBgFOokcAGjgrRq0OaZkcHoLfQV0rI
/KDeUF6SjreJ+v7qsy6rmytGzY+pCLg7Kf6UQBs+v01nfy5u7j5R04M2VvZhwyII
bthfGEl9mahefriY92H3mdtvfhcYmEneRipntUGLBB3g1Ii4OapBXqRMPpKackp9
btos+7BMlR2LPZgbAgMBAAE=
-----END PUBLIC KEY-----'; 
$encryptedVote = encryptVote($vote, $publicKey);
// Store the encrypted vote in the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = $_SESSION['id_user'];
    $vote = $_POST['vote'];
    $encryptedVote = encryptVote($vote, $publicKey);
    // Prepare and execute the SQL statement to store the vote

	$sqls = "SELECT * FROM votes WHERE is_vote='2' AND user_id='$id_user'";
	$rslt = mysqli_query($conn, $sqls);
    if ($rslt->num_rows > 0) {
            header("Location: vote.php?msj=You have voted before.");
    } else {
        $sql = "INSERT INTO votes (encrypted_vote, user_id) VALUES ('$encryptedVote', '$id_user')";
        $r = mysqli_query($conn, $sql);
        if ($r) {
            header("Location: vote.php?msj=Thank you for voting!");
        } else {
            header("Location: vote.php?msj=You have some problems.");
        }
    }
    // Close the statement and connection
    $conn->close();
} 
if(isset($_GET['msj'])){
    // Display a success message or redirect to a thank-you page
    $msj =  $_GET['msj'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/logo.gif">
    <link rel="stylesheet" href="./assets/css/styles.css">
    <title>Vote System</title>
</head>
<style>
    body{
       background: url(assets/images/ballotviv.jpg) center / cover;
       height: 100vh;
    }
</style>
<body>
    <div class="container">
        <h1>Vote System</h1>

        <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <label for="vote">Vote:</label>
            <ul>
                <?php
                    $sql = "SELECT * FROM candidates ORDER BY id DESC";
                    $result =  mysqli_query($conn , $sql);
                    while($row = mysqli_fetch_assoc($result)){ 
                        ?>
                        <li>
                            <img src="admin/images/<?php echo $row['profile'] ?>" alt="">
                            <p><?php echo $row['name'] ?></p>
                        </li>
                    <?php } ?>
            </ul>
            <input type="text" name="vote" id="vote" readOnly required>
            <input type="submit" value="Submit">
            <p><?php echo $msj; ?></p>
        </form>
    </div>
    <script>
        let vetes = document.querySelectorAll("li"),
            input = document.querySelector("#vote");
        for (let i = 0; i < vetes.length; i++) {
            const vote = vetes[i];
            vote.addEventListener('click',()=>{
                input.value = vote.textContent;
            });
        }
    </script>
</body>
</html>