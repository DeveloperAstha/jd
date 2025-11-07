<?php
include 'dbcon.php';
function gettagslist($cid){
			global $con;
			$sql="SELECT ctags from category where cname='$cid'";
			$result=mysqli_query($con,$sql);
			$data=mysqli_fetch_assoc($result);
			
			if(mysqli_num_rows($result)!=0)
				$tagnames=$data['ctags'];
            else $tagnames="";
           return $tagnames;
}
function getratingcount($id,$x){
	global $con;
	
	$y=$x+0.5;
	
	$sql="select count(*) as crating FROM rating where did=$id and (rating =$x or rating=$y)";
	//echo "<br><br><br>$sql</br>";
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
	return $data['crating'] ;

}

function gettotalrating($id){
	global $con;
	$sql="select count(*) as crating FROM rating where did=$id";
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
	return $data['crating'];

}
function showrating($x){
	$y=$x-floor($x);

	for($i=1;$i<=$x;$i++)
		echo '<span class="fas fa-star"></span>';
	if($y>=.5){
		echo '<span class="fas fa-star-half-alt"></span> ';
		$i++;
	}
	for(;$i<=5;$i++)
		echo '<span class="far fa-star"></span>';
	
}

function fatchdealerid($eid){
	global $con;
	$sql="SELECT dealerid FROM register where emailid='$eid'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   	while($row=mysqli_fetch_assoc($result))
	   { 
	   	return $row['dealerid'];
	   }   
   }

}
function fatchdealerid1($uemail){
	global $con;
	$sql="SELECT dealerid FROM register where emailid='$uemail'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   	while($row=mysqli_fetch_assoc($result))
	   { 
	   	return $row['dealerid'];
	   }   
   }

}
function fetchrating($eid){
	global $con;
	$did=fatchdealerid($eid);
	$sql="SELECT avg(rating) as r1 FROM rating where did='$did'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   	while($row=mysqli_fetch_assoc($result))
	   { 
	   	$x= $row['r1'];
	   	if($x-floor($x)>0.5)
	   		$x=floor($x)+0.5;
	   	else 
	   		$x=floor($x);
	   	return $x;
	   }   
   }

}


function fatchcategorywisecompany($eid){
	global $con;
	$sql="SELECT * FROM register where cname='$eid'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   
   return $result;    
   }
   else
   {
	   echo 'No record Found';
   }
}
function getdealeridbyemailid($eid){
	global $con;
	$sql="SELECT dealerid FROM register where emailid='$eid'";

$result=mysqli_query($con,$sql);
$data=mysqli_fetch_assoc($result);
return $data['dealerid'];
}


function fatchcompanybyemailid($email){
	global $con;
	$sql="SELECT * FROM register where emailid='$email'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   $data=mysqli_fetch_assoc($result);
   return $data;    
   }
   else
   {
	  // echo 'No record Found';
   }
}


function fatchcategory($cid){
	global $con;
	$sql="SELECT * FROM category where cname='$cid'";

$result=mysqli_query($con,$sql);
   if(mysqli_num_rows($result)>0)
   {
   	while($row=mysqli_fetch_assoc($result))
	   { 
	   	return $row;
	   }   
   }
   else
   {
	   //echo 'No record Found';
   }
}
function emailexist($email){
	global $con;
	$sql="select * from register where emailid='$email'";
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	//echo $sql;
	if($num>0)
		return true;
	else 
		return false;


}

function insert_basic_details($name,$email,$mobile,$pwd,$otp){
	global $con;
	$sql="insert into register(dname,emailid,contact1,dpassword,otp,varifiedstatus)values('$name','$email','$mobile','$pwd',$otp,'pending')";
	//echo $sql;
	$num=mysqli_query($con,$sql);
	if($num==1)
		return true;
	else 
		return false;
}
function genotp(){
	$x=rand(1000,9999);
	return $x;
}
function validatelogin($uemail,$upwd){
	global $con;
	$sql="select * from register where emailid='$uemail' and dpassword='$upwd' and varifiedstatus='verified'";
	//echo $sql;
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	if($num==1)
		return true;
	else 
		return false;
}
function getnamebyemail($email)
{
	global $con;
	$sql="select dname from register where emailid='$email'";
	echo $sql;
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
		return $data['dname'];
}

function checkotp($otp,$uemail){
	global $con;
	$sql="select * from register where emailid='$uemail' and otp=$otp and varifiedstatus='pending'";
	//echo $sql;
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	if($num>=1){
		$sql="update register set varifiedstatus='verified' where emailid='$uemail'";
		mysqli_query($con,$sql);
		return true;
	}
	else 
		return false;
}
function checkotp1($otp,$uemail){
	global $con;
	$sql="select * from register where emailid='$uemail' and otp=$otp and varifiedstatus='verified'";
	//echo $sql;
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	if($num>=1){
		$sql="update register set varifiedstatus='verified' where emailid='$uemail'";
		mysqli_query($con,$sql);
		return true;
	}
	else 
		return false;
}


function getpdetailbyemail($email)
{
	global $con;
	$sql="select * from register where emailid='$email'";
	//echo $sql;
	$result=mysqli_query($con,$sql);
	$data=mysqli_fetch_assoc($result);
		return $data;
}
/*
*admin category
*/
function getalltags(){
	global $con;

	$sql="select ctags from category";
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	
	for($i=0;$i<$num;$i++){
		$data=mysqli_fetch_assoc($result);
		$tags[$i]=$data['ctags'];
	}
	
		return $tags;


}
function getalldistincttags(){
$ans=getalltags();
//print_r($ans);
$k=0;

for($i=0;$i<count($ans);$i++){
	$temp1=explode(",",$ans[$i]);
	//print_r($temp1);
	for($j=0;$j<count($temp1);$j++){
		if($k==0){$result[0]=$temp1[0];
			$k++;}
		else{
		if(!in_array($temp1[$j],$result)){

			$result[$k]=$temp1[$j];
			$k++;
		}
	}
	}
}
return $result;
}
function getallcategory(){
	global $con;

	$sql="select  cname from category";
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);

	for($i=0;$i<$num;$i++){
		$data=mysqli_fetch_assoc($result);
		$cats[$i]=$data['cname'];
	}
	
		return $cats;


}
// password validation
function specialchar($value){
			if(preg_match("/[*@#$^]/", $value)){
				return true; 
			}
			else{
				return false;
			}
		}

		function upperchar($value){
			if(preg_match("/[A-Z]/", $value)){
				return true;
			}
			else{
				return false;
			}
		}

		function numchar($value){
			if(preg_match("/[0-9]/", $value)){
				return true;
			}
			else{
				return false;
			}
		}
		
?>