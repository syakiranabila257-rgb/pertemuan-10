
<?php
require 'koneksi.php';

$username = 'admin';
$nama     = 'Administrator';
$password = 'admin123';
$hash     = password_hash($password, PASSWORD_DEFAULT);

// Hapus akun admin1 saja
mysqli_query($koneksi, "DELETE FROM admin WHERE username = 'admin1'");

// Buat ulang akun admin
$stmt = mysqli_prepare(
    $koneksi,
    'INSERT INTO admin (nama_admin, username, password) VALUES (?, ?, ?)'
);

mysqli_stmt_bind_param($stmt, 'sss', $nama, $username, $hash);
mysqli_stmt_execute($stmt);

echo 'OK. Test verify: ' . (password_verify($password, $hash) ? 'MATCH' : 'FAIL');

mysqli_stmt_close($stmt);
?>
