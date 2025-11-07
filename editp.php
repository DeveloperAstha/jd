<?php 
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}
include 'header1.php';
include 'api/functions.php';
$data=getpdetailbyemail($_SESSION['uemail']);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
	<div class="container">
		<button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script>

  <div class=" sign">
	<div class="sign2-form">
	  <h3 >Update User Profile</h3>
      <form method="post" action="" enctype="multipart/form-data">	
	    <table class="sign2-tr"><tr>
	        <td><b class="sign2-tb">contact:</b></td>
	        <td><input type="number" name="c1" class="input-box" value="<?php echo $data['contact2']; ?>"/></td>
          </tr><tr>
	        <td><b class="sign2-tb">address:</b></td>
	        <td><input type="text" name="c2" class="input-box" value="<?php echo $data['daddress']; ?>"/></td>
	      </tr><tr>
	        <td><b class="sign2-tb">tags:</b></td>
	        <td><input type="text" name="c3" class="input-box" value="<?php echo $data['tags'];?>"/></td>
	      </tr><tr>
	        <td><b class="sign2-tb">profile:</b></td>
	        <td><input type="file" name="f1" class="input-box"/></td>
	      </tr><tr>
	        <td colspan="2"><input type="submit" name="b1" class="submit-box"/></td>
          </tr>
        </table>      
      </form>
    </div>
<?php
if(isset($_POST['b1']))
{		
	$uemail=$_SESSION["uemail"];
	$contact=$_POST['c1'];
	$address=$_POST['c2'];
	$tags=$_POST['c3'];
    include 'api/adminfunction.php';
	uploadfile($_FILES['f1']['name'],"img/user_img/");
	$_FILES['f1']['name'];
	$sname=$_FILES['f1']['tmp_name'];
	$dname='img/user_img/'.$_FILES['f1']['name'];
	$str=$_FILES['f1']['name'];
		 if (move_uploaded_file($sname, $dname)) {

		 	?><h5 class="text-warning"><?php
		        echo "The image has been uploaded.";
		        ?></h5><?php

		    } else {
		    	
		    	?><h5 class="text-warning"><?php
		        echo "Sorry, Image does not uploaded.";
		        ?></h5><?php
		    } 
	
	//echo $str;
    $sql="update register set contact2='$contact',daddress='$address',tags='$tags',profilepic='$str' where emailid='$uemail'";
    mysqli_query($con,$sql);
    ?><h5 class="text-warning"><?php
    echo "record successfully inserted";
    ?></h5><?php
}
else
{
echo "";
}
?>
</div>
</div>
<?php
include 'footer.php';
?>
</body>
</html>