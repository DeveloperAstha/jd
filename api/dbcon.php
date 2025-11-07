<?php

$server="localhost";
$dbuser="root";
$dbpwd="";
$dbname="jd";
$con=mysqli_connect($server,$dbuser,$dbpwd,$dbname);
if(!$con){
	die("error while connection establishment");
}
else{
	//echo "connection has been established";
}


?>