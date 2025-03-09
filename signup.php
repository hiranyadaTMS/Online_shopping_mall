<!--Tharuka-->
<?php

require 'config.php';

if(isset($_POST['submit']))
{
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $country = $_POST['country'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $psw = $_POST['password'];

    $sql ="INSERT INTO `signup` (U_ID, U_fname, U_lname, U_country, U_email, U_tel, U_username, U_psw) VALUES ('', '$fname', '$lname', '$country', '$email', '$phone', '$username', '$psw')";
    $result=mysqli_query($con,$sql);
    
    if($result)
    {
        header('location:./sign.php');
    }
    else
    {
        die(mysqli_error($con));
    }
}
?>
<?php
// Start session
session_start();

// Example code for user login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Query the database for the user
    $sql = "SELECT * FROM `signup` WHERE U_username = '$username' AND U_psw = '$password'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username; // Save the username in the session
        header('Location: useraccount.php'); // Redirect to the user account page
        exit();
    } else {
        echo "Invalid login credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
    <head><link rel="stylesheet" href="CSS/signupform.css"></head>
<body>
<style>
    body
    {
        background-image: url("images/home/sign.png");
    }
</style>

<script src="JS/signup.js"></script>

<main>
     <section class="signup-form">
            <form action="" method="POST">
                <h2>Sign up</h2>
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
                <label>Username
                    <input type="text" name="username" placeholder="Username" required>
                </label>
                <lable>Password
                    <input type="password" name="password" placeholder="Password" required>
                </lable>
                <lable>Confirm Password
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </lable>
                <label>Terms and Conditions</label>
                    <input type="checkbox" name="terms" required> 
                <button type="submit" name = "submit">Sign up</button>
            </form>
        </section>
    </main>
    </body>
    </html>
