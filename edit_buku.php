<?php
session_start();
require 'function.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['login']) || $_SESSION['role_id'] != 1) {
    header('Location: login.php');
    exit;
}

// Ambil data buku berdasarkan ID
$id = $_GET['id'];
$book = getBookById($id);

// Proses ketika form disubmit
if (isset($_POST['edit'])) {
    if (updateBook($_POST) > 0) {
        echo "<script>
                alert('Buku berhasil diperbarui!');
                window.location='admin_kelola.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Tidak ada perubahan atau gagal memperbarui.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku — Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="max-w-3xl mx-auto py-12">
        <h1 class="text-3xl font-bold text-indigo-700 mb-8 text-center">
            Edit Buku
        </h1>

        <form method="POST" enctype="multipart/form-data"
            class="bg-white shadow-lg rounded-xl p-8 space-y-5">

            <!-- Hidden fields -->
            <input type="hidden" name="id" value="<?= htmlspecialchars($book['id']); ?>">
            <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($book['cover_image']); ?>">

            <!-- Judul Buku -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Buku</label>
                <input type="text" name="title"
                    value="<?= htmlspecialchars($book['title']); ?>"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    required>
            </div>

            <!-- Penulis -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis</label>
                <input type="text" name="author"
                    value="<?= htmlspecialchars($book['author']); ?>"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Genre -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Genre</label>
                <input type="text" name="genre"
                    value="<?= htmlspecialchars($book['genre']); ?>"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"><?= htmlspecialchars($book['description']); ?></textarea>
            </div>

            <!-- Gambar Saat Ini -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gambar Saat Ini</label>
                <?php if (!empty($book['cover_image'])): ?>
                    <img src="img/<?= htmlspecialchars($book['cover_image']); ?>" alt="Cover"
                        class="w-32 h-auto rounded-lg border mb-3">
                <?php else: ?>
                    <p class="text-sm text-gray-500 italic">Tidak ada gambar</p>
                <?php endif; ?>
            </div>

            <!-- Ganti Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ganti Gambar (opsional)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center pt-4">
                <a href="admin_kelola.php"
                    class="text-gray-500 hover:text-gray-700 hover:underline transition">
                    ← Kembali
                </a>
                <button type="submit" name="edit"
                    class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>

</html>