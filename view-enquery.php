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
    <h5 class="com-view">View Enqueries -></h5>
    <?php
    global $con;
     $sql="SELECT * FROM enquiry where dealername='$uemail'";
     //echo $sql;
     $result=mysqli_query($con,$sql);
     //echo $result;
     if($result!=null){
     if(mysqli_num_rows($result)>0)
     {
       while($row=mysqli_fetch_assoc($result))
     { 
        echo "<div class=\"com-h\">";
        echo  "<h5 class=\"view-col\">".$row['sendername']."</h5><span>(".$row['senderemail'].")</span>";
        echo  "<p> ->".$row['enqdate']."</p>";
        echo  "<p> ->".$row['senderenquiry']."</p>";
        echo "</div>";
     }   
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
