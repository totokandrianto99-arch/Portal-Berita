<?php 
include '../includes/auth.php'; 
include '../includes/header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Dashboard Admin</h2>

    <div class="flex gap-4">
        <a href="berita/index.php"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
           Kelola Berita
        </a>
        <a href="kategori/index.php"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
           Kelola Kategori
        </a>
        <a href="logout.php"
           class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
           Logout
        </a>
    </div>
</div>

</body>
</html>
