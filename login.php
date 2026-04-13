<link rel="stylesheet" href="style.css">

<div class="container">

    <h2>Login</h2>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>

    <p>
        Belum punya akun? <a href="register.php">Register</a>
    </p>

</div>