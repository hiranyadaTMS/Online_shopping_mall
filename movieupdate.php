<!--Imasha-->
<?php
require 'config.php';
$id=$_GET['updatedid'];

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $username=$_POST['username'];
    $email = $_POST['email'];
    $pkg = $_POST['pkg'];
    $participant = $_POST['participant'];
    $movie=$_POST['movie'];

    $sql = "UPDATE `bookticket`SET M_name='$name',U_username='$username',M_email='$email',M_type='$pkg',M_participants='$participant',M_movie='$movie' WHERE M_ID=$id";
    $result=mysqli_query($con,$sql);

    if($result)
    {
        header('location:./viewcinema.php');
    }
    else
    {
        die(mysqli_error($con));
    }
}

?><link rel="stylesheet" href="CSS/ticket.css">

<?php
include './header.php';
?>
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
                <input type="text"name="username"id="username"placeholder="Enter Your Username"required>

                <label for="email">E-mail</label>
                <input type="text"name="email"id="email"placeholder="Enter Your E-mail"required>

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
                <button type="submit" name = "update">Update</button>
                </div>
            </form>
        </section>
    </main>
    <script src="JS/cinema.js"></script>
    <?php
    include './footer.php';
    ?>