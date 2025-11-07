<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>

<form method="post" action="" enctype="multipart/form-data">
	<table>
		<tr>
			<td>icon class</td>
			<td><input type="text" name="icon"></td>
		</tr>
		<tr>
			<td>category image</td>
			<td><input type="file" name="img"></td>
		</tr>
		<tr>
			<td>category name</td>
			<td><input type="name" name="cname"></td>
		</tr>
		<tr>
			<td>category tags</td>
			<td><input type="name" name="tags"></td>
		</tr>
		<tr>
			
			<td colspan="2"><input type="submit" name="b1"></td>
		</tr>
	</table>
</form>
<?php
if(isset($_POST['b1']))
{
include 'api/adminfunction.php';
uploadfile($_FILES['img'],"img/category");
$sname=$_FILES['img']['name'];
$dname='img/category/' .$_FILES['img']['name'];
echo $dname;
if(move_uploaded_file($sname,$dname)){
	echo "file has been uploaded.";
	$icon=$_POST['icon'];
	$img=$_FILES['img']['name'];
	$cname=$_POST['cname'];
	$tags=$_POST['tags'];
	if(insert_category_details($icon,$img,$cname,$tags)){
		echo "details successfully added";

	}
	else{
		echo "please try again";
	}
}
else{
	echo "sorry,there was an error uploading your file";
}
}

?>
</body>
</html>