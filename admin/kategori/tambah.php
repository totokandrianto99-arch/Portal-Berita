<?php
include '../../includes/auth.php';
include '../../config/config.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_kategori'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama)));

    mysqli_query($conn, "INSERT INTO kategori(nama_kategori, slug) VALUES('$nama', '$slug')");
    header("Location: index.php");
    exit;
}

include '../../includes/header.php';
?>

<h1 class="text-2xl font-bold mb-4">Tambah Kategori</h1>

<form method="post" class="bg-white p-6 rounded shadow max-w-md">
    <label class="block mb-2 font-semibold">Nama Kategori</label>
    <input type="text" name="nama_kategori" class="w-full p-3 border rounded mb-4" required>

    <button type="submit" name="simpan" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Simpan</button>
    <a href="index.php" class="ml-2 text-gray-700 hover:underline">Batal</a>
</form>

<?php include '../../includes/footer.php'; ?>
