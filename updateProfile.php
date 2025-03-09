<!--Imasha-->
<?php

require 'config.php'; // Include your database configuration

$username = $_POST["username"];
$fname = $_POST["first_name"];
$lname = $_POST["last_name"];
$phone = $_POST["phone"];
$email = $_POST["email"];
$current_password = trim($_POST["current_password"]); // Get current password
$new_password = trim($_POST["new_password"]); // Get new password

// Validate input
if (empty($username) || empty($fname) || empty($lname) || empty($phone) || empty($email) || empty($current_password) || empty($new_password)) {
    echo "Please fill all the fields";
} else {
    // Step 1: Verify current password
    $stmt = $con->prepare("SELECT U_psw FROM signup WHERE U_username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "Hashed Password from DB: " . $row['U_psw'] . "<br>";
        echo "Current Password Input: " . $current_password . "<br>";
        
        var_dump($row['U_psw']); // Dump the hashed password from DB
        var_dump($current_password); // Dump the posted current password
        // Assuming passwords are hashed
        if (password_verify($current_password, $row['U_psw'])) {
            // Step 2: Update user details
            $sql = "UPDATE signup SET U_fname=?, U_lname=?, U_tel=?, U_email=?, U_psw=? WHERE U_username=?";
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT); // Hash the new password
            
            $update_stmt = $con->prepare($sql);
            $update_stmt->bind_param("ssssss", $fname, $lname, $phone, $email, $hashed_new_password, $username);
            
            if ($update_stmt->execute()) {
                echo "Data updated successfully";
            } else {
                echo "Error updating record: " . $con->error;
            }
        } else {
            echo "Current password is incorrect.";
        }
    } else {
        echo "Username not found.";
    }
}

$stmt->close();
$con->close();
?>
