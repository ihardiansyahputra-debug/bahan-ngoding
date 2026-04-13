<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if ($data){
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin'){
            header("Location: dashboard_admin.php");
        }
        if ($data['role'] == 'user'){
            header("Location: dashboard_user.php");
        }
    } else {
        header("Location: valid.php");
        echo "Data Tidak Valid";
    }
        
}

?>