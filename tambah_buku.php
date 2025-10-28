<?php
session_start();
require 'function.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['login']) || $_SESSION['role_id'] != 1) {
    header('Location: login.php');
    exit;
}

// Tambah buku baru
if (isset($_POST['tambah'])) {
    if (addBook($_POST) > 0) {
        echo "<script>
                alert('Buku berhasil ditambahkan!');
                window.location='admin_kelola.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambah buku!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku — Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="max-w-3xl mx-auto py-12">
        <h1 class="text-3xl font-bold text-indigo-700 mb-8 text-center">
            Tambah Buku Baru
        </h1>

        <form method="POST" enctype="multipart/form-data"
            class="bg-white shadow-lg rounded-xl p-8 space-y-5">

            <!-- Judul Buku -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Buku</label>
                <input type="text" name="title" placeholder="Masukkan judul buku"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    required>
            </div>

            <!-- Penulis -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis</label>
                <input type="text" name="author" placeholder="Nama penulis"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Genre -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Genre</label>
                <input type="text" name="genre" placeholder="Contoh: Fiksi, Sejarah, Sains"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4" placeholder="Tuliskan deskripsi buku"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"></textarea>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Upload Gambar Cover</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center pt-4">
                <a href="admin_kelola.php"
                    class="text-gray-500 hover:text-gray-700 hover:underline transition">
                    ← Kembali
                </a>
                <button type="submit" name="tambah"
                    class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Tambah Buku
                </button>
            </div>
        </form>
    </div>
</body>

</html>