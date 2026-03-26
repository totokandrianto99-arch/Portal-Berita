<?php
include 'config/config.php';
include 'includes/header-index.php';

$id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT berita.*, kategori.nama_kategori FROM berita JOIN kategori ON berita.id_kategori=kategori.id WHERE berita.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$berita = $result->fetch_assoc();

if(!$berita){
    echo "<p class='text-red-500'>Berita tidak ditemukan.</p>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="w-full max-w-[800px] mx-auto mt-8 px-4">
    <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($berita['judul']); ?></h1>
    <p class="text-gray-500 mb-4"><?= $berita['nama_kategori']; ?> | <?= date('d M Y', strtotime($berita['tanggal_terbit'])); ?></p>
    
    <?php if($berita['gambar']): ?>
        <img src="uploads/<?= $berita['gambar']; ?>" class="w-full mb-4 rounded shadow">
    <?php endif; ?>
    
    <p class="text-gray-800"><?= nl2br(htmlspecialchars($berita['isi_berita'])); ?></p>
</div>

<?php include 'includes/footer.php'; ?>
