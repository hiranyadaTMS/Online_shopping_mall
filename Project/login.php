<!--Tharuka-->
<?php
// Start session
session_start();

// Include database configuration file
require 'config.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if fields are empty
    if (empty($username) || empty($password)) {
        echo "Both fields are required.";
    } else {
        // Check in admin table
        $sql = "SELECT * FROM admin WHERE A_username = ? AND A_password = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // If admin found
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['A_username'];
            $_SESSION['user_type'] = 'admin'; // Set user type to admin

            // Redirect to admin account page
            header("Location: Admin account.php");
            exit();
        }

        // Check in vendor table
        $sql = "SELECT * FROM vendor WHERE V_username = ? AND V_password = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // If vendor found
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['V_username'];
            $_SESSION['user_type'] = 'vendor'; // Set user type to vendor

            // Redirect to vendor account page
            header("Location: vendor.php");
            exit();
        }

        // Check in signup table (for regular users)
        $sql = "SELECT * FROM signup WHERE U_username = ? AND U_psw = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // If user found
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['U_username'];
            $_SESSION['user_type'] = 'user'; // Set user type to user

            // Redirect to user account page
            header("Location: useraccount.php");
            exit();
        } else {
            // Incorrect username or password
            echo "Invalid username or password.";
        }

        // Close the prepared statement
        $stmt->close();
    }
}

// Close the database connection
$con->close();
