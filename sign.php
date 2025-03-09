
<link rel="stylesheet" href="CSS/sign.css">
<style>
body
{
    background-image: url("images/home/sign.png");
}
</style>
    <main>
        <div class = "sign">
            <form action = "login.php" method = "POST">
                <h2>Log in</h2>
                <div class = "input">
                    <label for = "username">User Name</label>
                    <input type = "text" id = "username" name = "username" required>
                </div>
                <div class = "input">
                    <label for = "password">Password</label>
                    <input type = "password" id = "password" name = "password" required>
                </div>
                <div class = "forgot">
                    <a href = "#">Forgot Password ?</a>
                </div>
                <br>
                <button class = "btn" type = "submit">Log in</button>
                <br>
                <br>
                <p>Don't have an account ?
                    <a href = "signup.php">Register</a>
                </p>
                <a href = "Terms.php" class  = "terms">Terms & Conditions</a>
            </form>
        </div>
    </main>

