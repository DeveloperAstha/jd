<?php
include 'header.php';
include 'api/functions.php';
$eid=$_GET['emailid'];
$row=fatchcompanybyemailid($eid);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
	<div class=" container company2">
<div class="container p-0">
  <div class="d2">
	<h4 class="p-3"><?php echo $row["dname"];?></h4>
	<form method="post" action="">
		<label>YOUR RATING</label>
        <input type="radio" name="r1" value="1.0" checked />1.0
        <input type="radio" name="r1" value="1.5" />1.5
        <input type="radio" name="r1" value="2.0" />2.0
        <input type="radio" name="r1" value="2.5" />2.5
        <input type="radio" name="r1" value="3.0" />3.0
        <input type="radio" name="r1" value="3.5" />3.5
        <input type="radio" name="r1" value="4.0" />4.0
        <input type="radio" name="r1" value="4.5" />4.5
        <input type="radio" name="r1" value="5.0" />5.0
  </div>
			<input type="text" name="a1" placeholder="Write Review" class="company2input"  /><br/>
			<input type="text" name="a2" placeholder="Name*" class="company2input1" required /><br/>
			<input type="email" name="a3" placeholder="Email Id" class="company2input1" required /><br/>

			<input type="submit" name="b1" class="btn-primary " value="submit" />
		</form>
		<button name="" onclick="goBack()" class="btn-primary " />
			Back</button>

			<script>
			    function goBack() {
			     window.history.back();
			    }
			    </script>
</div>
<?php
if(isset($_POST['b1'])){
$rating=$_POST['r1'];
$review=$_POST['a1'];
$name=$_POST['a2'];
$email=$_POST['a3'];
$cdate=date('Y-m-d');
$did=fatchdealerid($eid);
global $con;
$sql="INSERT INTO review(did,comment,cname,cemailid,cdate) VALUES ($did,'$review','$name','$email','$cdate')";
$str="INSERT INTO rating(did,rdate,rating,remailid)VALUES ($did,'$cdate','$rating','$email')";
//echo $sql;
$num=mysqli_query($con,$sql);
$num1=mysqli_query($con,$str);
//echo $num;
if($num==1 && $num1==1)
	echo "review is send";
else
	echo "review is send";
}
else
{
	echo "";
}
?>
</div>
</body>
</html>