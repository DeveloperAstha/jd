<?php
include 'header.php';
if(!isset($_SESSION['email'])){
	header('location:forget_pwd.php');
}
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
	<div class="veri-form">
	  <h2 class="heading-sign2">Please enter one time password!</h2>
      <form method="post" action="" >
	      <input type="password" name="otp"/><br>
	      <input id="button" type="submit" value="send" name="b1"/>
      </form>
    </div>
    <?php
	if(isset($_POST['b1'])){
	if(checkotp1($_POST['otp'],$_SESSION['email']))
	  {
		?><h5 class="text-success"><?php  
		echo "varification successfull";
		?></h5><?php
		header('location:f_chagepwd.php');
	  }

    else
    	?><h5 class="text-danger"><?php
	  echo "varification failed";
	  ?></h5><?php
    }
    ?>
    </div>
<?php
include 'footer.php';
?>
</body>
</html>