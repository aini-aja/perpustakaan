
<?php
include "../koneksi.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID buku tidak valid!");
}

// Mengambil data buku
$query = mysqli_prepare($conn,
    "SELECT * FROM buku WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    die("Buku tidak ditemukan!");
}

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $judul = trim($_POST["judul"]);
    $penulis = trim($_POST["penulis"]);
    $kategori = trim($_POST["kategori"]);
    $stok = (int) $_POST["stok"];

    if ($judul != "" && $penulis != "" &&
        $kategori != "" && $stok >= 0) {

        $update = mysqli_prepare($conn,
            "UPDATE buku
             SET judul=?, penulis=?, kategori=?, stok=?
             WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $update, "sssii",
            $judul, $penulis, $kategori, $stok, $id
        );

        mysqli_stmt_execute($update);

        header("Location: index.php");
        exit;
    } else {
        $error = "Data harus diisi dengan benar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="stylee.css">

    
</head>

<body>

<div class="form-box">

    <h2>Edit Data Buku ✏️</h2>

    <?php if (isset($error)) { ?>
        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Judul Buku</label>
        <input type="text" name="judul"
        value="<?= htmlspecialchars($buku['judul']) ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis"
        value="<?= htmlspecialchars($buku['penulis']) ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($buku['kategori']) ?>" required>

        <label>Stok Buku</label>
        <input type="number" name="stok" min="0"
        value="<?= htmlspecialchars($buku['stok']) ?>" required>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="index.php">← Kembali</a>

</div>

</body>
</html>
