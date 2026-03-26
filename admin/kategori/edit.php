<?php
include '../../includes/auth.php';
include '../../config/config.php';

$id = $_GET['id'];
$kat = mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'");
$k = mysqli_fetch_assoc($kat);

if(isset($_POST['update'])){
    $nama = $_POST['nama_kategori'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama)));

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama', slug='$slug' WHERE id='$id'");
    header("Location: index.php");
    exit;
}

include '../../includes/header.php';
?>

<h1 class="text-2xl font-bold mb-4">Edit Kategori</h1>

<form method="post" class="bg-white p-6 rounded shadow max-w-md">
    <label class="block mb-2 font-semibold">Nama Kategori</label>
    <input type="text" name="nama_kategori" class="w-full p-3 border rounded mb-4" value="<?= $k['nama_kategori']; ?>" required>

    <button type="submit" name="update" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Update</button>
    <a href="index.php" class="ml-2 text-gray-700 hover:underline">Batal</a>
</form>

<?php include '../../includes/footer.php'; ?>
