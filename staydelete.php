<!--Kalindu-->
<?php
include 'config.php';

if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];

    // Correct the SQL query by removing quotes around the table name
    $sql = "DELETE FROM bookings WHERE S_bookingID = $id";
    $result = mysqli_query($con, $sql);

    if ($result) {
        // Successful deletion message and redirection
        echo "DELETED SUCCESSFULLY";
        header('Location: ./staydisplay.php');
        exit();
    } else {
        echo "NOT DELETED: " . mysqli_error($con);
    }
}
?>
