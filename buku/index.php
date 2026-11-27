<?php
require_once "../auth.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../koneksi.php";
?>
<?php
require_once "../koneksi.php";

// Mengambil seluruh data buku dari database
$stmt = $pdo->query("SELECT * FROM buku ORDER BY id DESC");
$buku = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung total buku
$totalBuku = count($buku);

// Menghitung jumlah stok
$totalStok = 0;
foreach ($buku as $item) {
    $totalStok += (int) $item['Stok'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku | Libraria</title>
    <link rel="stylesheet" href="../assets/style.css">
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
            <a href="../index.php">
                <span>⌂</span> Dashboard
            </a>

            <a href="index.php" class="active">
                <span>▤</span> Data Buku
            </a>

            <a href="../siswa/index.php">
                <span>♙</span> Data Siswa
            </a>

            <a href="../peminjaman/index.php">
                <span>⇧</span> Peminjaman
            </a>

            <a href="../pengembalian/index.php">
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
                <p class="breadcrumb">Pages / Data Buku</p>
                <h1>Data Buku</h1>
                <p class="welcome-text">
                    Kelola seluruh koleksi buku perpustakaan sekolah.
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

        <section class="book-summary">

            <div class="book-summary-card">
                <div class="summary-icon">📚</div>
                <div>
                    <p>Total Judul Buku</p>
                    <h2><?= number_format($totalBuku) ?></h2>
                </div>
            </div>

            <div class="book-summary-card">
                <div class="summary-icon">📦</div>
                <div>
                    <p>Total Stok Buku</p>
                    <h2><?= number_format($totalStok) ?></h2>
                </div>
            </div>

        </section>

        <section class="data-panel">

            <div class="panel-header">
                <div>
                    <h2>Koleksi Buku</h2>
                    <p>Daftar buku yang tersimpan di perpustakaan.</p>
                </div>

                <a href="tambah.php" class="btn-tambah">
                    + Tambah Buku
                </a>
            </div>

            <div class="table-responsive">

                <table class="tabel-buku">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($buku) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($buku as $item): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td class="book-title">
                                    <?= htmlspecialchars($item['Judul'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['Penulis'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        <?= htmlspecialchars($item['Kategori'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-badge">
                                        <?= (int) $item['Stok'] ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="edit.php?id=<?= (int) $item['id'] ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <a href="hapus.php?id=<?= (int) $item['id'] ?>"
                                           class="btn-hapus"
                                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            Hapus
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada data buku. Silakan tambahkan buku terlebih dahulu.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
