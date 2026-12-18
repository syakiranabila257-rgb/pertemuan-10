
<?php
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    exit('ID pelanggan tidak valid.');
}

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT id_pelanggan, id_jenis, nama_pelanggan,
            alamat, no_handphone
     FROM pelanggan
     WHERE id_pelanggan = ?'
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$pelanggan = mysqli_fetch_assoc($hasil);

if (!$pelanggan) {
    exit('Data pelanggan tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $no_handphone = trim($_POST['no_handphone']);
    $id_jenis = (int) $_POST['id_jenis'];

    if ($nama === '' || $id_jenis <= 0) {
        $pesan = 'Data tidak valid. Periksa kembali isian.';
    } else {
        $update = mysqli_prepare(
            $koneksi,
            'UPDATE pelanggan
             SET nama_pelanggan = ?,
                 alamat = ?,
                 no_handphone = ?,
                 id_jenis = ?
             WHERE id_pelanggan = ?'
        );

        mysqli_stmt_bind_param(
            $update,
            'sssii',
            $nama,
            $alamat,
            $no_handphone,
            $id_jenis,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            header('Location: pelanggan.php');
            exit;
        } else {
            $pesan = 'Gagal mengubah data pelanggan.';
        }
    }
}

$jenis = mysqli_query(
    $koneksi,
    'SELECT id_jenis, jenis
     FROM jenis_pelanggan
     ORDER BY id_jenis'
);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Pelanggan</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Pelanggan</h1>

<?php if ($pesan != ''): ?>
    <p><?php echo e($pesan); ?></p>
<?php endif; ?>

<form method="post">

    <p>
        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama_pelanggan"
               value="<?php echo e($pelanggan['nama_pelanggan']); ?>"
               required>
    </p>

    <p>
        <label>Alamat</label><br>
        <textarea name="alamat" required><?php
            echo e($pelanggan['alamat']);
        ?></textarea>
    </p>

    <p>
        <label>No Handphone</label><br>
        <input type="text" name="no_handphone"
               value="<?php echo e($pelanggan['no_handphone']); ?>"
               required>
    </p>

    <p>
        <label>Jenis Pelanggan</label><br>
        <select name="id_jenis" required>
            <?php while ($baris = mysqli_fetch_assoc($jenis)): ?>
                <option value="<?php echo e($baris['id_jenis']); ?>"
                    <?php
                    if ((int) $baris['id_jenis'] === (int) $pelanggan['id_jenis']) {
                        echo 'selected';
                    }
                    ?>>
                    <?php echo e($baris['jenis']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <button type="submit">Simpan Perubahan</button>

</form>

<p><a href="pelanggan.php">Kembali</a></p>

</body>
</html>
