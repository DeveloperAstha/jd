<?php
include 'header.php';
include 'api/functions.php';

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
<div class="container sign">
  <div class="sign-form">
    <form method="post" action="">
	  <table style="margin: 0px auto;"><tr>
		<td><b>email:</b></td>
	    <td><input type="email" name="e1" class="input-box"/></td>
	    </tr><tr>
	    <td colspan="2"><input type="submit" name="b1" value="submit"/></td>
      </tr></table>
    </form>
  </div>
<?php
if(isset($_POST['b1'])){
	$email=$_POST['e1'];
    global $con;
    $_SESSION['email']=$email;
	$sql="select * from register where emailid='$email'";
	$query=mysqli_query($con,$sql);
	if (mysqli_num_rows ($query)==1){
		$otp=genotp();
		$sql="UPDATE register SET otp='$otp' WHERE emailid='$email'"; 
		$result=mysqli_query($con,$sql);
		if($result==1){
		include 'sendmail.php';
		sendmail($email,$otp);
		header('location:varification1.php');
	}
	}
	else{
		?><h5 class="text-danger"><?php
		echo "no user exist onthis emailid";
		?></h5><?php
	}
}


?>
</div>
</body>
</html>