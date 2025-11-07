<?php
function uploadfile($fname,$dfolder){
	//$fname=$file['name'];
	if (file_exists($dfolder."/".$fname))
	 {
    echo "Sorry, file already exists.";
   }
	
	echo $fname;
}
function mergearray($ar1,$ar2){
	$x=count($ar1);
	$y=count($ar2);

	
		for($j=0;$j<$y;$j++){
			if(!in_array($ar2[$j], $ar1)){
				$ar1[$x++]=$ar2[$j];
			}
		}
		return $ar1;
	

}
function storeimages($images,$dealerid){
	global $con;
	$sql="select images from register where dealerid=$dealerid";
	$result=mysqli_query($con,$sql);
	$num=mysqli_num_rows($result);
	if($num>0)
	{
		$data=mysqli_fetch_assoc($result);
		$str=$data['images'];
	}
	$strarray=explode(",", $str);
	var_dump($strarray[1]);
	if($strarray[count($strarray)-1]=="")
		array_pop($strarray);
	print_r($strarray);
	$newarray=explode(",",$images);
	print_r($newarray);
	$finalimg=mergearray($strarray,$newarray);
	$finalarray=implode(",", $finalimg);
	echo $finalarray;
	$sql="update register set images='$finalarray' where dealerid=$dealerid";
	mysqli_query($con,$sql);
}
function insert_category_details($icon,$img,$cname,$tags){
	global $con;
	$sql="INSERT INTO category(cicon,cimage,cname,ctags)VALUES('$icon','$img','$cname','$tags')";
	echo $sql;
	$num=mysqli_query($con,$sql);
	if($num==1)
		return true;
	else
		return false;
}
?>