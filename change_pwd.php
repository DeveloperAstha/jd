 <?php
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}
include 'header1.php';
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
            <td><b>existing password:</b></td>
            <td><input type="password" size="10" name="password" class="input-box"/></td>
          </tr>
          <tr>
            <td><b>new password:</b></td>
            <td><input type="password" size="10" name="newpassword" class="input-box"/></td>
          </tr>
          <tr>
            <td><b>confirm newpassword:</b></td>
            <td><input type="password" size="10" name="confirmnewpassword" class="input-box"/></td>
          </tr>
        </table>
        <p><input type="submit" name="submit" value="Update Password" class="submit-box"/></p>
      </form>
    </div>
   	<?php
    if(isset($_POST['submit']))
    { 
   	    $uemail=$_SESSION["uemail"];
        $password = $_POST['password'];
        $newpassword = $_POST['newpassword'];
        $confirmnewpassword = $_POST['confirmnewpassword'];
        global $con;
        $sql = "SELECT * FROM register WHERE emailid='$uemail' and dpassword='$password'";
        
	    $result=mysqli_query($con,$sql);
	    $data=mysqli_fetch_assoc($result);
	    //echo $data;
        if(mysqli_num_rows($result)==0)
        {
          ?><h5 class="text-warning"><?php
        echo "The password you entered is not exist";
        ?></h5><?php
        }
        else  if($newpassword==$confirmnewpassword)
        {
        	$str="UPDATE register SET dpassword='$newpassword' where emailid='$uemail'";
        	$result1=mysqli_query($con,$str);
        	if($result1)
        	{
            ?><h5 class="text-warning"><?php
        		echo "Congratulations You have successfully changed your password";
            ?></h5><?php
        	}
       		else
        	{
            ?><h5 class="text-warning"><?php
       			echo "Passwords does not update plz try later";
            ?></h5><?php
       		}
   		}
   		else
   		{
        ?><h5 class="text-warning"><?php
   			echo "new password and confirm password doesn't match";
        ?></h5><?php
   		}
   	}
    ?>
  </div>
</body>
</html>