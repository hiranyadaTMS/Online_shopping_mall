<!--Oshadi-->
<?php
require 'config.php';
?>
<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/vendor.css">
<style>
.profile_pic
{
        width: 100px;
        height: 100px;
}
</style>
<!-- Left Side: Vendor Bio -->
<div class="vendor-bio">
    <img src="images/home/user.png" alt="Vendor Profile Picture" class="profile-pic">
    <h2>Vendor Name</h2>
    <h3>Business Name</h3>
    <p>Email: vendor@example.com</p>
    <p>Phone: +123456789</p>
    <p>Bio: A brief bio about the vendor and their business.</p>
</div>

<!-- Right Side: Account Management -->
<div class="account-management">
<center>
    <!-- Change Vendor Information Section -->
    <div class="change-info">
        <h2>Vendor Information</h2>

        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Shop Details</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $sql = "SELECT * FROM `vendor`";
                $result = mysqli_query($con, $sql);

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $username = $row['V_username'];
                        $firstname = $row['V_fname'];
                        $lastname = $row['V_lname'];
                        $contactNumber = $row['V_tel'];
                        $email = $row['V_email'];
                        $password = $row['V_password'];
                        $shopDetails = $row['V_details'];

                        echo '<tr>
                                <td>' . $username . '</td>
                                <td>' . $firstname . '</td>
                                <td>' . $lastname . '</td>
                                <td>' . $contactNumber . '</td>
                                <td>' . $email . '</td>
                                <td>' . $password . '</td>
                                <td>' . $shopDetails . '</td>
                              </tr>';
                        echo '<tr><td colspan="7"><button class="editbutton"><a href="updatevendor.php?upuser=' . $username . '">Edit Account</a></button></td></tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    </div>

    <!-- Offer Section -->
    <div class="offer">
        <h2>Offer Information</h2>

        <table>
            <thead>
                <tr>
                    <th>Offer ID</th>
                    <th>Offer Name</th>
                    <th>Offer Description</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $sql = "SELECT * FROM `offers`";
                $result = mysqli_query($con, $sql);

                if ($result) {
                 
                    while ($row = mysqli_fetch_assoc($result)) {
                        $OfferID = $row['O_ID'];
                        $Offername = $row['O_name'];
                        $Offerdescription = $row['O_description'];

                        echo '<tr>
                                <td>' . $OfferID . '</td>
                                <td>' . $Offername . '</td>
                                <td>' . $Offerdescription . '</td>
                              </tr>';
                              echo '<tr><td colspan="7"><button class="editbutton"><a href="deloffer.php?deluser='.$OfferID.'">Delete offer</a></button></td></tr>';
                }
                }
                ?>
            </tbody>
        </table>

        <!-- Add New Offer Form -->
        <div class="offer">
            <h2>Add New Offer</h2>
            <form action="addoffers.php" method="POST">
                <label for="offer-name">Offer Name:</label>
                <input type="text" id="offer-name" name="offer_name" required>

                <label for="offer-description">Offer Description:</label>
                <textarea id="offer-description" name="offer_description" required></textarea> 
                <div class="öfferbtn"> 
                <button type="submit">Add Offer</button>
                </div>       
            </form>
           
        </div>
    </div>
</div>
</center>
<script src="JS/vendor.js"></script>
<?php
include './footer.php';
?>
