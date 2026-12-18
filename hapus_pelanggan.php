
<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Penghapusan hanya boleh dilakukan melalui tombol Hapus.');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    exit('ID pelanggan tidak valid.');
}

$stmt = mysqli_prepare(
    $koneksi,
    'DELETE FROM pelanggan WHERE id_pelanggan = ?'
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) === 0) {
    exit('Pelanggan tidak ditemukan atau sudah dihapus.');
}

header('Location: pelanggan.php');
exit;
