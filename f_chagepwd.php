 <?php
 include 'header.php';
if(!isset($_SESSION['email']))
{
	header('location:varification1.php');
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
    <div class="sign-form">
    <h1>Change Password</h1>
    <form method="POST" action="">
      <table>
        <tr>
          <td>new password:</td>
          <td><input type="password" size="10" name="newpassword" class="input-box"/></td>
          </tr>
          <tr>
            <td>confirm newpassword:</td>
            <td><input type="password" size="10" name="confirmnewpassword" class="input-box"/></td>
          </tr>
        </table>
        <p><input type="submit" name="submit" value="Update Password" class="submit-box"/></p>
    </form>
  </div>
   	<?php
    if(isset($_POST['submit']))
    { 
   	    $email=$_SESSION["email"];
        $newpassword = $_POST['newpassword'];
        $confirmnewpassword = $_POST['confirmnewpassword'];
        global $con;
        $sql = "SELECT * FROM register WHERE emailid='$email'";
        
	    $result=mysqli_query($con,$sql);
	    $data=mysqli_fetch_assoc($result);
	    //echo $data;
        if(mysqli_num_rows($result)==0)
        {
          ?><h5 class="text-danger"><?php
        echo "The password you entered is not exist";
        ?></h5><?php
        }
        else  if($newpassword==$confirmnewpassword)
        {
        	$str="UPDATE register SET dpassword='$newpassword' where emailid='$email'";
        	$result1=mysqli_query($con,$str);
        	if($result1)
        	{
            ?><h5 class="text-success"><?php
        		echo "Congratulations You have successfully changed your password";
            ?></h5><?php
        	}
       		else
        	{
            ?><h5 class="text-danger"><?php
       			echo "Passwords does not update plz try later";
            ?></h5><?php
       		}
   		}
   		else
   		{
        ?><h5 class="text-danger"><?php
   			echo "new password and confirm password doesn't match";
        ?></h5><?php
   		}
   	}
      ?>
    </div>
</body>
</html>