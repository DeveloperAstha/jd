<?php
include 'header.php';
include 'api/dbcon.php';
include 'api/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>home</title>
  <link rel="stylesheet" type="text/css" href="css/style1.css">

</head>
<body>
          <?php          
          $sql = "SELECT cid,cicon,cname,ctags FROM category";
          $result=mysqli_query($con,$sql);
          if (mysqli_num_rows($result) > 0)
           {
              // output data of each row
          ?>
  <!---carousel start -->
  <div class="container def-sign">
    <div  class="row">
      <div id="demo" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner" >
          <div class="carousel-item active">
            <img src="img/category/auto.jpg" alt="Los Angeles"/>
          </div>
          <div class="carousel-item">
            <img src="img/category/coriur.jpg" alt="Chicago"/>
          </div>
          <div class="carousel-item">
            <img src="img/category/doctor.jpg" alt="New York" />
          </div>
        </div>  
        <a class="carousel-control-prev" href="#demo" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#demo" data-slide="next">
        <span class="carousel-control-next-icon"></span>
        </a>
      </div>
    </div>
  </div>
  <!---carousel end -->
  <!---sidemenu start -->
      <div class="def-menu col-lg-3">

        <ul class="def-ul">
          <?php
          while($row = mysqli_fetch_assoc($result)) 
          {
          $x=$row['cname'];
          echo "<li class=\"def-li\"><a href=\"index.php?id=$x\" class=\"anchor\">".'<span class="'.$row['cicon'].'"></span>'. $row["cname"]. "</a></li>";
          }
            }
            else{
              echo "result 0";
            } 
          ?> 
        </ul>
      </div>
  <!---sidemenu end -->
  <!---card start -->
  <div class="container def-sign">
    <div class="row">
      <div class ="col-lg-3"></div>
      <div class="col-lg-9">
        <div class="row">
      <?php
      //global $con;
            $sql = "SELECT * FROM category LIMIT 4";
          $result=mysqli_query($con,$sql);
          $num=mysqli_num_rows($result);
           while($num>0) 
          {$row = mysqli_fetch_assoc($result);
            $num--;
            ?>
      <div class="card col-lg-6 ">
           
        <div class= "clearfix def-tain">
          <a href="index.php?id=<?php echo $row["cname"];?>">
          <img class="float-right col-lg-6 p-0" src="img/category/<?php echo $row['cimg'];?>" alt="Card image" height="200px" style="object-fit: cover;"/>


            <div class="card-body float-left col-lg-6">
           <?php
          echo "<h5><a href=\"index.php?id=". $row["cname"]."\">". $row["cname"]. "</a></h5>";

          echo "<a href=\"index.php?id=". $row["cname"]."\">";
          //$result=$row["tags"];
          echo "</a>";
          $tag=gettagslist($row["cname"]);

        $tags=explode(",", $tag);
         echo "<ul>
          <li class=\"card-li\">";
          echo $tags[0 ];
         echo "</li><li class=\"card-li\">";
          echo $tags[1 ]; 
          echo "</li><li class=\"card-li\">"; 
          echo $tags[2 ];
           echo "</li></ul>";
           echo "<a href=\"\">Read More</a>";
          ?>
        </a>
          </div>
        </div>
        
      </div>
     <?php
        }
          ?>
        </div>
      </div>
    </div>
  </div>
  <!---card end -->
  <?php
include 'footer.php';
?>
</body>
</html>
