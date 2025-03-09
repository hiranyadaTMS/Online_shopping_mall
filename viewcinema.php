<!--Imasha-->
<?php
require 'config.php';
?>
<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/cinema.css">

	<section class="entertain">
        <h1>ENTERTAIN ✨</h1>

        <table class="table"border="5">
            <tr>
                <th>Movie ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Package</th>
                <th>Participants</th>
                <th>Movie Name</th>
                <th>Operations</th>
            </tr>
            <?php
         $sql="SELECT * FROM `bookticket`";
         $result = mysqli_query($con,$sql);

         if($result)
         {
            while($_row = mysqli_fetch_assoc($result))
            {
                $id=$_row['M_ID'];
                $name = $_row['M_name'];
                $username=$_row['U_username'];
                $email = $_row['M_email'];
                $pkg = $_row['M_type'];
                $participant = $_row['M_participants'];
                $movie=$_row['M_movie'];

                echo '<tr>
                <td>'.$id.'</td>
                <td>'.$name.'</td>
                <td>'.$username.'</td>
                <td>'.$email.'</td>
                <td>'.$pkg.'</td>
                <td>'.$participant.'</td>
                <td>'.$movie.'</td>
                <td>
                    <button class="btn1"><a href="movieupdate.php?updatedid='.$id.'">Update</a></button>
                    <button class="btn2"><a href="moviedelete.php?deletedid='.$id.'">Delete</a></button>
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