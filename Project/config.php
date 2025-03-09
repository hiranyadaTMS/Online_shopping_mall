<!--Tharuka-->
<?php

$con = new mysqli("localhost","root","","Project");

if($con->connect_error)
{
	die("Connection Failed!".$con->connect_error); 
} 
?>