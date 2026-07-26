<?php
include("db.php");

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    mysqli_query($conn, "INSERT INTO users(nama,email,password) VALUES('$nama','$email','$pass')");
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="register.css">

<div class="register-box">
    <h2>Register</h2>
    <p>Silakan isi data Anda untuk membuat akun baru</p>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama lengkap" required>
        <input type="email" name="email" placeholder="Alamat Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="register">Daftar</button>
    </form>

    <p style="margin-top: 15px; text-align:center; color:white;">
        Sudah punya akun?
        <a href="login.php" style="color:#ffeb3b;">Login</a>
    </p>
</div>