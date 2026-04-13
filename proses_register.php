<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password']; 
$role = 'user'; 


$cek = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "Username sudah digunakan!";
    exit;
}


mysqli_query($conn, "INSERT INTO pengguna VALUES(
    '',
    '$username',
    '$password',
    '$role'
)");

echo "Register berhasil! <a href='login.php'>Login sekarang</a>";