<?php include 'koneksi.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="container">

    <div class="navbar">
        <a href="logout.php">Logout</a>
    </div>

    <h2>Data Peminjaman</h2>

    <form action="simpan_peminjaman.php" method="POST">

        <input type="text" name="id" placeholder="Masukkan ID User" required>

        <select name="id_buku">
            <?php
            $b = mysqli_query($conn, "SELECT * FROM buku");
            while ($bb = mysqli_fetch_array($b)) {
                echo "<option value='$bb[id_buku]'>$bb[judul]</option>";
            }
            ?>
        </select>

        <input type="date" name="tgl_pinjam" required>
        <input type="date" name="tgl_kembali" required>

        <button type="submit">Simpan</button>
    </form>

    <hr>

    <table>
        <tr>
            <th>User</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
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
        </tr>
        <?php } ?>
    </table>

</div>