<?php
require "koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        a.btn { display: inline-block; padding: 6px 12px; background: #0066cc; color: #fff; text-decoration: none; border-radius: 4px; }
        a.edit { color: #0066cc; margin-right: 8px; }
        a.hapus { color: #cc0000; }
    </style>
</head>
<body>
    <h2>Daftar Buku Perpustakaan</h2>
    <a href="tambah.php" class="btn">+ Tambah Buku</a>

    <table>
        <thead>
            <tr>
                <th>ID Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_buku']) ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['pengarang']) ?></td>
                    <td><?= htmlspecialchars($row['penerbit']) ?></td>
                    <td><?= htmlspecialchars($row['tahun_terbit']) ?></td>
                    <td><?= htmlspecialchars($row['stok']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($row['id_buku']) ?>" class="edit">Edit</a>
                        <a href="hapus.php?id=<?= urlencode($row['id_buku']) ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>