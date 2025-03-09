<!--Oshadi-->
<?php
include 'config.php';


if(isset($_POST['submit']))
{
    $username=$_POST['username'];
    $firstName=$_POST['firstName'];
    $lastName=$_POST['lastName'];
    $contactNumber=$_POST['contactNumber'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $shopDetails=$_POST['shopDetails'];

    $sql="INSERT INTO `vendor`(V_username,V_fname,V_lname,V_tel,V_email, V_password,V_details) values('$username','$firstName','$lastName','$contactNumber','$email','$password','$shopDetails')";
   
    $result= mysqli_query($con,$sql);

    if($result){
        header('location:./contactus.php');
    }else{
        die(mysqli_error($con));
    }
}

?>
<?php
include './header.php';
?>
<script src="vendoraccount.js"></script>
<link rel="stylesheet" href="CSS/vendoraccount.css">
<!--vendor registration form-->
        
<div class="container">
    <h2>Vendor Registration</h2>
    <form id="vendorSignupForm" method="post" onsubmit="return checkPassword()">
        <label>Username:</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required>

        <label>First Name:</label>
        <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>

        <label>Last Name:</label>
        <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>

        <label>Contact Number:</label>
        <input type="tel" id="contactNumber" name="contactNumber" placeholder="Enter your contact number" required>

        <label>Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label>Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <label>Re-enter Password:</label>
        <input type="password" id="re_enter_password" name="re_enter_password" placeholder="Re-enter your password" required>

        <label>Shop Details:</label>
        <textarea id="shopDetails" name="shopDetails" placeholder="Enter shop details" required></textarea>

        <button type="submit" class="btn-primary" name="submit">Submit</button>
    </form>
</div>



<?php
include './footer.php';
?>
    

       

