<!--Tharuka-->
<?php

require 'config.php';

$id=$_GET['updateid'];

if(isset($_POST['Update']))
{
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $pkg = $_POST['pkg'];
    $participant = $_POST['participant'];
    $timeslot = $_POST['timeslot'];

    $sql ="UPDATE `bookkids` SET K_name='$name', U_username='$username', K_email='$email', K_type='$pkg', K_participants='$participant', K_timeslot='$timeslot' WHERE K_ID=$id";
    
    $result=mysqli_query($con,$sql);
    
    if($result)
    {
      header('location:./viewkids.php');
    }
    else
    {
        die(mysqli_error($con));
    }
}
?>
<link rel="stylesheet" href="CSS/kids.css">
<?php
include './header.php';
?>
    <style>
    body
    {
        background-image: url("images/home/form3.jpg");
        background-size: cover;
    }
</style>
    <main>
        <section class="entertain">
            <h1 style="color:white;border:solid white">ENTERTAIN ✨</h1>
            <br>
            <div class="search">
                <input type="text"placeholder="Search...">
            </div>
            
            <form method="POST">
                <label for="name">Name</label>
                <input type="text"name="name"id="name"placeholder="Your Name"required>

                <label for="username">Username</label>
                <input type="text"name="username"id="id"placeholder="Enter Username"required>

                <label for="email">E-mail</label>
                <input type="text"name="email"id="email"placeholder="Enter Your E-mail"required>

                <label for="pkg">Activity Type</label>
                <select id="pkg"name="pkg"required>
                    <option value="Interactive Play Zone">Interactive Play Zone</option>
                    <option value="Creative Arts & Crafts works">Creative Arts & Crafts works</option>
                    <option value="Arcade & Gaming Zone">Arcade & Gaming Zone</option>
                    <option value="Themed Character Meet & Greets">Themed Character Meet & Greets</option>
                </select>

                <label for="participant">Number Of Participants</label>
                <input type="number"id="participant"name="participant"value="5"required>

                <label for="Timeslot">Time Slot</label>
                <select id="Timeslot"name="timeslot"required>
                    <option value="9.30 - 11.30">9.30 - 11.30</option>
                    <option value="11.30 - 1.30">11.30 - 1.30</option>
                    <option value="1.30 - 3.30">1.30 - 3.30</option>
                    <option value="3.30 - 5.30">3.30 - 5.30</option>
                </select>
                <br>
                <br>
                <div class="sub">
                <button type="submit" name = "Update">Update</button>
                </div>
            </form>
        </section>
    </main>
   <?php
   include './footer.php';
   ?>