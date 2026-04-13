<?php
include 'koneksi.php';

mysqli_query($conn, "DELETE FROM pengguna WHERE id='$_GET[id]'");

header("location: user.php");