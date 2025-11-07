<?php
include 'header.php';
include 'api/functions.php';
$eid=$_GET['companyid'];
$row=fatchcompanybyemailid($eid);

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
  <div class="container p-0">
    <button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script>
<div class=" sign">
	<div class="sign2-form">
  <form method="post" action="">
	<table class="sign2-tr">
	  <tr>
        <td colspan="2"><label>enquiry page for -><b><?php echo $row["dname"];?></b></label><br/>
        </td>
      </tr>
      <tr>
        <td>Name: </td>
        <td><input type="text" name="n1" class="input-box" required/></td>
      </tr>
      <tr>
        <td>Email: </td>
        <td><input type="email" name="n2" class="input-box" required/></td>
      </tr>
      <tr>
        <td>Massege:</td>
        <td> <textarea rows="4" cols="40" name="n3" required /></textarea></td>
      </tr>
      <tr>
        <td colspan="2"><input type="submit" name="b1" class="submit-box" value="submit"/></td>
      </tr>
    </table>
</form>
</div>
<?php
if(isset($_POST['b1'])){
	$name=$_POST['n1'];
	$email=$_POST['n2'];
	$msg=$_POST['n3'];
	$cdate=date('Y-m-d');
	$eid=$_GET['companyid'];
    global $con;
    $sql="INSERT INTO enquiry(enqdate,sendername,senderemail,senderenquiry,dealername)VALUES('$cdate','$name','$email','$msg','$eid')";
    $result=mysqli_query($con,$sql);
    if($result==1){
      ?><h5 class="text-success"><?php
    	echo "enquiry send";
      ?></h5><?php
    }
    else{
      ?><h5 class="text-danger"><?php
    	echo "enquiry failed";
      ?></h5><?php
    }
    
}
else
echo "";
?>
</div>
</div>
</body>
</html>