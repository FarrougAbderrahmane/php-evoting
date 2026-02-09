<?php 
session_start();
include_once "config.php";
if(!isset($_SESSION['admin_id'])){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.gif">
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="style.css">    
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Admin || Home </title> 
</head>
<body>
<section class="all">
    <nav>
        <div class="logo-name">
            <div class="logo-image">
                <img src="../assets/images/logo.gif" alt="" >
            </div>
            <span class="logo_name">VOTER</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a style="cursor: pointer;">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Candidates</span>
                </a></li>
                <li><a style="cursor: pointer;" id="open_project">
                    <i class="uil uil-edit"></i>
                    <span class="link-name">Add candidate</span>
                </a></li>
                <li><a href="add_voter/">
                    <i class="uil uil-edit"></i>
                    <span class="link-name">Add voter</span>
                </a></li>
                <li><a href="result/">
                    <i class="uil uil-bars"></i>
                    <span class="link-name">Result</span>
                </a></li>
            </ul>            
            <ul class="logout-mode">
                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
            </li>
            </ul>
        </div>
    </nav>
    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>        
        </div>
        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-tachometer-fast-alt"></i>
                    <span class="text">All Candidates</span>
                </div>
                <div class="boxes">
                <?php
                    $sql = "SELECT * FROM candidates ORDER BY id DESC";
                    $result =  mysqli_query($conn , $sql);
                    while($row = mysqli_fetch_assoc($result)){ 
                        ?>
                    <div class="box box1">
                        <img src="images/<?php echo $row['profile'] ?>" alt="">
                        <span class="text"><?php echo $row['name'] ?></span>
                        <span> All votes : <?php echo $row['count_votes'] ?></span>
                        <button onclick="delete_voter('<?php echo  $row['id']?>')">Delete</button>
                    </div>
              <?php } ?>
                </div>
            </div>
        </div>
    </section>
</section>
<div class="project" style="height: 320px;">
    <div class="wrapper">
    <section class="post">
        <span id="close_project"><p>x</p> </span>
        <header>New Candidate</header>
        <form action="" id="form_project" action="index.php" method="post" enctype="multipart/form-data">
        <textarea class="name" placeholder="The name of  candidate" spellcheck="false" name="name"></textarea>
        <input type="file" name="image" style="margin-bottom: 10px;">
        <button class="post_project" name="post_project">Create</button>
        </form>
    </section>
    </div>
</div>

<script src="scripts.js"></script>
</body>
</html>