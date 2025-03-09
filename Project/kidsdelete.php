<!--Tharuka-->
<?php

require 'config.php';

?>
<?php
if(isset($_GET['deletedid']))
{
    $ID = $_GET['deletedid'];

    $sql = "DELETE FROM `bookkids` WHERE K_ID = '$ID'";

    $result=mysqli_query($con,$sql);

    if($result)
    {
        header('location:./viewkids.php');
    }
    else
    {
        echo "Error deleting record";
    }
}

?>