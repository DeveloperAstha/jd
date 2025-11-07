<?php
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}
include 'header1.php';
include 'api/functions.php';
$data=getpdetailbyemail($_SESSION['uemail']);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
	<div class="container">
		<button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script>

	<div class=" sign">
	<div class="sign2-form">
		<h3>Update Company Info</h3>
    <form method="post" action="" enctype="multipart/form-data">
	<table class="sign2-tr"><tr>
	<td><b class="sign2-tb">Website :</b></td><td><input type="text" name="c1" class="input-box"/></td>
    </tr><tr>
	<td><b class="sign2-tb">Quickinfo :</b></td><td><input type="text" name="c2" class="input-box"/></td>
	</tr><tr>
	<td><b class="sign2-tb">Yestablished :</b></td><td><input type="number" name="c3" class="input-box"/></td>
	</tr><tr>
	<td><b class="sign2-tb">Images :</b></td><td><input type="file" name="f1[]" multiple class="input-box"/></td>
	</tr><tr>
	<td><b class="sign2-tb">Mode of payment :</b></td><td><input type="text" name="c4" class="input-box"/></td>
	</tr><tr>
	<td colspan="2"><input type="submit" name="b1" class="submit-box"/></td>
	</tr>
	</table>
    </form>
</div>

<?php
if(isset($_POST['b1']))
{
	include 'api/adminfunction.php';
	$str="";
	$uemail=$_SESSION["uemail"];
	$dealerid=fatchdealerid1($uemail); 
	for($i=0;$i<count($_FILES['f1']['name']);$i++)
	{

		
	    uploadfile($_FILES['f1']['name'][$i],"img/user_img/");
		$sname=$_FILES['f1']['tmp_name'][$i];
		$dname="img/user_img/".$dealerid.$_FILES['f1']['name'][$i];
	$str=$str.$dealerid.$_FILES['f1']['name'][$i].",";	
		if (move_uploaded_file($sname, $dname)) {
			?><h5 class="text-warning"><?php
		        echo "The file has been uploaded.";
		        ?></h5><?php
		    } 
		else{
			?><h5 class="text-warning"><?php
		        echo "Sorry, there was an error uploading your file.";
		        ?></h5><?php
		    } 
	}
	storeimages($str,$dealerid);
	
	$website=$_POST['c1']==""?0:$_POST['c1'];
	$quick=$_POST['c2'];
	$establish=$_POST['c3'];
	$mod=$_POST['c4'];

	global $con;

    $sql="update register set website='$website',quickinfo='$quick',yestablished=$establish,modeofpayment='$mod', images='$str' where emailid='$uemail'";
    //echo $sql;
   $result=mysqli_query($con,$sql);
   
?><h5 class="text-warning"><?php
    echo "data inserted";
?></h5><?php
}
else
{
echo "";
}
?>
</div>
</div>
<?php
include 'footer.php';
?>
</body>
</html>