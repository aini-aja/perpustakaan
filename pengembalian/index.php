<?php
require_once "../auth.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../koneksi.php";
?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../koneksi.php";

$pesan = "";
$tipe_pesan = "";

// =====================================
// FUNGSI BANTU
// =====================================

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal) {
    if (!$tanggal) return "-";
    return date('d-m-Y', strtotime($tanggal));
}

// =====================================
// PROSES PENGEMBALIAN BUKU
// =====================================

if (isset($_POST['kembalikan'])) {

    $id = (int) $_POST['id'];

    try {

        $pdo->beginTransaction();

        $cek = $pdo->prepare(
            "SELECT buku_id, status
             FROM peminjaman
             WHERE id = ?
             FOR UPDATE"
        );

        $cek->execute([$id]);
        $peminjaman = $cek->fetch(PDO::FETCH_ASSOC);

        if (!$peminjaman) {
            throw new Exception("Data peminjaman tidak ditemukan!");
        }

        if ($peminjaman['status'] !== 'Dipinjam') {
            throw new Exception("Buku sudah dikembalikan sebelumnya!");
        }

        $buku_id = (int) $peminjaman['buku_id'];

        $cekBuku = $pdo->prepare(
            "SELECT id FROM buku WHERE id = ? FOR UPDATE"
        );

        $cekBuku->execute([$buku_id]);

        if (!$cekBuku->fetch()) {
            throw new Exception("Data buku tidak ditemukan!");
        }

        $update = $pdo->prepare(
            "UPDATE peminjaman
             SET status = 'Dikembalikan'
             WHERE id = ? AND status = 'Dipinjam'"
        );

        $update->execute([$id]);

        if ($update->rowCount() !== 1) {
            throw new Exception("Status peminjaman gagal diperbarui!");
        }

        $stok = $pdo->prepare(
            "UPDATE buku
             SET `Stok` = `Stok` + 1
             WHERE id = ?"
        );

        $stok->execute([$buku_id]);

        $pdo->commit();

        header("Location: index.php?berhasil=1");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $pesan = "Pengembalian gagal: " . $e->getMessage();
        $tipe_pesan = "error";
    }
}

// =====================================
// PESAN BERHASIL
// =====================================

if (isset($_GET['berhasil'])) {
    $pesan = "Buku berhasil dikembalikan!";
    $tipe_pesan = "success";
}

// =====================================
// DATA BUKU YANG MASIH DIPINJAM
// =====================================

$sql = "SELECT p.*, s.nama, b.`Judul`
        FROM peminjaman p
        JOIN siswa s ON p.siswa_id = s.id
        JOIN buku b ON p.buku_id = b.id
        WHERE p.status = 'Dipinjam'
        ORDER BY p.id DESC";

$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// RIWAYAT PENGEMBALIAN
// =====================================

$sqlRiwayat = "SELECT p.*, s.nama, b.`Judul`
               FROM peminjaman p
               JOIN siswa s ON p.siswa_id = s.id
               JOIN buku b ON p.buku_id = b.id
               WHERE p.status = 'Dikembalikan'
               ORDER BY p.id DESC";

$riwayat = $pdo->query($sqlRiwayat)->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// TOTAL DATA
// =====================================

$totalDipinjam = count($data);
$totalDikembalikan = count($riwayat);
$totalTransaksi = $totalDipinjam + $totalDikembalikan;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengembalian | Libraria</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="container">

    

