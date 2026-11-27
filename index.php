<?php
require_once "auth.php";
require_once "koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menghitung total buku
$totalBuku = $pdo->query(
    "SELECT COUNT(*) FROM buku"
)->fetchColumn();

// Menghitung total siswa
$totalSiswa = $pdo->query(
    "SELECT COUNT(*) FROM siswa"
)->fetchColumn();

// Menghitung peminjaman aktif
$totalPeminjaman = $pdo->query("
    SELECT COUNT(*)
    FROM peminjaman
    WHERE status = 'Dipinjam'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Libraria</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">L</div>
            <div>
                <h2>Libraria</h2>
                <p class="subtitle">SCHOOL LIBRARY</p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav>
            <a href="ganti_password.php">
    <span>🔐</span> Ganti Password
</a>
            <a href="index.php" class="active">
                <span>⌂</span> Dashboard
            </a>

            <a href="buku/index.php">
                <span>▤</span> Data Buku
            </a>

            <a href="siswa/index.php">
                <span>♙</span> Data Siswa
            </a>

            <a href="peminjaman/index.php">
                <span>⇧</span> Peminjaman
            </a>

            <a href="pengembalian/index.php">
                <span>⇩</span> Pengembalian
            </a>
        </nav>
        <a href="/php-dasar/perpustakaan/logout.php">
    <span>⇥</span> Logout
</a>
        <div class="sidebar-footer">
            <p>LIBRARY MANAGEMENT SYSTEM</p>
            <small>© 2026 Libraria</small>
        </div>
    </aside>

    <main class="content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Pages / Dashboard</p>
                <h1>Dashboard</h1>
                <p class="welcome-text">
                    Selamat datang di sistem perpustakaan sekolah.
                </p>
            </div>

            <div class="admin">
                <div class="admin-icon">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Perpustakaan</small>
                </div>
            </div>
        </header>

        <section class="dashboard-banner">
            <div>
                <span class="banner-label">LIBRARIA LIBRARY SYSTEM</span>
                <h2>Selamat Datang di Libraria!</h2>
                <p>
                    Kelola koleksi buku, data siswa, serta aktivitas
                    peminjaman dan pengembalian dengan lebih mudah.
                </p>
            </div>

            <div class="banner-icon">📚</div>
        </section>

        <section class="section-heading">
            <div>
                <h2>Ringkasan Perpustakaan</h2>
                <p>Informasi data perpustakaan saat ini</p>
            </div>
        </section>

        <section class="cards">

            <div class="card">
                <div class="card-top">
                    <div class="card-icon book-icon">📚</div>
                    <span class="card-label">KOLEKSI</span>
                </div>

                <h3>Total Buku</h3>
                <h1><?= number_format((int)$totalBuku) ?></h1>
                <p>Jumlah koleksi buku</p>
            </div>

            <div class="card">
                <div class="card-top">
                    <div class="card-icon student-icon">🎓</div>
                    <span class="card-label">ANGGOTA</span>
                </div>

                <h3>Total Siswa</h3>
                <h1><?= number_format((int)$totalSiswa) ?></h1>
                <p>Jumlah anggota perpustakaan</p>
            </div>

            <div class="card">
                <div class="card-top">
                    <div class="card-icon loan-icon">📋</div>
                    <span class="card-label">AKTIVITAS</span>
                </div>

                <h3>Peminjaman Aktif</h3>
                <h1><?= number_format((int)$totalPeminjaman) ?></h1>
                <p>Buku yang belum dikembalikan</p>
            </div>

        </section>

        <section class="welcome">
            <div class="welcome-icon">✨</div>
            <div>
                <h2>Perpustakaan Lebih Terorganisir</h2>
                <p>
                    Gunakan menu di sebelah kiri untuk mengelola data buku,
                    siswa, peminjaman, dan pengembalian buku.
                </p>
            </div>
        </section>

    </main>

</div>

</body>
</html>
