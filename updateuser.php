<!--Imasha-->
<?php

require 'config.php';

$username=$_GET['upuser'];

if(isset($_POST['Update']))
{
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $country = $_POST['country'];
    $email = $_POST['email'];
    $telno = $_POST['phone'];

    $sql = "UPDATE `signup` SET U_fname = '$fname', U_lname = '$lname', U_country = '$country', U_email = '$email', U_tel = '$telno' WHERE U_username = '$username'";

    $result=mysqli_query($con,$sql);
    
    if($result)
    {
      header('location:./useracc.php');
    }
    else
    {
        die(mysqli_error($con));
    }
}

?> 
<!DOCTYPE html>
<html>
    <head><link rel="stylesheet" href="CSS/signupform.css">
    <script src="JS/signup.js"></script></head>
<body>
<style>
    body
    {
        background-image: url("images/home/sign.png");
    }
</style>
<main>
     <section class="signup-form">
            <form action="" method="POST">
                <h2>Update Profile</h2>
                <label>First Name
                    <input type="text" name="first_name" placeholder="First Name" required>
                </label>
                <label>Last Name
                    <input type="text" name="last_name" placeholder="Last Name" required>
                </label>
                <label>Country
                    <input type="text" name="country" placeholder="Country" required>
                </label>
                <lable>E-Mail
                    <input type="email" name="email" placeholder="Email Address" required>
                </lable>
                <label>Phone Number
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                </label>
                <label>Terms and Conditions</label>
                    <input type="checkbox" name="terms" required> 
                <button type="submit" name = "Update">Update</button>
            </form>
        </section>
    </main>
    </body>
    </html>