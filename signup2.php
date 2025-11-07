<?php
include 'header.php';
if(!isset($_SESSION['email'])){
	header('location:signup1.php');
}
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
	<title></title>
</head>
<body>
  <div class="container sign">
	<div class="sign2-form">
	  <h2 class="warning">Oops we could not find your information.</p>
	  <h2 class="heading-sign2">Enter your details below to register</h2>
      <form method="post" action="">
        <table class="sign2-tr"><tr>
	        <td><b class="sign2-tb">farm name :</b></td>
	        <td><input type="text" name="fname" class="input-box" required=""></td></tr>
	      <tr>
	        <td><b class="sign2-tb">dealer name :</b></td>
	        <td><input type="text" name="lname" class="input-box" required=""></td></tr>
	      <tr>
	        <td><b class="sign2-tb">mobile num :</b></td>
	        <td><input type="text" name="mobile" class="input-box" required=""></td></tr>
	      <tr>
	        <td><b class="sign2-tb">email id :</b></td>
	        <td><input type="text" name="email" class="input-box" value="<?Php echo $_SESSION['email']; ?>" readonly></td></tr>
	      <tr>
	        <td><b class="sign2-tb">pwd :</b></td>
	        <td><input type="password" name="pwd" class="input-box" required=""></td></tr>
	      <tr>
	        <td colspan="2"><input type="submit" name="b1" class="submit-box"></td></tr>
        </table>
      </form>
    </div>

<?php
if(isset($_POST['b1']))
{
	include 'api/functions.php';
	include 'sendmail.php';
	$name=$_POST['fname']." ".$_POST['lname'];
	$mobile=$_POST['mobile'];
	$email=$_POST['email'];
	$pwd=$_POST['pwd'];
	$otp=genotp();
	if(insert_basic_details($name,$email,$mobile,$pwd,$otp))
	{
		$_SESSION["email"]=$email;
		sendmail($email,$otp);
		header('location:verification.php');
	}
	else{
		?><h5 class="text-danger"><?php
		echo "record can not be inserted";
		?></h5><?php
	}



$pwd = $_POST['pwd'];
	if(empty($pwd)){
	$error = "Password can not be empty";
	}
	elseif(strlen($pwd)<8 || strlen($pwd)>12){
	$error = "password must contain 8 characters";
	}
	elseif (specialchar($pwd) && upperchar($pwd) && numchar($pwd)) {
	$error = "Your Password is strong";
	}
	elseif(upperchar($pwd) && numchar($pwd) || specialchar($pwd) && upperchar($pwd) || specialchar($pwd) && numchar($pwd)){
		$error = "Your Password is Good ";
	}
	elseif(upperchar($pwd) || numchar($pwd) || specialchar($pwd)){
	$error = "your password is OK";
	}

	elseif(!(specialchar($pwd) && upperchar($pwd) && numchar($pwd) )){
	$error = "Your Password is Weak";
	}

	$pwd = $_POST['pwd'];
    if(empty($pwd)){
	$error = "Password can not be empty";
	}
	elseif(strlen($pwd)<8 || strlen($pwd)>12){
	$error = "password must contain 8 characters";
	}
	elseif (specialchar($pwd) && upperchar($pwd) && numchar($pwd)) {
	$error = "Your Password is strong";
	}
	elseif(upperchar($pwd) && numchar($pwd) || specialchar($pwd) && upperchar($pwd) || specialchar($pwd) && numchar($pwd)){
				$error = "Your Password is Good ";
	}
	elseif(upperchar($pwd) || numchar($pwd) || specialchar($pwd)){
				$error = "your password is OK";
	}

	elseif(!(specialchar($pwd) && upperchar($pwd) && numchar($pwd) )){
	$error = "Your Password is Weak";
			}
}

else
{
	echo "";
}

?>
</div>
<?php
include 'footer.php';
?>
</body>
</html>