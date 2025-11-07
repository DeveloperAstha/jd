<?php 
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}
include 'header1.php';
include 'api/functions.php';
$uemail=$_SESSION["uemail"];

?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
<!-----review section start-->
<div class="container border">
    <h5 class="com-view">View Reviews -></h5>
    <?php
     $did=fatchdealerid1($uemail);
     $sql="SELECT * FROM review where did=$did";
     $result=mysqli_query($con,$sql);
     if(mysqli_num_rows($result)>0)
     {
       while($row=mysqli_fetch_assoc($result))
     { 
        echo "<div class=\"com-h\">";
        echo  "<h5 class=\"view-col\">".$row['cname']."(".
                  $row['cemailid'] .")"."</h5>";
        echo  "<p>(".$row['cdate'].")</p>";
        echo  "<p> ->".$row['comment']."</p>";
        echo "</div>";
     }   
     }
    ?>
    <button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script>

   </div>
</body>
</html>