<!--Senudi nemei mamai haduwe-->

<?php

require 'config.php';

?>
<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/Admin account.css">
    <hr>
<main>
    <div class="container">
        <!-- Administrator Account Section -->
         <div class ="up">
        <div class="admin-account">
            <h2>Administrator Account</h2>
            <div class="admin-details">
                <img src="images/home/user.png" alt="Admin Icon" class="admin-icon">
                <div class="admin-info">
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Address:</strong> 123 Street, City</p>
                    <p><strong>Other:</strong> Additional Info</p>
                </div>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent condimentum justo id purus.</p>
        </div>
        <!-- Vendor Request Section -->
        <div class="vendor">
            <br>
            <h2>Manage Vendor Account</h2>
            <table border = "5" class="tbl">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User name</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th> Contact Number</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Shop Details</th>
                    </tr>
                </thead>

                <?php

                    $sql = "SELECT * FROM `vendor`";

                    $result = mysqli_query($con, $sql);

                    if($result)
                    {
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $ID=$row['V_ID'];
                            $username=$row['V_username'];
                            $firstName=$row['V_fname'];
                            $lastName=$row['V_lname'];
                            $ContactNumber=$row['V_tel'];
                            $email=$row['V_email'];
                            $password=$row['V_password'];
                            $shopDetails=$row['V_details'];

                            echo '<tbody>
                            <tr>
                            <td>'.$ID.'</td>
                            <td>'. $username.'</td>
                            <td>'.$firstName.'</td>
                            <td>'.$lastName.'</td>
                            <td>'.$ContactNumber.'</td>
                            <td>'.$email.'</td>
                            <td>'.$password.'</td>
                            <td>'.$shopDetails.'</td>
                            
                            <td>
                            <button class = "btndelete"><a href ="vendoraccountdelete.php?V_delete='.$ID.'">Delete</></button>
                            </td>
                            </tr>
                            </tbody>';
                        }
                    }
                ?>
                </thrad>
            </table>
        </div>
    </div>
    <br>
        <!-- Manage User Accounts Section -->
        <div class="users">
            <h2>Manage User Accounts</h2>
            <table border="5" class="tbl">
                <thead>
                    <tr>
                        <th>ID</th>
                        
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Country</th>
                        <th>Email</th>
                        <th>TelNo</th>
                        <th>UserName</th>
                        <th>User Password</th>
                    </tr>
                </thead>
                <?php

                    $sql = "SELECT * FROM `signup`";

                    $result = mysqli_query($con, $sql);

                    if($result)
                    {
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $Id=$row['U_ID'];
                            $fname=$row['U_fname'];
                            $lname=$row['U_lname'];
                            $country=$row['U_country'];
                            $email=$row['U_email'];
                            $phone=$row['U_tel'];
                            $username=$row['U_username'];
                            $password=$row['U_psw'];

                            echo '<tbody>
                            <tr>
                            <td>'.$Id.'</td>
                            <td>'.$fname.'</td>
                            <td>'.$lname.'</td>
                            <td>'.$country.'</td>
                            <td>'.$email.'</td>
                            <td>'.$phone.'</td>
                            <td>'.$username.'</td>
                            <td>'.$password.'</td>
                            <td>
                            <button class = "btndelete"><a href ="useraccountdelete.php?U_delete='.$Id.'">Delete</a></button>
                            </td>
                            </tr>
                            </tbody>';
                        }
                    }
                ?>
                </table>

            
    </div>
                </main>

    

<?php
include './footer.php';
?>



 