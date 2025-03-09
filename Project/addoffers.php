<!--Oshadi-->
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $offerName = $_POST['offer_name'];
    $offerDescription = $_POST['offer_description'];

    // Insert the new offer into the 'offers' table
    $sql = "INSERT INTO offers (O_name, O_description) VALUES ('$offerName', '$offerDescription')";

    if (mysqli_query($con, $sql)) {
        echo "New offer added successfully";
        header('location: vendor.php'); // Redirect back to the vendor page
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}
?>
