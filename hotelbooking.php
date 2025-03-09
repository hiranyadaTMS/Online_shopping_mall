<!--Kalindu-->
<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $room = $_POST['room'];
    $guests = $_POST['guests'];

    
    $sql = "INSERT INTO `bookings` (S_name, S_email, S_mobilenumber, S_checkindate, S_checkoutdate, S_roomtype, S_numofguests)
            VALUES ('$name', '$email', '$phone', '$checkin', '$checkout', '$room', '$guests')";

    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "Data inserted successfully";
        header('Location:./payment.php');
    } else {
        echo "Data insertion failed: " . mysqli_error($con);
    }
}
?>

<link rel="stylesheet" href="css/pay.css">
<script src="JS/bookhotels.js"></script>
<?php
include './header.php';
?>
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
                <option value="Palace Lake View Room With Breakfarst">Palace Lake View Room With Breakfast</option>
            </select>

            <label for="guests">Number of Guests</label>
            <input type="number" id="guests" name="guests" min="1" value="1" required>

            <button type="submit" name="submit">Book Now</button>
        </form>
        <p id="message"></p>
    </div>
</body>

<?php
include './footer.php';
?>

