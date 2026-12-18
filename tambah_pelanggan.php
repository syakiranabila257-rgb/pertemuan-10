
<?php
require 'koneksi.php';

$pesan = '';

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_handphone']);
    $id_jenis = (int) $_POST['id_jenis'];

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO pelanggan
        (id_jenis, nama_pelanggan, alamat, no_handphone)
        VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "isss",
        $id_jenis, $nama, $alamat, $no_hp
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan pelanggan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>

     <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Tambah Pelanggan</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="post">
    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat"></textarea><br><br>

    <label>No Handphone</label><br>
    <input type="text" name="no_handphone"><br><br>

    <label>Jenis Pelanggan</label><br>
    
    <select name="id_jenis" required>
        <option value="">-- Pilih Jenis Pelanggan --</option>

        <?php
        $jenis = mysqli_query(
            $koneksi,
            "SELECT * FROM jenis_pelanggan"
        );

        while ($j = mysqli_fetch_assoc($jenis)):
        ?>
            <option value="<?= $j['id_jenis'] ?>">
                <?= htmlspecialchars($j['jenis']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

     <button type="submit" name="simpan">Simpan</button>
</form>

<p><a href="pelanggan.php">Kembali</a></p>

</body>
</html>
