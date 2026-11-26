<?php
require "koneksi.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_buku      = trim($_POST['id_buku']);
    $judul        = trim($_POST['judul']);
    $pengarang    = trim($_POST['pengarang']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = (int) $_POST['tahun_terbit'];
    $stok         = (int) $_POST['stok'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO buku (id_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssii", $id_buku, $judul, $pengarang, $penerbit, $tahun_terbit, $stok);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        label { display: block; margin-top: 10px; }
        input { width: 300px; padding: 6px; margin-top: 4px; }
        button { margin-top: 15px; padding: 8px 16px; cursor: pointer; }
        .error { color: #cc0000; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Tambah Data Buku</h2>
    <?php if ($error) : ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>ID Buku (4 karakter, misal B008)</label>
        <input type="text" name="id_buku" maxlength="4" required>

        <label>Judul</label>
        <input type="text" name="judul" maxlength="100" required>

        <label>Pengarang</label>
        <input type="text" name="pengarang" maxlength="50" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" maxlength="50">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" min="1900" max="2099">

        <label>Stok</label>
        <input type="number" name="stok" min="0" value="0" required>

        <br>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>