<!--Senudi-->
<?php
require 'config.php';
if(isset($_GET['U_delete']))
{
    $ID =$_GET['U_delete'];

    $sql="DELETE from `signup` WHERE U_ID='$ID'";
    $result=mysqli_query($con,$sql);
    if($result)
    {
        header('location:./Admin account.php');
    }
    else
    {
        echo "error";
    }


}
?>