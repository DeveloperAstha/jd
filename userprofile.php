<?php
session_start();
if(!isset($_SESSION['uemail']))
{
  header('location:login.php');
}
include 'header1.php';
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
  <link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
<div class="container sign">
  <div class="row">
	<h2>user profile</h2>
  </div>
  <div class="row">
    <div class="col-lg-6">
      <ul>
    	<li class="left"><a class="userli" href="editp.php">Edit Profile</a></li>
    	<li class="left"><a class="userli" href="company.php">Update Company Info</a></li>

    	<li class="left"><a class="userli" href="updatedealerprofile.php">Category</a></li>
      
      </ul>
    </div>
    <div class="col-lg-6">
      <ul>
    	<li class="left"><a class="userli" href="view-rating.php">View Rating</a></li>
    	<li class="left"><a class="userli" href="view-comment.php">View Review</a></li>
      <li class="left"><a class="userli" href="view-enquery.php">View enquery</a></li>
    	<li class="left"><a class="userli" href="change_pwd.php">Change Password</a></li>
      </ul>
    </div>
  </div>
</div>
<?php
include 'footer.php';
?>
</body>
</html>