<!--Senudi-->
<?php

include 'config.php';

?>

<?php

include './header.php';

?>
<link rel="stylesheet" href ="CSS/viewfeedback.css">

<section class = "feed" >
    <h1>Feedback</h1>
<table class = "view" border="5">
    <tr>
        <th>Feedback ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>E-mail</th>
        <th>Tel No</th>
        <th>Description</th>
    </tr>

    <?php

    $sql = "SELECT * FROM `feedback`";
    $result = mysqli_query($con,$sql);
    
    if($result)
    {
        while($row = mysqli_fetch_assoc($result))
        {
            $id = $row['F_ID'];
            $name = $row['F_name'];
            $gender = $row['F_gender'];
            $email = $row['F_Email'];
            $tel = $row['F_TelNo'];
            $desc = $row['F_Feedback'];

            echo  '<tr>
            <td>'.$id.'</td>
            <td>'.$name.'</td>
            <td>'.$gender.'</td>
            <td>'.$email.'</td>
            <td>'.$tel.'</td>
            <td>'.$desc.'</td>
            <td>   
                <button class="btn1"><a href="feedbackupdate.php?updatedid='.$id.'">Update</a></button>
                <button class="btn2"><a href="feedbackdelete.php?deletedid='.$id.'">Delete</a></button>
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