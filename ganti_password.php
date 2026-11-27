
<?php
session_start();
require_once "koneksi.php";

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$tipe = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $lama = $_POST['password_lama'] ?? '';
    $baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($lama === '' || $baru === '' || $konfirmasi === '') {
        $pesan = "Semua kolom wajib diisi!";
        $tipe = "error";

    } elseif (strlen($baru) < 8) {
        $pesan = "Password baru minimal 8 karakter!";
        $tipe = "error";

    } elseif ($baru !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
        $tipe = "error";

    } else {

        $stmt = $pdo->prepare(
            "SELECT password FROM admin WHERE id = ?"
        );

        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($lama, $admin['password'])) {

            $pesan = "Password lama salah!";
            $tipe = "error";

        } else {

            $hash = password_hash($baru, PASSWORD_DEFAULT);

            $update = $pdo->prepare(
                "UPDATE admin SET password = ? WHERE id = ?"
            );

            $update->execute([
                $hash,
                $_SESSION['admin_id']
            ]);

            $pesan = "Password berhasil diperbarui!";
            $tipe = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password | Libraria</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="password-page">

<div class="password-container">
    <div class="password-card">

        <div class="password-icon">🔐</div>

        <h2>Ganti Password</h2>

        <p class="password-description">
            Silakan masukkan password lama dan password baru.
        </p>

        <?php if ($pesan !== ''): ?>
            <div class="password-message <?= $tipe ?>">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="password-group">
                <label>Password Lama</label>
                <input type="password" name="password_lama" required>
            </div>

            <div class="password-group">
                <label>Password Baru</label>
                <input type="password" name="password_baru" required>
            </div>

            <div class="password-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" required>
            </div>

            <button type="submit" class="password-submit">
                Simpan Password
            </button>

        </form>

        <a href="index.php" class="password-back">
            ← Kembali ke Dashboard
        </a>

    </div>
</div>

</body>
</html>
