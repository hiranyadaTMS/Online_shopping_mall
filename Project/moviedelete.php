<!--Imasha-->
<?php
require 'config.php';

if(isset($_GET['deletedid']))
{
    $id = $_GET['deletedid'];

    $sql="DELETE FROM `bookticket`  WHERE M_ID='$id'";
    
    $result = mysqli_query($con, $sql);

    if($result)
    {
        header('location:./viewcinema.php');
    }
    else
    {
        echo "Error deleting record: " . mysqli_error($con);
    }

}
?>