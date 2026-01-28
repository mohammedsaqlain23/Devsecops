<?php
error_reporting(E_ALL);

 $con = mysqli_connect("localhost","root","","hrms_mmp");


 if(mysqli_connect_errno())
 {
	 echo "Failed to connect to MySQL: " . mysqli_connect_error();
 }

?>
