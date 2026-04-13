<?php
include 'koneksi.php';

mysqli_query($conn, "INSERT INTO peminjaman VALUES(
    '',
    '$_POST[id]',
    '$_POST[id_buku]',
    '$_POST[tgl_pinjam]',
    '$_POST[tgl_kembali]'
)");

header("location:dashboard_user.php");