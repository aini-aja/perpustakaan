<?php
include "../koneksi.php";
?>

<link rel="stylesheet" href="../assets/style.css">

<?php

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $kategori = $_POST['kategori'];
    $stok = (int) $_POST['stok'];

    try {
        $sql = "INSERT INTO buku (judul, penulis, kategori, stok)
                VALUES (:judul, :penulis, :kategori, :stok)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':kategori' => $kategori,
            ':stok' => $stok
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        $pesan = "Gagal menyimpan buku: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | Libraria</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <main class="content">
        <h1>Tambah Buku</h1>

        <?php if (isset($pesan)) : ?>
            <p><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form method="POST" class="form-box">
            <label>Judul Buku</label>
            <input type="text" name="judul" required>

            <label>Penulis</label>
            <input type="text" name="penulis" required>

            <label>Kategori</label>
            <input type="text" name="kategori" required>

            <label>Stok</label>
            <input type="number" name="stok" min="0" required>

            <button type="submit" name="simpan" class="btn">
                Simpan Buku
            </button>

            <a href="index.php" class="btn-kembali">Kembali</a>
        </form>
    </main>
</div>

</body>
</html>
