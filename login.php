<?Php 
//session_start();
//include 'checksession.php';
include 'header.php';
include 'api/functions.php'; 
?>
<!DOCTYPE HTML>
<html> 
<head> 
	<title>log-In</title>
	<link rel="stylesheet" type="text/css" href="css/style1.css"> 
</head> 
<body id="body-color"> 
	<div class="sign container"> 
	  <div class="login-form">
		<legend class="login-con">LOG-IN HERE</legend> 
		<form method="POST" action="" class=""> 
		  <table class="sign2-tr">
		  	<tr>
		  	  <td>Email :</td>
			  <td><input type="email" name="user" size="40" class="input-box"/></td> 
			</tr>
			<tr>
			  <td>Password :</td>
			  <td><input type="password" name="pass" size="40" class="input-box"/></td>
			</tr><tr>
				<td><a href="forget_pwd.php">Forget Password</a></td>
			  <td><input id="button" type="submit" name="submit" value="Log-In" class="submit-box"/></td>
		    </tr>
		  </table>
		</form> 
	  </div> 	 
	  <?php
		if(isset($_POST['submit']))
		{
			$uemail=$_POST['user'];
			$upwd=$_POST['pass'];
			if(validatelogin($uemail,$upwd))
			{
				$_SESSION["uemail"]=$uemail;
				$_SESSION["uname"]=getnamebyemail($uemail);
				header('location:userprofile.php');
			}
			else
			{
				?><h5 class="text-danger"><?php
				 echo "Login Failed";
				?></h5><?php
			}
		}
		
    ?>
	</div>
	<?php
	include 'footer.php';
	?>
</body> 
</html>