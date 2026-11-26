<?php
require "koneksi.php";

$id = $_GET['id'] ?? '';
if ($id === '') {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul        = trim($_POST['judul']);
    $pengarang    = trim($_POST['pengarang']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = (int) $_POST['tahun_terbit'];
    $stok         = (int) $_POST['stok'];

    $update = mysqli_prepare(
        $conn,
        "UPDATE buku SET judul = ?, pengarang = ?, penerbit = ?, tahun_terbit = ?, stok = ? WHERE id_buku = ?"
    );
    mysqli_stmt_bind_param($update, "sssiis", $judul, $pengarang, $penerbit, $tahun_terbit, $stok, $id);

    if (mysqli_stmt_execute($update)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        label { display: block; margin-top: 10px; }
        input { width: 300px; padding: 6px; margin-top: 4px; }
        button { margin-top: 15px; padding: 8px 16px; cursor: pointer; }
        .error { color: #cc0000; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Edit Data Buku (<?= htmlspecialchars($buku['id_buku']) ?>)</h2>
    <?php if ($error) : ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Judul</label>
        <input type="text" name="judul" maxlength="100" value="<?= htmlspecialchars($buku['judul']) ?>" required>

        <label>Pengarang</label>
        <input type="text" name="pengarang" maxlength="50" value="<?= htmlspecialchars($buku['pengarang']) ?>" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" maxlength="50" value="<?= htmlspecialchars($buku['penerbit']) ?>">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" min="1900" max="2099" value="<?= htmlspecialchars($buku['tahun_terbit']) ?>">

        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= htmlspecialchars($buku['stok']) ?>" required>

        <br>
        <button type="submit">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>