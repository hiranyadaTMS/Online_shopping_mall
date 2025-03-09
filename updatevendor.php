<!--Oshadi-->
<?php

require 'config.php';

$username = $_GET['upuser'];

if(isset($_POST['Update']))
{
    $fname=$_POST['firstName'];
    $lname=$_POST['lastName'];
    $telno=$_POST['contactNumber'];
    $email=$_POST['email'];
    $shop=$_POST['shopDetails'];

    $sql = "UPDATE `vendor` SET V_fname = '$fname', V_lname = '$lname', V_tel = '$telno', V_email = '$email',  V_details = '$shop' WHERE V_username = '$username'";

    $result = mysqli_query($con, $sql);

    if($result)
    {
        header('location:./vendor.php');
    }
    else
    {
        die(mysqli_error($con));
    }
}
?>
<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/vendoraccount.css">
<div class="container">
        <h2>Vendor Registration</h2>
        <form id="vendorSignupForm" method="post">
            <label>First Name:</label>
            <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>

            <label>Last Name:</label>
            <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>

            <label>Contact Number:</label>
            <input type="tel" id="contactNumber" name="contactNumber" placeholder="Enter your contact number" required>

            <label>Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label>Shop Details:</label>
            <textarea id="shopDetails" name="shopDetails" placeholder="Enter shop details" required></textarea>

            <button type="submit" class="btn-primary" name="Update">Update</button>
        </form>
</div>
<?php
include './footer.php';
?>