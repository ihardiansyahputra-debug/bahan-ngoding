<?php include 'koneksi.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="container">

    <div class="navbar">
        <a href="dashboard_admin.php">← Kembali</a>
    </div>

    <h2>Data Peminjaman</h2>

    <hr>

    <table>
        <tr>
            <th>User</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "
            SELECT p.*, u.username, b.judul 
            FROM peminjaman p
            JOIN pengguna u ON p.id = u.id
            JOIN buku b ON p.id_buku = b.id_buku
        ");

        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $d['username']; ?></td>
            <td><?= $d['judul']; ?></td>
            <td><?= $d['tanggal_pinjam']; ?></td>
            <td>
                <a href="hapus_peminjaman.php?id=<?= $d['id_peminjaman']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>