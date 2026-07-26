<?php
session_start();
include("db.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if (mysqli_num_rows($q) > 0) {
        $u = mysqli_fetch_assoc($q);
        $_SESSION['user_id'] = $u['id'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<link rel="stylesheet" href="login.css">

<div class="overlay"></div>

<div class="login-box">
    <h2>Login</h2>

    <?php if (isset($error))
        echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>