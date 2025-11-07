<?php 
session_start();
if(!isset($_SESSION['uemail']))
{
	header('location:userprofile.php');
}
include 'header1.php';
include 'api/functions.php';
$uemail=$_SESSION["uemail"];
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
<div class="container border pl-3">
  <button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script><br/>

  <h5 class="com-view">View Rating -></h5>
  <?php
    $n=5;
    while($n>0){
  ?>
  <div class="red-border"style=" width:500px;height: 30px;margin-bottom: 3px;">
  <?php 
    $did=fatchdealerid1($uemail);
    $total=gettotalrating($did);
    $rating=getratingcount($did,$n);
    if($total==0){
      $per=0;
    }
    else{
      $per=($rating/$total)*99.5;
    }
    ?><p style="line-height: 10px;display: inline-block;"><?php echo $n;?>:</p> 
    <div style="float:right;width:95%;">
      <div style="display:inline-block;width:<?php echo $per;?>%;    height: 20px;line-height: 1;" class="progress-bar progress-bar-striped"><?php echo $rating ." : ".$total;?>
      </div>
      <?php if($total==0) echo "not rated yet";?>
    </div>
  </div>
  <?php
  $n--;
  }
  echo "";

  ?>

</div>
<!--rating section end-->
</body>
</html>