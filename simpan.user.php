<?php
include 'koneksi.php';

$password = md5($_POST['password']);

mysqli_query($conn, "INSERT INTO pengguna VALUES(
    '',
    '$_POST[username]',
    '$password',
    '$_POST[role]'
)");

header("location:user.php");