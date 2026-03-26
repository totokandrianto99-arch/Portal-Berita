<?php
session_start();
include '../config/config.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $admin = mysqli_fetch_assoc($result);

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION['admin'] = $admin['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded shadow-md w-full max-w-sm">
    <h1 class="text-xl font-bold mb-4">Login Admin</h1>

    <?php if(isset($error)) : ?>
        <p class="text-red-500 mb-3"><?= $error; ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <input type="text" name="username" placeholder="Username" class="w-full p-3 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-3 border rounded" required>
        <button type="submit" name="login" class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700 transition">Login</button>
    </form>

    <!-- Tombol Kembali -->
    <a href="/portal-berita/index.php" 
       class="mt-4 block text-center text-gray-700 hover:underline">
       &larr; Kembali ke Beranda
    </a>
</div>
</body>
</html>
