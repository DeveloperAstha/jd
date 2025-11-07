<!DOCTYPE html>
<html>
<head>
	<title></title>
	  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</head>
<body>


<?php


include 'dbcon.php';
$n=5;
while($n>0){
?>
<div style=" width:500px;height: 30px;margin-bottom: 3px;">
	<?php $total=gettotalrating(4);
	$rating=getratingcount(4,$n);
$per=($rating/$total)*100;

?><p style="line-height: 30px;display: inline-block;"><?php echo $n;?>:</p> 
	<div style="display:inline-block;width:<?php echo $per;?>%;    height: 20px;line-height: 1;" class="progress-bar progress-bar-striped"><?php echo $rating ." : ".$total;?></div>

</div>




<?php
$n--;
}
echo "</ul>";













function getratingcount($id,$x){
	global $con;
	$sql="select count(*) as crating FROM rating where did='$id' and rating =$x";
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
	return $data['crating'];

}

function gettotalrating($id){
	global $con;
	$sql="select count(*) as crating FROM rating where did='$id'";
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
	return $data['crating'];

}
?>
</body>
</html>