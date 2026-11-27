
<?php
include "../koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);

$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {

    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jk = $_POST['jenis_kelamin'];

    $stmt = $pdo->prepare("
        UPDATE siswa
        SET nis = ?, nama = ?, kelas = ?, jenis_kelamin = ?
        WHERE id = ?
    ");

    $stmt->execute([$nis, $nama, $kelas, $jk, $id]);

    header("Location: index.php");
    exit;
}

function aman($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa | Libraria</title>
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
            <a href="../index.php"><span>⌂</span> Dashboard</a>
            <a href="../buku/index.php"><span>▤</span> Data Buku</a>
            <a href="index.php" class="active"><span>♙</span> Data Siswa</a>
            <a href="../peminjaman/index.php"><span>⇧</span> Peminjaman</a>
            <a href="../pengembalian/index.php"><span>⇩</span> Pengembalian</a>
        </nav>

        <div class="sidebar-footer">
            <p>LIBRARY MANAGEMENT SYSTEM</p>
            <small>© 2026 Libraria</small>
        </div>
    </aside>

    <main class="content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Pages / Data Siswa / Edit</p>
                <h1>Edit Data Siswa</h1>
                <p class="welcome-text">Perbarui informasi siswa.</p>
            </div>
        </header>

        <section class="data-panel">

            <div class="panel-header">
                <div>
                    <h2>Form Edit Siswa</h2>
                    <p>Ubah informasi siswa di bawah ini.</p>
                </div>
            </div>

            <form method="POST" class="form-siswa">

                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis"
                           value="<?= aman($siswa['nis']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama"
                           value="<?= aman($siswa['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas"
                           value="<?= aman($siswa['kelas']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki"
                            <?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            <?= $siswa['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="form-submit action-buttons">
                    <button type="submit" name="update" class="btn-tambah">
                        Simpan Perubahan
                    </button>

                    <a href="index.php" class="btn-edit">
                        Kembali
                    </a>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
