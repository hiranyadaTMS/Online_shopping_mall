<!--Senudi-->
<?php
include 'config.php';
$id=$_GET['updatedid'];

if(isset($_POST['update']))
{
    $name= $_POST['name'];
    $gender= $_POST['gender'];
    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $feedback= $_POST['feedback'];

    $sql= "UPDATE `feedback` SET F_name='$name',F_gender='$gender',F_Email='$email',F_TelNo='$phone',F_Feedback='$feedback' WHERE F_ID='$id'";

    $result= mysqli_query($con,$sql);

    if($result)
    {
        header('location:./viewfeedback.php');
    }
    else
    {
        die(mysqli_error($con)); 
    }
}
?>

<?php
include './header.php';
?>
<link rel="stylesheet" href="CSS/feedback.css">

	<br>
    
    <body>
        <div class="feedback-form">
        
            <h2>Feedback Form</h2>
            <form id="feedbackForm" action="" method="POST" onsubmit="return validateForm()">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="e.g Name" required>
    
                <label>Gender:</label>
                <label for="male">Male</label>
                <input type="radio" id="male" name="gender" value="Male" required>
                <label for="female">Female</label>
                <input type="radio" id="female" name="gender" value="Female">
                <label for="not-say">Not prefer to say</label>
                <input type="radio" id="not-say" name="gender" value="Not prefer to say">
                
    
                <label for="email">E-Mail:</label>
                <input type="email" id="email" name="email" placeholder="mail@sample.com" required>
    
                <label for="phone">Tel Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="+1-123456789" required>
    
                <label for="feedback">Feedback:</label>
                <textarea id="feedback" name="feedback" placeholder="Enter your feedback here" required></textarea>
                <div class ="fbutton">
                <button type="submit" name="update">Update</button>
                </div>
            </form>
        </div>
        <div class = "viewfeed">
            <button><a href = "viewfeedback.php">View Feedback</a></button>
        </div>
    </body>
 <hr>
<?php
include './footer.php';
?>