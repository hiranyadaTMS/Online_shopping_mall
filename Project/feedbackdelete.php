<!--Senudi-->
<?php
require 'config.php';

if(isset($_GET['deletedid']))
{
    $id = $_GET['deletedid'];

    $sql="DELETE FROM `feedback`  WHERE F_ID='$id'";
    
    $result = mysqli_query($con, $sql);

    if($result)
    {
        header('location:./viewfeedback.php');
    }
    else
    {
        echo "Error deleting record: " . mysqli_error($con);
    }

}
?>