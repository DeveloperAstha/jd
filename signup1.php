<?php
include 'header.php';
?>
<!doctype html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>

<div class="container sign">
	<div class="sign-form">
<h2>Sign Up below. It's absolutely FREE!</h2>

<p>Enter your email id below</p>
<form method="post" action="">
<input type="email" name="uemail" placeholder="abc@gmail.com" class="input-box" required=""><br/>
<input type="submit"  name="b1" class="submit-box">
</form>
</div>

<?php
include 'api/functions.php';
if(isset($_POST['b1']))
{
	$email=$_POST['uemail'];
	$_SESSION['email']=$email;
	if(emailexist($email))
	{
		header('location:user_exist.php');
	}
	else

		header('location:signup2.php');
}
?>
</div>
<?php
include 'footer.php';
?>
</body>
</html>