<!--Senudi-->
<?php
require 'config.php';
if(isset($_GET['V_delete']))
{
    $ID =$_GET['V_delete'];

    $sql="DELETE from `vendor` WHERE V_ID='$ID'";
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