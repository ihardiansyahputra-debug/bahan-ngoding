<?php include 'koneksi.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="container">

    <div class="navbar">
        <a href="dashboard_admin.php">← Kembali</a>
    </div>

    <h2>Data Buku</h2>

    <form action="simpan_buku.php" method="POST">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="text" name="penerbit" placeholder="Penerbit" required>
        <input type="number" name="tahun" placeholder="Tahun" required>
        <input type="number" name="stok" placeholder="Stok" required>

        <button type="submit">Simpan</button>
    </form>

    <hr>

    <table>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM buku");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $d['judul']; ?></td>
            <td><?= $d['penulis']; ?></td>
            <td>
                <a href="hapus_buku.php?id=<?= $d['id_buku']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>