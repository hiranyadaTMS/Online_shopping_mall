<!--Oshadi-->
<?php

require 'config.php';

?>
<?php
if(isset($_GET['deluser']))
{
    $ID = $_GET['deluser'];

    $sql = "DELETE FROM `offers` WHERE O_ID = '$ID'";

    $result=mysqli_query($con,$sql);

    if($result)
    {
        header('location:./vendor.php');
    }
    else
    {
        echo "Error deleting record";
    }
}

?>