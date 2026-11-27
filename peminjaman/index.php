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
// PROSES SIMPAN PEMINJAMAN
// =====================================

if (isset($_POST['simpan'])) {

    $siswa_id = (int) $_POST['siswa_id'];
    $buku_id = (int) $_POST['buku_id'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    try {

        if ($siswa_id <= 0 || $buku_id <= 0) {
            throw new Exception("Silakan pilih siswa dan buku!");
        }

        if ($tanggal_kembali < $tanggal_pinjam) {
            throw new Exception("Tanggal kembali tidak boleh sebelum tanggal pinjam!");
        }

        $pdo->beginTransaction();

        // CEK BUKU DAN STOK
        $cekBuku = $pdo->prepare(
            "SELECT id, `Judul`, `Stok`
             FROM buku
             WHERE id = ?
             FOR UPDATE"
        );

        $cekBuku->execute([$buku_id]);
        $bukuData = $cekBuku->fetch(PDO::FETCH_ASSOC);

        if (!$bukuData) {
            throw new Exception("Buku tidak ditemukan!");
        }

        if ((int)$bukuData['Stok'] <= 0) {
            throw new Exception("Stok buku sudah habis!");
        }

        // CEK SISWA
        $cekSiswa = $pdo->prepare(
            "SELECT id FROM siswa WHERE id = ?"
        );

        $cekSiswa->execute([$siswa_id]);

        if (!$cekSiswa->fetch()) {
            throw new Exception("Siswa tidak ditemukan!");
        }

        // SIMPAN PEMINJAMAN
        $sql = "INSERT INTO peminjaman
                (siswa_id, buku_id, tanggal_peminjaman,
                 tanggal_pengembalian, status)
                VALUES (?, ?, ?, ?, 'Dipinjam')";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $siswa_id,
            $buku_id,
            $tanggal_pinjam,
            $tanggal_kembali
        ]);

        // KURANGI STOK BUKU
        $updateStok = $pdo->prepare(
            "UPDATE buku
             SET `Stok` = `Stok` - 1
             WHERE id = ?"
        );

        $updateStok->execute([$buku_id]);

        $pdo->commit();

        header("Location: index.php?berhasil=1");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $pesan = "Peminjaman gagal: " . $e->getMessage();
        $tipe_pesan = "error";
    }
}

// PESAN BERHASIL
if (isset($_GET['berhasil'])) {
    $pesan = "Peminjaman berhasil disimpan!";
    $tipe_pesan = "success";
}

// =====================================
// AMBIL DATA SISWA
// =====================================

$stmtSiswa = $pdo->query(
    "SELECT * FROM siswa ORDER BY nama ASC"
);

$siswa = $stmtSiswa->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// AMBIL DATA BUKU YANG TERSEDIA
// =====================================

$stmtBuku = $pdo->query(
    "SELECT * FROM buku
     WHERE `Stok` > 0
     ORDER BY `Judul` ASC"
);

$buku = $stmtBuku->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// AMBIL DATA PEMINJAMAN
// =====================================

$sqlData = "SELECT
                p.*,
                s.nama,
                b.`Judul`
            FROM peminjaman p
            JOIN siswa s ON p.siswa_id = s.id
            JOIN buku b ON p.buku_id = b.id
            ORDER BY p.id DESC";

$stmtData = $pdo->query($sqlData);
$data = $stmtData->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// RINGKASAN PEMINJAMAN
// =====================================

$totalPeminjaman = count($data);
$totalAktif = 0;
$totalKembali = 0;

foreach ($data as $p) {
    if ($p['status'] === 'Dipinjam') {
        $totalAktif++;
    } elseif ($p['status'] === 'Dikembalikan') {
        $totalKembali++;
    }
}

