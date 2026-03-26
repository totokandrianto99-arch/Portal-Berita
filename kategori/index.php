<?php
include '../config/config.php';
include '../includes/header.php';

$slug = strtolower($_GET['slug'] ?? '');

// Jika slug tidak ada, tampilkan daftar kategori
if(!$slug){
    // Ambil semua kategori
    $result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
    echo "<h1 class='text-2xl font-bold mb-6'>Daftar Kategori</h1>";
    echo "<div class='grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6'>";
    while($row = mysqli_fetch_assoc($result)){
        $link = "index.php?slug=" . $row['slug'];
        echo "<a href='$link' class='bg-white p-4 rounded shadow hover:shadow-lg transition flex items-center justify-center font-bold text-lg'>$row[nama_kategori]</a>";
    }
    echo "</div>";

    include '../includes/footer.php';
    exit;
}

// Jika slug ada, tampilkan berita di kategori
$stmt = $conn->prepare("SELECT id, nama_kategori FROM kategori WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$kategori = $result->fetch_assoc();

if(!$kategori){
    echo "<p class='text-red-500 text-center mt-6'>Kategori tidak ditemukan.</p>";
    include '../includes/footer.php';
    exit;
}

$nama_kategori = $kategori['nama_kategori'];
$kategori_id = $kategori['id'];

// Ambil berita
$stmt2 = $conn->prepare("SELECT * FROM berita WHERE id_kategori = ? ORDER BY tanggal_terbit DESC");
$stmt2->bind_param("i", $kategori_id);
$stmt2->execute();
$data = $stmt2->get_result();
?>

<div class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <h1 class="text-2xl md:text-3xl font-bold mb-6">Kategori: <?= htmlspecialchars($nama_kategori); ?></h1>

    <?php if($data->num_rows == 0): ?>
        <p class="text-gray-500">Belum ada berita di kategori ini.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php while($row = $data->fetch_assoc()): ?>
                <div class="bg-white p-4 rounded shadow hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg mb-2 line-clamp-2"><?= htmlspecialchars($row['judul']); ?></h3>
                        <p class="text-gray-500 text-sm mb-2"><?= date('d M Y', strtotime($row['tanggal_terbit'])); ?></p>
                    </div>
                    <a href="../berita.php?id=<?= $row['id']; ?>" class="mt-auto text-blue-600 hover:underline font-medium">
                        Baca Selengkapnya →
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>
