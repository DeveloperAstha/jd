<?php 
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}

include 'api/functions.php';
include 'header1.php';

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
<div class="container bg-light">
	<h1>update category</h1>
	<form method="post" action="">
		<div class="row">
			<div class="col-lg-6">
		Choose category: <br/><select name="cat">
			<?php
			$cats=getallcategory();
			for($i=0;$i<count($cats);$i++){
			echo "<option class=\"bg-secondary text-light\"  value=\"$cats[$i]\">$cats[$i]</option>";	
			}
			?>
		</select>
		</div>
		<div class="col-lg-6">
		Choose Tags:
		<?php
			$alltag=getalldistincttags(); ?>
			<table><tr>
			<?php
			for($i=0;$i<count($alltag);$i++){
				echo "<th><input type=\"checkbox\" name=\"tag[]\"value=\"$alltag[$i]\"> $alltag[$i]</th>";
				if($i%2==0){
					echo "</tr>";
				}
			}	
		?>
		</table>
		<input type="submit" class="submit-box"  name="b1" value="submit">
	</div>
</div>
	</form>
<?php 
if(isset($_POST['b1'])){
$tags=$_POST['tag'];
$tags=implode(",",$tags);
//echo $tags;
$cat=$_POST['cat'];
$uemail=$_SESSION["uemail"];
	global $con;
	$sql="UPDATE register set cname='$cat',tags='$tags' where emailid='$uemail'";
	//echo $sql;
	$num=mysqli_query($con,$sql);
	if($num==1){
		?><h5 class="text-success"><?php
		echo "record inserted";
	
		?></h5><?php
	}
	else 
	{
		?><h5 class="text-danger"><?php
		echo "record is not inserted";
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