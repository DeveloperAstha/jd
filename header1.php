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
	<header>
		<div class=" container edit pt-3">
		  <div class="row">
			<object class="col-md-2" data="img/logo.svg" ></object>
			<h3 ><a href="">WELCOME</a></h3>
			<h5 class="name-header1"><?php echo $_SESSION['uname'];?></h5>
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
</body>
</html>
