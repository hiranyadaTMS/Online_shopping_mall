<!--Kalindu-->
<?php
include 'config.php';
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
<?php
include './header.php';
?>
    
<body>
    <div class="container">
        <h2 class="my-4">Booking Details</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">Booking ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mobile</th>
                    <th scope="col">Check-in</th>
                    <th scope="col">Check-out</th>
                    <th scope="col">Room Type</th>
                    <th scope="col">Number of Guests</th>
                    <th scope="col">Operations</th>

                </tr>
            </thead>
            <tbody>
                <?php
                // Fixing the SQL query and checking the database connection
                $sql = "SELECT * FROM bookings"; // Table name without quotes
                $result = mysqli_query($con, $sql);

                if($result) {
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['S_bookingID'];
                        $name = $row['S_name'];
                        $email = $row['S_email'];
                        $mobile = $row['S_mobilenumber'];
                        $checkin = $row['S_checkindate'];
                        $checkout = $row['S_checkoutdate'];
                        $room = $row['S_roomtype'];
                        $guests = $row['S_numofguests'];

                        echo '
                        <tr>
                            <th scope="row">'.$id.'</th>
                            
                            <td>'.$name.'</td>
                            <td>'.$email.'</td>
                            <td>'.$mobile.'</td>
                            <td>'.$checkin.'</td>
                            <td>'.$checkout.'</td>
                            <td>'.$room.'</td>
                            <td>'.$guests.'</td>
                            <td>
                            <button class="btn btn-primary"><a href="stayupdate.php?updateid='.$id.'" class="text-light">update</a></button>
                            <button class="btn btn-danger"><a href="staydelete.php?deleteid='.$id.'" class="text-light">delete</a></button>
                            

                            </td>
                        </tr>';
                    }
                } 
                ?>
            </tbody>
        </table>
    </div>
</body>
<?php
include './footer.php';
?>
