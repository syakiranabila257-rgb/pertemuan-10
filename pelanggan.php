
<?php
require 'koneksi.php';

$sql = "SELECT p.id_pelanggan, p.nama_pelanggan,
               p.alamat, p.no_handphone, j.jenis
        FROM pelanggan p
        INNER JOIN jenis_pelanggan j
        ON p.id_jenis = j.id_jenis
        ORDER BY p.id_pelanggan";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>

     <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Data Pelanggan</h1>

<p>
    <a href="tambah_pelanggan.php">+ Tambah Pelanggan</a>
</p>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Pelanggan</th>
        <th>Alamat</th>
        <th>No Handphone</th>
        <th>Jenis Pelanggan</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
    <tr>
        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
        <td><?= htmlspecialchars($row['alamat']) ?></td>
        <td><?= htmlspecialchars($row['no_handphone']) ?></td>
        <td><?= htmlspecialchars($row['jenis']) ?></td>
    <td>
            <a href="edit_pelanggan.php?id=<?= (int) $row['id_pelanggan'] ?>">
                Edit
            </a>

            <form method="post" action="hapus_pelanggan.php"
                  style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                <input type="hidden" name="id"
                       value="<?= (int) $row['id_pelanggan'] ?>">
                <button type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<p>
    <a href="index.php">Kembali</a>
</p>

</body>
</html>