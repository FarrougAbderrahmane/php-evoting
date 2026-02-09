<?php 
session_start();
include_once "../config.php";
if(!isset($_SESSION['admin_id'])){
    header("location:login.php");
}
$query = "SELECT MAX(count_votes) AS max_votes FROM candidates";
$r =  mysqli_query($conn , $query);
$ro = mysqli_fetch_assoc($r);
$max_votes = $ro['max_votes'];
$sqlWin = "SELECT * FROM candidates WHERE count_votes ='$max_votes' ";
$rWin =  mysqli_query($conn , $sqlWin);
$rowWin = mysqli_fetch_assoc($rWin);
$Win = $rowWin['name'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Result Of Vote</title>
    <link rel="shortcut icon" type="image/x-icon" href="../../assets/images/logo.gif">
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 8px;
    }

    th {
      background-color: #f2f2f2;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    
    tr td{
      text-align: center;
    }

    button {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #f39c12;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
  
</head>
<body>
  <h1>The Result Of Vote</h1>
  <table id="myTable">
    <h3>the win is : <?php echo  $rowWin['name']?></h3>
    <thead>
      <tr>
        <th>Profile</th>
        <th>Name</th>
        <th>Id</th>
        <th>Votes</th>
      </tr>
    </thead>
    <tbody>

      <?php
      $sql = "SELECT * FROM candidates ORDER BY count_votes DESC";
      $result =  mysqli_query($conn , $sql);
      // Display the vote counts
      while($row = mysqli_fetch_assoc($result)){ 
          ?>
          <tr>
          <td><img style="width:50px;height: 50px;border-radius:50%;" src="../images/<?php echo $row['profile'] ?>" alt=""></td>
          <td><?php echo  $row['name']?></td>
          <td><?php echo  $row['id_candidate']?></td>
          <td><?php echo  $row['count_votes']?> vote</td>
        </tr>
      <?php } ?>
      <tr>
    </tbody>
  </table>
  <button onclick="generatePDF()">Generate PDF</button><script>
    function generatePDF() {
      const element = document.getElementById('myTable'),
      title = 'The Result Of Vote';
      const opt = {
        margin: 1,
        filename: '<?php echo  $rowWin['name']?>.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
      };

      html2pdf()
        .set(opt)
        .from('<h1>' + title + '</h1><br/><p>the win is : <?php echo  $rowWin['name']?></p><br/>' + element.outerHTML)
        .save();
    }
  </script>
</body>
</html>