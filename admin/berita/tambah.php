<?php
session_start();
include '../../config/config.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if(isset($_POST['submit'])){
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $id_kategori = $_POST['id_kategori'];
    $penulis = $_POST['penulis'];

    $gambar = '';
    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ''){
        $gambar = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../../uploads/'.$gambar);
    }

    mysqli_query($conn, "INSERT INTO berita (id_kategori, judul, isi_berita, penulis, gambar) 
                         VALUES ('$id_kategori', '$judul', '$isi', '$penulis', '$gambar')");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Berita - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-10 max-w-3xl bg-white p-8 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Tambah Berita</h1>

    <form method="post" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="judul" placeholder="Judul Berita" class="w-full p-3 border rounded" required>
        
        <select name="id_kategori" class="w-full p-3 border rounded" required>
            <option value="" disabled selected>Pilih Kategori</option>
            <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
            <?php endwhile; ?> 
        </select>

        <textarea name="isi" placeholder="Isi Berita" class="w-full p-3 border rounded h-40" required></textarea>
        <input type="text" name="penulis" placeholder="Penulis" class="w-full p-3 border rounded" required>
        <input type="file" name="gambar" class="w-full p-3 border rounded">

        <div class="flex justify-between items-center">
            <a href="index.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
            <button type="submit" name="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