<!-- SIDEBAR -->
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

        <a href="../buku/index.php">
            <span>▤</span> Data Buku
        </a>

        <a href="../siswa/index.php">
            <span>♙</span> Data Siswa
        </a>

        <a href="../peminjaman/index.php">
            <span>⇧</span> Peminjaman
        </a>

        <a href="index.php" class="active">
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



    <!-- KONTEN -->
    <main class="content">

        <div class="topbar">
            <div>
                <span class="breadcrumb">Pages / Pengembalian</span>
                <h1>Pengembalian Buku</h1>
                <p>Kelola pengembalian dan riwayat buku perpustakaan.</p>
            </div>

            <div class="admin">
                <div class="admin-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Pengelola Perpustakaan</small>
                </div>
            </div>
        </div>

        <!-- PESAN -->
        <?php if ($pesan != "") : ?>
            <div class="loan-alert <?= $tipe_pesan == 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= aman($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- BANNER -->
        <section class="dashboard-banner return-banner">
            <div>
                <span class="banner-label">LIBRARIA MANAGEMENT</span>
                <h2>Pengelolaan Pengembalian Buku</h2>
                <p>Pastikan setiap buku yang dikembalikan tercatat dengan baik.</p>
            </div>
            <div class="banner-icon">📦</div>
        </section>

        <!-- STATISTIK -->
        <div class="return-summary">

            <div class="return-card">
                <div class="return-icon">📚</div>
                <div>
                    <p>Total Transaksi</p>
                    <h2><?= $totalTransaksi ?></h2>
                    <small>Seluruh peminjaman</small>
                </div>
            </div>

            <div class="return-card">
                <div class="return-icon pending-icon">⏳</div>
                <div>
                    <p>Belum Dikembalikan</p>
                    <h2><?= $totalDipinjam ?></h2>
                    <small>Buku masih dipinjam</small>
                </div>
            </div>

            <div class="return-card">
                <div class="return-icon completed-icon">✓</div>
                <div>
                    <p>Sudah Dikembalikan</p>
                    <h2><?= $totalDikembalikan ?></h2>
                    <small>Pengembalian selesai</small>
                </div>
            </div>

        </div>

        <!-- TABEL BUKU BELUM KEMBALI -->
        <section class="data-panel return-panel">

            <div class="panel-header">
                <div>
                    <h3>Buku Belum Dikembalikan</h3>
                    <p>Daftar buku yang masih dipinjam oleh siswa.</p>
                </div>

                <span class="return-count"><?= $totalDipinjam ?> Buku</span>
            </div>

            <div class="table-responsive">
                <table class="tabel-buku return-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($data) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data as $p) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= aman($p['nama']) ?></strong></td>
                                <td><?= aman($p['Judul']) ?></td>
                                <td><?= tanggalIndonesia($p['tanggal_peminjaman']) ?></td>
                                <td><?= tanggalIndonesia($p['tanggal_pengembalian']) ?></td>

                                <td>
                                    <form method="POST"
                                          onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$p['id'] ?>">

                                        <button type="submit"
                                                name="kembalikan"
                                                class="btn-return">
                                            ✓ Kembalikan
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="6">
                                <div class="empty-data">
                                    <span>📚</span>
                                    <strong>Tidak Ada Buku yang Dipinjam</strong>
                                    <p>Semua buku sudah dikembalikan.</p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

        <!-- RIWAYAT PENGEMBALIAN -->
        <section class="data-panel return-panel history-panel">

            <div class="panel-header">
                <div>
                    <h3>Riwayat Pengembalian</h3>
                    <p>Catatan buku yang telah dikembalikan oleh siswa.</p>
                </div>

                <span class="return-count completed-count">
                    <?= $totalDikembalikan ?> Selesai
                </span>
            </div>

            <div class="table-responsive">
                <table class="tabel-buku return-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($riwayat) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($riwayat as $p) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= aman($p['nama']) ?></strong></td>
                                <td><?= aman($p['Judul']) ?></td>
                                <td><?= tanggalIndonesia($p['tanggal_peminjaman']) ?></td>
                                <td><?= tanggalIndonesia($p['tanggal_pengembalian']) ?></td>
                                <td>
                                    <span class="status-dikembalikan">
                                        ✓ Dikembalikan
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="6">
                                <div class="empty-data">
                                    <span>🗂️</span>
                                    <strong>Belum Ada Riwayat</strong>
                                    <p>Riwayat pengembalian akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

        <footer class="page-footer">
            <p>© 2026 Libraria — School Library Management System</p>
        </footer>

    </main>

</div>

</body>
</html>
