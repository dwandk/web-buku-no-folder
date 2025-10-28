<?php
require 'function.php';

if (isset($_POST["register"])) {
    if (registrasi($_POST) > 0) {
        echo "<script>alert('User berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Pendaftaran gagal: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-600">Readly</a>

            <div class="hidden md:flex items-center space-x-8 font-medium">
                <a href="index.php" class="text-blue-600">Beranda</a>
                <a href="review.php" class="text-gray-600 hover:text-blue-600 transition">Review Terbaru</a>
                <a href="tentang.php" class="text-gray-600 hover:text-blue-600 transition">Tentang</a>
            </div>
        </div>
    </nav>

    <!-- Register Section -->
    <section class="flex items-center justify-center min-h-[80vh] px-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-1">Buat Akun Baru ✨</h2>
                    <p class="text-gray-600">Daftar untuk mulai berbagi review di Readly</p>
                </div>

                <!-- Form -->
                <form action="" method="POST" class="space-y-5">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Masukkan username">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Masukkan email">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Masukkan password">
                    </div>

                    <div>
                        <label for="password2" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>
                        <input
                            type="password"
                            id="password2"
                            name="password2"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Ulangi password">
                    </div>

                    <button
                        type="submit"
                        name="register"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                        Daftar
                    </button>

                    <div class="text-center text-sm text-gray-600">
                        Sudah punya akun?
                        <a href="login.php" class="text-blue-600 hover:text-blue-700 font-medium">
                            Masuk di sini
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

</body>

</html>