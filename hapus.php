<?php
require "koneksi.php";

$id = $_GET['id'] ?? '';
if ($id !== '') {
    $stmt = mysqli_prepare($conn, "DELETE FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);

    try {
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<p>Buku tidak bisa dihapus karena masih tercatat pada data peminjaman.</p>";
        echo "<p><a href='index.php'>Kembali ke Daftar Buku</a></p>";
    }
} else {
    header("Location: index.php");
    exit;
}