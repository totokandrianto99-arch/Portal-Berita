<?php
include 'config/config.php';
include 'includes/header-index.php';

$data = mysqli_query($conn,
"SELECT berita.*, kategori.nama_kategori 
 FROM berita JOIN kategori ON berita.id_kategori = kategori.id
 ORDER BY tanggal_terbit DESC");
?>

<h1 class="text-2xl font-bold mb-6">Berita Terbaru</h1>

<div class="grid md:grid-cols-3 gap-6">
<?php while ($row = mysqli_fetch_assoc($data)) : ?>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-bold text-lg mb-2"><?= $row['judul']; ?></h3>
        <p class="text-sm text-gray-500 mb-2"><?= $row['nama_kategori']; ?></p>
        <a href="berita.php?id=<?= $row['id']; ?>"
           class="text-blue-600 hover:underline">
           Baca Selengkapnya →
        </a>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