function aman($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal) {
    if (!$tanggal) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peminjaman | Libraria</title>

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

            <a href="index.php" class="active">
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

    <!-- KONTEN -->
    <main class="content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Pages / Peminjaman</p>
                <h1>Peminjaman Buku</h1>
                <p class="welcome-text">
                    Kelola transaksi peminjaman buku perpustakaan.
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

        <!-- PESAN -->
        <?php if ($pesan != "") : ?>

            <div class="loan-alert <?= $tipe_pesan === 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= aman($pesan) ?>
            </div>

        <?php endif; ?>

        <!-- RINGKASAN -->
        <section class="book-summary">

            <div class="book-summary-card">
                <div class="summary-icon">📋</div>
                <div>
                    <p>Total Peminjaman</p>
                    <h2><?= number_format($totalPeminjaman) ?></h2>
                </div>
            </div>

            <div class="book-summary-card">
                <div class="summary-icon">📖</div>
                <div>
                    <p>Sedang Dipinjam</p>
                    <h2><?= number_format($totalAktif) ?></h2>
                </div>
            </div>

            <div class="book-summary-card">
                <div class="summary-icon">✅</div>
                <div>
                    <p>Sudah Dikembalikan</p>
                    <h2><?= number_format($totalKembali) ?></h2>
                </div>
            </div>

        </section>

        <!-- FORM PEMINJAMAN -->
        <section class="data-panel loan-form-panel">

            <div class="panel-header">
                <div>
                    <h2>Tambah Peminjaman</h2>
                    <p>Isi informasi peminjaman buku di bawah ini.</p>
                </div>
            </div>

            <?php if (count($siswa) > 0 && count($buku) > 0) : ?>

                <form method="POST" class="form-siswa">

                    <div class="form-group">
                        <label>Nama Siswa</label>

                        <select name="siswa_id" required>
                            <option value="">-- Pilih Siswa --</option>

                            <?php foreach ($siswa as $s) : ?>
                                <option value="<?= (int)$s['id'] ?>">
                                    <?= aman($s['nama']) ?>
                                    - <?= aman($s['kelas']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Buku</label>

                        <select name="buku_id" required>
                            <option value="">-- Pilih Buku --</option>

                            <?php foreach ($buku as $b) : ?>
                                <option value="<?= (int)$b['id'] ?>">
                                    <?= aman($b['Judul']) ?>
                                    (Stok: <?= (int)$b['Stok'] ?>)
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Peminjaman</label>
                        <input type="date"
                               name="tanggal_pinjam"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pengembalian</label>
                        <input type="date"
                               name="tanggal_kembali"
                               required>
                    </div>

                    <div class="form-submit">
                        <button type="submit"
                                name="simpan"
                                class="btn-tambah">
                            + Simpan Peminjaman
                        </button>
                    </div>

                </form>

            <?php else : ?>

                <div class="loan-warning">
                    <?php if (count($siswa) === 0) : ?>
                        Belum ada data siswa. Tambahkan siswa terlebih dahulu.
                    <?php elseif (count($buku) === 0) : ?>
                        Tidak ada buku yang tersedia. Periksa stok buku terlebih dahulu.
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        </section>

        <!-- TABEL PEMINJAMAN -->
        <section class="data-panel">

            <div class="panel-header">
                <div>
                    <h2>Riwayat Peminjaman</h2>
                    <p>Daftar seluruh transaksi peminjaman buku.</p>
                </div>

                <span class="total-label">
                    <?= $totalPeminjaman ?> Transaksi
                </span>
            </div>

            <div class="table-responsive">

                <table class="tabel-buku">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($totalPeminjaman > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($data as $p) : ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td class="book-title">
                                        <?= aman($p['nama']) ?>
                                    </td>

                                    <td>
                                        <?= aman($p['Judul']) ?>
                                    </td>

                                    <td>
                                        <?= tanggalIndonesia($p['tanggal_peminjaman']) ?>
                                    </td>

                                    <td>
                                        <?= tanggalIndonesia($p['tanggal_pengembalian']) ?>
                                    </td>

                                    <td>
                                        <?php if ($p['status'] === 'Dipinjam') : ?>

                                            <span class="status-dipinjam">
                                                Dipinjam
                                            </span>

                                        <?php else : ?>

                                            <span class="status-dikembalikan">
                                                Dikembalikan
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada transaksi peminjaman.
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
