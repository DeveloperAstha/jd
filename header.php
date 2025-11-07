<?php session_start();?>
<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Popper JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>

<link rel="stylesheet" type="text/css" href="css/style.css">
<title></title>
</head>
<body>
	<?php if(!isset($_SESSION['uemail'])) 
	{ ?>
	<header>
	  <div class="row">
		<div class="container edit pt-3">
		  <object class="col-md-2" data="img/logo.svg" ></object>
		  <div class ="col-md-10 wrapper-con">
			<div class="wrapper-con">
			  <a href="default1.php" class="header-con p-2 ">home</a>
			  
			  <a href="login.php" class="header-con p-2">Login</a> / 
			  <a href="signup1.php" class="header-con p-2">Sign up</a>
			</div>
		  </div>
		</div>
	  </div>
	</header>
	<?php
}
else{
	?>
	<header>
		<div class=" container edit pt-3">
		  <div class="row">
			<object class="col-md-2" data="img/logo.svg" ></object>
			<h3 ><a href="userprofile.php">WELCOME</a></h3>
			<h5 class="name-header1"><?php echo $_SESSION['uname'];?>
			</h5>
			<div class ="col-md-10">
			  <div class="wrapper-logout">
			  	<a href="userprofile.php" class="p-2 header-con" >Dealer Home</a>
				<a class="p-2 header-con" href="default1.php" >Home</a>/
				<a class="p-2 header-con" href="logout.php" >Log-out</a>
			  </div>
			</div>
		  </div>
		</div>
	</header>
	<?PHP
}?>
</body>
</html>
