<!--Tharuka-->
<?php

	require 'config.php';

	$fname = $_POST["first_name"];
	$lname = $_POST["last_name"];
	$country = $_POST["country"];
	$email = $_POST["email"];
	$phone = $_POST["phone"];
	$username = $_POST["username"];
	$psw = $_POST["password"];
	
	$sql = "INSERT INTO signup VALUES ('','$fname','$lname','$country','$email','$phone','$username','$psw')";
	
	if($con->query($sql))
	{
		echo "Insert Successful";
	}
	else
	{
		echo "Error".$con->error;
	}
	
	$con->close();
?>