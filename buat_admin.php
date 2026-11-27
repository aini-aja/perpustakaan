
<?php
require_once "koneksi.php";

$username = "admin";
$password = "admin123";
$nama = "Administrator";

// Cek apakah akun sudah ada
$cek = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
$cek->execute([$username]);

if ($cek->fetch()) {
    die("Akun admin sudah tersedia!");
}

// Buat password hash
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Simpan akun
$stmt = $pdo->prepare(
    "INSERT INTO admin (username, password, nama)
     VALUES (?, ?, ?)"
);

$stmt->execute([$username, $passwordHash, $nama]);

echo "Akun admin berhasil dibuat!<br>";
echo "Username: admin<br>";
echo "Password: admin123<br>";
echo "Silakan hapus file buat_admin.php setelah selesai.";
?>
