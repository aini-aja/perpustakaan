<?php
session_start();
require_once "koneksi.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === "" || $password === "") {
        $pesan = "Username dan password wajib diisi!";
    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM admin WHERE username = ? LIMIT 1"
        );

        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: index.php");
            exit;

        } else {
            $pesan = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Libraria</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

<div class="login-container">

    <div class="login-brand">
        <div class="login-logo">L</div>
        <h1>Libraria</h1>
        <p>SCHOOL LIBRARY MANAGEMENT</p>
    </div>

    <div class="login-card">

        <div class="login-heading">
            <h2>Selamat Datang!</h2>
            <p>Silakan login untuk mengakses dashboard perpustakaan.</p>
        </div>

        <?php if ($pesan != "") : ?>
            <div class="login-alert">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="login-form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="login-form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" name="login" class="login-button">
                Login Sekarang
            </button>

        </form>

        <div class="login-footer">
            © 2026 Libraria. All Rights Reserved.
        </div>

    </div>

</div>

</body>
</html>
