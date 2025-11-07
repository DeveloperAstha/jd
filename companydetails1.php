<?php
include 'api/functions.php';
include 'header.php';
$eid=$_GET['companyid'];
$row=fatchcompanybyemailid($eid);
$catdata=fatchcategory($row['cname']);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/style1.css">
</head>
<body>
  <div class="container p-0">
   <!-- header image start-->
	<div class="img-details">

    <button onclick="goBack()" class="btn-primary back">back</button>
    <script>
    function goBack() {
     window.history.back();
    }
    </script>
    
    <img src="img/category/<?php echo $catdata['cimg'];?>" width="100%" height="430px">
   </div>
	<div class="container opacity"></div>
	<div class="com_de">
	  <h1 class="p"><?php echo $row["dname"];?></h1>


	  <p class="p"><a href="companydetails2.php?emailid=<?php echo $eid;?>"><button><?php echo fetchrating($eid);?></button><?php showrating(fetchrating($eid));?></a></p>


	  <p class="p"><?php echo $row["daddress"];?></p>


	  <h5 class="p"><span class="fas fa-phone-volume"></span> <?php echo $row["contact1"];?>,<?php echo $row["contact1"];?></h5>


     <p class="p"><b>Visit :</b> <?php echo $row["website"];?></p>
   </div>
   <!-- header image end-->
   <div class="row com-m">
   	<!-----display photos section start-->
     <div class="col-lg-4 bg-light">
      <h5 class="com-view pl-2">Photos -></h5>
   	<?php
   		global $con;
   		$sql="SELECT images FROM register where emailid='$eid'";
   		$result=mysqli_query($con,$sql);
   		$data=mysqli_fetch_assoc($result);
   			$imgnames=$data['images'];
            $img=explode(",",$imgnames);
            //print_r($img);
            for($i=0;$i<count($img)-1;$i++){
	        echo "<a href=\"img\user_img\\$img[$i]\"><span class=\"p-2\"><img src=\"img\user_img\\$img[$i]\" width=\"100px\" height=\"100px\"/></span></a>";
      }		
   	?>
    <div class="border mt-3">
      <h5 class="com-view pl-2">Hours Of Opening</h5>
      <p class="pl-2">9:00 to 5:00</p>
    </div>
    <div class="border mt-3">
      <h5 class="com-view pl-2">Also Listed In</h5>
      <p class="pl-2"><?php echo $row["tags"]; ?></p>    </div>
      </div>
     <!-----display photos section end-->
     <!-----review section start-->
      <div class="col-lg-8">
         <div class="border">
        <h5 class="com-view">View Reviews -></h5>
        <?php
         $did=fatchdealerid($eid);
         $sql="SELECT * FROM review where did=$did";
         $result=mysqli_query($con,$sql);
         if(mysqli_num_rows($result)>0)
         {
           while($row=mysqli_fetch_assoc($result))
         { 
           echo "<div class=\"com-h\">";
            echo  "<h5 class=\"view-col\">".$row['cname']."</h5>";
             echo  "<p>(".$row['cdate'].")</p>";
            echo  "<p> ->".$row['comment']."</p>";
           echo "</div>";
         }   
         }
        ?>
         </div>
         <div class="border">
            <h5 class="com-view">Write Review -></h5>
            <form method="post" action="">
               <div class="com-h1">
             <input type="text" name="a1" placeholder="Write Review" class="company2input"/><br/>
             <input type="text" name="a2" placeholder="Name*" class="company2input1" require><br/>
             <input type="email" name="a3" placeholder="Email Id" class="company2input1" require><br/>
            
             <input type="submit" name="b1" value="submit" class="submit-box">
          </div>
            </form>
             <?php
               if(isset($_POST['b1'])){
               $review=$_POST['a1'];
               $name=$_POST['a2'];
               $email=$_POST['a3'];
               $cdate=date('Y-m-d');
               $did=fatchdealerid($eid);
               global $con;
               $sql="INSERT INTO review(did,comment,cname,cemailid,cdate) VALUES ($did,'$review','$name','$email','$cdate')";
               $num=mysqli_query($con,$sql);
               if($num==1)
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
   	
      <!-----review section end-->
      <!--rating section strat-->
      <div class="border pl-3">
            <h5 class="com-view">View Rating -></h5>
            <?php
            $n=5;
            while($n>0){
            ?>
            <div class="red-border"style=" width:500px;height: 30px;margin-bottom: 3px;">
              <?php 
              $did=getdealeridbyemailid($eid);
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
              <div style="display:inline-block;width:<?php echo $per;?>%;    height: 20px;line-height: 1;" class="progress-bar progress-bar-striped"><?php echo $rating ." : ".$total;?></div>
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
       </div>
   </div>
</div>
<?php
include 'footer.php';
?>
</body>
</html>