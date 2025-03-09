<!--Kalindu-->
<?php
include './header.php';
?>
<?php
include 'config.php';

$id = $_GET['updateid'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $room = $_POST['room'];
    $guests = $_POST['guests'];

    
    $sql = "UPDATE bookings 
            SET S_name='$name', S_email='$email', S_mobilenumber='$phone', 
                S_checkindate='$checkin', S_checkoutdate='$checkout', S_roomtype='$room', 
                S_numofguests='$guests' 
            WHERE S_bookingID=$id";

    $result = mysqli_query($con, $sql);

    if ($result) {
        header('location:./staydisplay.php');
    } else {
        echo "Not updated: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/pay.css">
    <title>Stay Booking</title>
</head>
<body>
    <header>
        <h1 class="site-title"><a href="">Stay</a></h1>
    </header>
    <div class="booking-form">
        <form id="bookingForm" method="POST" action="">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Your full name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Your email address" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="Your phone number" required>

            <label for="checkin">Check-in Date</label>
            <input type="date" id="checkin" name="checkin" required>

            <label for="checkout">Check-out Date</label>
            <input type="date" id="checkout" name="checkout" required>

            <label for="room">Room Type</label>
            <select id="room" name="room">
                <option value="Delux Lake View Room">Delux Lake View Room</option>
                <option value="Diplomatic Suite Lake with Breakfast">Diplomatic Suite Lake with Breakfast</option>
                <option value="Palace Lake View Room With Breakfast">Palace Lake View Room With Breakfast</option>
            </select>

            <label for="guests">Number of Guests</label>
            <input type="number" id="guests" name="guests" min="1" value="1" required>

            <button type="submit" name="submit">Update</button>
        </form>
        <p id="message"></p>
    </div>
</body>
</html>
<?php
include './footer.php';
?>
