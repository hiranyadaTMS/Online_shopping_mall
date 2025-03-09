<!--Imasha-->
<?php
require 'config.php';
?>
<?php
session_start();

if (!isset($_SESSION['user_type'])) {
    echo "You are not logged in.";
    exit();
}

$userType = $_SESSION['user_type'];
switch ($userType) {
    case 'admin':
        header("Location: adminaccount.php");
        exit();
    case 'vendor':
        header("Location: vendor.php");
        exit();
    case 'user':
        // User account page, proceed as normal
        break;
    default:
        echo "Invalid user type.";
        exit();
}
?>

<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/use.css">
<style>
    body
    {
        background-image: url("images/home/form2.jpg");
        background-size: cover;
    }
</style>
    <!-- Main Section hy-->
     <main>
        <div class="profile-section">
            <!-- Profile Left Section -->
            <div class="profile-left">

                <button class="logout-btn"><a href ="logout.php">Log out</a></button>
                <div class="profile-photo">
                    <img src="Images/home/user.png" alt="Profile Photo">
                    <button class="edit-photo-btn">Photo</button>
                </div>
                <div class="bio">
                    <h3>Bio</h3>
                    <p>Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...</p>
                </div>
                <div class="achievement">
                    <h3>Achievement</h3>
                    <p>Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...Lorem ipsum is simply dummy text of the printing and typesetting industry...</p>
                </div> 
                <div class = "view">
                <button><a href ="#">View Booking History</a></button>
                </div>
            </div>
            
<div class ="detail">
<?php
// Start the session to access the username


// Check if the user is logged in
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Query the database for this user's details
    $sql = "SELECT * FROM `signup` WHERE U_username = '$username'";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result); // Fetch the user's details

        // Display the user's information
        echo "<h1>User Account Details</h1><br>
              <table>";
        echo "<tr><th>Field</th><th>Details</th></tr>";
        echo "<tr><td>First Name</td><td>" . $row['U_fname'] . "</td></tr>";
        echo "<tr><td>Last Name</td><td>" . $row['U_lname'] . "</td></tr>";
        echo "<tr><td>Country</td><td>" . $row['U_country'] . "</td></tr>";
        echo "<tr><td>E-Mail</td><td>" . $row['U_email'] . "</td></tr>";
        echo "<tr><td>Tel-No</td><td>" . $row['U_tel'] . "</td></tr>";
        echo "<tr><td>Username</td><td>" . $row['U_username'] . "</td></tr>";
        echo "</table>";
        echo "<br>
        <button class='edit'><a href ='updateuser.php?upuser=".$username."'>Edit Account</a></button>";
    } else {
        echo "User details could not be found.";
    }
} else {
    echo "You are not logged in. Please log in first.";
}
?>
</div>
</div>
</main>
<?php
include './footer.php';
?>