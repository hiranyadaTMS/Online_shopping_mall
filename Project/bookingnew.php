<!--Imasha-->
<?php
require 'config.php';

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $username=$_POST['username'];
    $email = $_POST['email'];
    $pkg = $_POST['pkg'];
    $participant = $_POST['participant'];
    $movie=$_POST['movie'];

    $sql = "INSERT INTO `bookticket`(M_ID,M_name,U_username,M_email,M_type,M_participants,M_movie) VALUES ('','$name','$username','$email','$pkg','$participant','$movie')";
    $result=mysqli_query($con,$sql);

    if($result)
    {
        header('loction:./Entertain sub1.php');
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
<link rel="stylesheet" href="CSS/ticket.css">
<style>
body
{
    background-image: url("images/home/form2.jpg");
    background-size: cover;
}
</style>
    <main>
        <section class="entertain">
            <h1 style="color:white;border:solid white">ENTERTAIN ✨</h1>
            <br>
            <div class="search">
                <input type="text"placeholder="Search...">
            </div>
            <form method="POST" action="" onsubmit="return validateForm()">
                <label for="name">Name</label>
                <input type="text"name="name"id="name"placeholder="Your Name"required>

                <label for="id">Username</label>
                <input type="text"name="username"id="id"placeholder="Enter Your Username"required>

                <label for="email">E-mail</label>
                <input type="email"name="email"id="email"placeholder="Enter Your E-mail"required>

                <label for="pkg">Package Type</label>
                <select id="pkg"name="pkg"required>
                    <option value="Normal">Normal</option>
                    <option value="Balcony"> Balcony</option>
                    <option value="Box">Box</option>
                </select>

                <label for="participant">Number Of Participants</label>
                <input type="number"id="participant"name="participant"value="5"required>

                <label for="movie">Select Movie</label>
                <select id="movie"name="movie"required>
                    <option value="Elemental">Elemental</option>
                    <option value="Deadpool And Wolverine">Deadpool And Wolverine</option>
                    <option value="Dr.Strange">Dr.Strange</option>
                    <option value="RRR">RRR</option>
                </select>
                <br>
                <br>
                <div class="sub">
                <button type="submit" name = "submit">Submit</button>
                </div>            
            </form>
        </section>
    </main>
    <script src="JS/cinema.js"></script>
<?php
include './footer.php';
?>
