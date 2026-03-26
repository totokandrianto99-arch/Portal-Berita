<?php
include '../../includes/auth.php';
include '../../config/config.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
include '../../includes/header.php';
?>

<h1 class="text-2xl font-bold mb-4">Kelola Kategori</h1>
<a href="tambah.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition mb-4 inline-block">Tambah Kategori</a>

<table class="w-full bg-white shadow rounded overflow-hidden">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">#</th>
            <th class="p-3 text-left">Nama Kategori</th>
            <th class="p-3 text-left">Slug</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($k = mysqli_fetch_assoc($kategori)) : ?>
        <tr class="border-b hover:bg-gray-100">
            <td class="p-3"><?= $no++; ?></td>
            <td class="p-3"><?= $k['nama_kategori']; ?></td>
            <td class="p-3"><?= $k['slug']; ?></td>
            <td class="p-3">
                <a href="edit.php?id=<?= $k['id']; ?>" class="text-blue-600 hover:underline mr-2">Edit</a>
                <a href="hapus.php?id=<?= $k['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin hapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>
