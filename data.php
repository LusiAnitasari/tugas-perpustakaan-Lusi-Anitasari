<?php
// data.php - READ: menampilkan data anggota (SELECT), dilengkapi Detail dan Hapus
session_start();
require_once "koneksi.php";
$sql = "SELECT * FROM anggota ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = $hasil ? mysqli_num_rows($hasil) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
</head>
<body>
    <h1>Data Anggota Perpustakaan</h1>

    <a href="form_anggota.php">Tambah Anggota</a>
    |
    <form action="logout.php" method="POST" style="display:inline;"
        onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>
    <br><br>

    <a href =  form_anggota.php>Tambah Anggota</a>
    <p>Jumlah anggota: <?php echo $jumlah; ?></p>
    <table border=1>
        <tr>
            <th>No</th><th>Nomor Anggota</th><th>Nama Lengkap</th><th>Email</th><th>Nomor HP</th>
            <th>Jenis Anggota</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($hasil && ($baris = mysqli_fetch_assoc($hasil))) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris['no_anggota']); ?></td>
            <td><?php echo htmlspecialchars($baris['nama_lengkap']); ?></td>
            <td><?php echo htmlspecialchars($baris['email']); ?></td>
            <td><?php echo htmlspecialchars($baris['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($baris['jenis_anggota']); ?></td>
            <td><?php echo htmlspecialchars($baris['alamat']); ?></td>
            <td>
                <a href="edit_anggota.php?id=<?= $baris['id']; ?>">Edit</a>
                <form class="inline" action="hapus.php" method="post"
                onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo (int) $baris['id']; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php if ($hasil) { mysqli_free_result($hasil); } ?>
</body>
</html>