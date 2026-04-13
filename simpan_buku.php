<?php
include 'koneksi.php';

mysqli_query($conn, "INSERT INTO buku VALUES(
    '',
    '$_POST[judul]',
    '$_POST[penulis]',
    '$_POST[penerbit]',
    '$_POST[tahun]',
    '$_POST[stok]'
)");

header("location:buku.php");