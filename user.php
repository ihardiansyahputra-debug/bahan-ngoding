<?php include 'koneksi.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="container">

    <div class="navbar">
        <a href="dashboard_admin.php">← Kembali</a>
    </div>

    <h2>Data User</h2>

    <hr>

    <table>
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM pengguna");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $d['username']; ?></td>
            <td><?= $d['role']; ?></td>
            <td>
                <?php 
                // biar admin tidak bisa dihapus (opsional tapi bagus)
                if ($d['role'] != 'admin') {
                    echo "<a href='hapus_user.php?id=$d[id]'>Hapus</a>";
                } else {
                    echo "-";
                }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>