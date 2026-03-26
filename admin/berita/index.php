<?php
session_start();
include '../../config/config.php';
include '../../includes/header.php';

// Ambil semua berita dengan kategori
$data = mysqli_query($conn, "SELECT berita.*, kategori.nama_kategori FROM berita JOIN kategori ON berita.id_kategori=kategori.id ORDER BY tanggal_terbit DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Daftar Berita</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-6 px-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Berita</h1>
    <a href="tambah.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah Berita</a>
    
    <table class="w-full mt-4 border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">ID</th>
                <th class="border p-2">Judul</th>
                <th class="border p-2">Kategori</th>
                <th class="border p-2">Tanggal Terbit</th>
                <th class="border p-2">Gambar</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td class="border p-2"><?= $row['id']; ?></td>
                    <td class="border p-2"><?= $row['judul']; ?></td>
                    <td class="border p-2"><?= $row['nama_kategori']; ?></td>
                    <td class="border p-2"><?= $row['tanggal_terbit']; ?></td>
                    <td class="border p-2">
                        <?php if($row['gambar']): ?>
                            <img src="../../uploads/<?= $row['gambar']; ?>" class="w-20 h-20 object-cover rounded">
                        <?php endif; ?>
                    </td>
                    <td class="border p-2 space-x-2">
                        <a href="edit.php?id=<?= $row['id']; ?>" class="text-blue-600 hover:underline">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600 hover:underline">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>


<?php include '../../includes/footer.php'; ?>
</body>
</html>
