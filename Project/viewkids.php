<!--Tharuka-->
<?php

require 'config.php';

?>
<?php
include './header.php';
?>

<link rel="stylesheet" href="CSS/viewkids.css">
<style>
section
{
    height: 400px;
}
</style>	
	
	<section class="entertain">
        <h1>ENTERTAIN ✨</h1>

     <br>
     <table border="5" class="table" >
        <tr>        
        <th>Activity ID</th>
        <th>Name</th>
        <th>Username</th>
        <th>E-mail</th>
        <th>Activity Type</th>
        <th>Participants</th>
        <th>Movie</th>
        <th>Operations</th>
        </tr>

    

<?php
        $sql="SELECT * FROM `bookkids`";

        $result=mysqli_query($con,$sql);

        if($result)
        {
            while($row=mysqli_fetch_assoc($result))
            {
                $ID=$row['K_ID'];
                $name = $row['K_name'];
                $username = $row['U_username'];
                $email = $row['K_email'];
                $pkg = $row['K_type'];
                $participant = $row['K_participants'];
                $timeslot = $row['K_timeslot'];

                echo '<tr>
                <td>'.$ID.'</td>
                <td>'.$name.'</td>
                <td>'.$username.'</td>
                <td>'.$email.'</td>
                <td>'.$pkg.'</td>
                <td>'.$participant.'</td>
                <td>'.$timeslot.'</td>
                <td>
                <button class=btn1><a href ="kidsupdate.php?updateid='.$ID.'">Update</a></button>
                <button class=btn2><a href ="kidsdelete.php?deletedid='.$ID.'">Delete</a></button>
                </td>
                </tr>';
            }
        }
?> 
</table>
    </section>

<?php
include './footer.php';
?>