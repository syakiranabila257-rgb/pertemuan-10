
<?php
session_start();
require 'koneksi.php';

$pesan = '';
$usernameInput = '';

if (isset($_SESSION['id_admin'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $usernameInput = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($usernameInput === '' || $password === '') {
        $pesan = 'Username dan password wajib diisi.';
    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_admin, nama_admin, username, password
             FROM admin
             WHERE username = ?
             LIMIT 1"
        );

        if (!$stmt) {
            die("Query gagal: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, 's', $usernameInput);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);

        if ($hasil && mysqli_num_rows($hasil) > 0) {

            $admin = mysqli_fetch_assoc($hasil);

            $passwordDatabase = $admin['password'];

            // Cek password hash atau password biasa
            if (
                password_verify($password, $passwordDatabase) ||
                $password === $passwordDatabase
            ) {

                // Jika password masih teks biasa, ubah menjadi hash
                if (!password_verify($password, $passwordDatabase)) {

                    $passwordBaru = password_hash($password, PASSWORD_DEFAULT);

                    $update = mysqli_prepare(
                        $koneksi,
                        "UPDATE admin SET password = ? WHERE id_admin = ?"
                    );

                    mysqli_stmt_bind_param(
                        $update,
                        'si',
                        $passwordBaru,
                        $admin['id_admin']
                    );

                    mysqli_stmt_execute($update);
                    mysqli_stmt_close($update);
                }

                session_regenerate_id(true);

                $_SESSION['id_admin'] = (int) $admin['id_admin'];
                $_SESSION['nama_admin'] = $admin['nama_admin'];

                header('Location: index.php');
                exit;

            } else {
                $pesan = 'Password yang kamu masukkan salah!';
            }

        } else {
            $pesan = 'Username tidak ditemukan!';
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: #f8f2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(75,16,38,0.15);
        }

        .header {
            background: linear-gradient(135deg, #4b1026, #842d4a);
            padding: 35px 20px;
            text-align: center;
            border-bottom: 5px solid #c5a16b;
        }

        .header h1 {
            color: white;
            font-family: Georgia, serif;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            color: #f5dce4;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .content { padding: 35px; }

        h2 {
            color: #4b1026;
            font-family: Georgia, serif;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .deskripsi {
            color: #987b80;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        label {
            display: block;
            color: #4b1026;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e5cbd3;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
            outline: none;
        }

        input:focus { border-color: #842d4a; }

        button {
            width: 100%;
            padding: 14px;
            background: #701f38;
            color: white;
            border: 1px solid #c5a16b;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #4b1026; }

        .pesan {
            color: #a21d3b;
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            padding: 15px;
            background: #faf4f6;
            border-top: 1px solid #f0e2e6;
            text-align: center;
            color: #987b80;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Daftar Produk</h1>
        <p>ADMINISTRATOR LOGIN</p>
    </div>

    <div class="content">

        <h2>Welcome Back!</h2>

        <p class="deskripsi">
            Silakan masuk menggunakan akun admin untuk mengelola data produk.
        </p>

        <form method="POST">

            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                value="<?= htmlspecialchars($usernameInput, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit" name="login">SIGN IN</button>

        </form>

        <?php if ($pesan !== ''): ?>
            <p class="pesan">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

    </div>

    <div class="footer">
        &copy; 2026 Daftar Produk. All Rights Reserved.
    </div>

</div>

</body>
</html>
