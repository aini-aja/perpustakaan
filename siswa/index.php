<?php
require_once "../auth.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../koneksi.php";
?>
<?php
include "../koneksi.php";

// Tambah siswa
if (isset($_POST['simpan'])) {

    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jk = $_POST['jenis_kelamin'];

    $sql = "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nis, $nama, $kelas, $jk]);

    header("Location: index.php");
    exit;
}

// Hapus siswa
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}

// Ambil data siswa
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalSiswa = count($data);

function aman($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | Libraria</title>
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

            <a href="../buku/index.php">
                <span>▤</span> Data Buku
            </a>

            <a href="index.php" class="active">
                <span>♙</span> Data Siswa
            </a>

            <a href="../peminjaman/index.php">
                <span>⇧</span> Peminjaman
            </a>

            <a href="../pengembalian/index.php">
                <span>⇩</span> Pengembalian
            </a>
        </nav>
        <a href="../logout.php">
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
                <p class="breadcrumb">Pages / Data Siswa</p>
                <h1>Data Siswa</h1>
                <p class="welcome-text">
                    Kelola data anggota perpustakaan sekolah.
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

        <!-- Ringkasan -->
        <section class="book-summary">

            <div class="book-summary-card">
                <div class="summary-icon">🎓</div>
                <div>
                    <p>Total Siswa</p>
                    <h2><?= number_format($totalSiswa) ?></h2>
                </div>
            </div>

            <div class="book-summary-card">
                <div class="summary-icon">🏫</div>
                <div>
                    <p>Anggota Perpustakaan</p>
                    <h2><?= number_format($totalSiswa) ?></h2>
                </div>
            </div>

        </section>

        <!-- Form Tambah Siswa -->
        <section class="data-panel siswa-form-panel">

            <div class="panel-header">
                <div>
                    <h2>Tambah Siswa</h2>
                    <p>Masukkan informasi siswa baru.</p>
                </div>
            </div>

            <form method="POST" class="form-siswa">

                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis"
                           placeholder="Masukkan NIS siswa" required>
                </div>

                <div class="form-group">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama"
                           placeholder="Masukkan nama siswa" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas"
                           placeholder="Contoh: X RPL 1" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-submit">
                    <button type="submit" name="simpan" class="btn-tambah">
                        + Simpan Siswa
                    </button>
                </div>

            </form>

        </section>

        <!-- Tabel Siswa -->
        <section class="data-panel siswa-table-panel">

            <div class="panel-header">
                <div>
                    <h2>Daftar Siswa</h2>
                    <p>Seluruh siswa yang terdaftar di perpustakaan.</p>
                </div>

                <span class="total-label">
                    <?= $totalSiswa ?> Siswa
                </span>
            </div>

            <div class="table-responsive">

                <table class="tabel-buku">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalSiswa > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data as $siswa): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td><?= aman($siswa['nis']) ?></td>

                                <td class="book-title">
                                    <?= aman($siswa['nama']) ?>
                                </td>

                                <td>
                                    <span class="class-badge">
                                        <?= aman($siswa['kelas']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="<?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'gender-male' : 'gender-female' ?>">
                                        <?= aman($siswa['jenis_kelamin']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="edit.php?id=<?= (int)$siswa['id'] ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <a href="?hapus=<?= (int)$siswa['id'] ?>"
                                           class="btn-hapus"
                                           onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                                            Hapus
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada data siswa. Silakan tambahkan siswa terlebih dahulu.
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
