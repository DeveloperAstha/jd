<?php
include 'header.php';
include 'api/functions.php';
$cid=$_GET['id'];
$catdata=fatchcategory($cid);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.7.0/css/all.css' integrity='sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ' crossorigin='anonymous'>
  <link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
	<div class="container p-0 color">
	  <?php
      include 'api/dbcon.php';
      //$id=$_GET['id'];
      $result=fatchcategorywisecompany($cid);
      if($result!=null){
      if (mysqli_num_rows($result) > 0)
      {
    ?>


     <div class="img-details">
      
       <button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script> 
          <img src="img/category/<?php echo $catdata['cimg'];?>" width="100%"/>
     
    </div>
     <div class="row">
        <div class="col-lg-12 style="background:#cccccc;">
 <?php
          while($row = mysqli_fetch_assoc($result)) 
          {         
        ?>

    <div class="row">   
      
      <div class= "col-lg-12 clearfix def-tain index">
        <?php $eid= $row["emailid"]; ?>
          <div class="row" style="width:100%;height:200px;">
            <a href="companydetails1.php?companyid=<?php echo $row["emailid"]; ?>" class="adetails" style="display: contents;">
          	  <div class=""style="width:100%;height: 200px;">
                <img class="float-left col-lg-3 p-0 index-img" width="100px" height="200px" src="img/user_img/<?php echo trim($row["profilepic"],",");?>" alt="Card image"/>

                <div class="card-body float-left col-lg-6 pt-0">
          	      <?php
          	        echo "<h5 class=\"head-in\">". $row["dname"]. "</h5>";
          	      ?>
			            <p class="dealer-d mb-1"><?php
                   showrating(fetchrating($eid));?></p>
                  <p class="dealer-d mb-1"><?php echo $row["contact1"];?> </p>
                  <p class="dealer-d mb-1"><?php echo $row["emailid"];?> </p>
                  <p class="dealer-d mb-1"><?php echo $row["daddress"];?> </p>
      	          <p class="dealer-d"><?php echo $row["quickinfo"];?> </p>
          	           
                </div>
                </a>
                <div class="en-div float-left col-lg-3 ">
          	        <a href="enquiry.php?companyid=<?php echo $row["emailid"]; ?>" class="btn btn-success">ENQUIRY</a>
                </div>
                </div>
            
          </div>
      </div>
      </div>
    <?php
          }

echo "</div></div>";
          }
          else{
          echo "hello";
          }}
        ?>
  </div>
  <?php
  include 'footer.php';
  ?>
</body>
</html>