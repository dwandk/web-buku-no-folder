<?php
session_start();
require 'function.php';

// Cek apakah role sesuai (role_id = 1 = admin)
if ($_SESSION['role_id'] != 1) {
    header('Location: beranda.php');
    exit;
}

// Ambil data user dari session
$username = $_SESSION['username'];
$role = $_SESSION['role_id'];

// hanya admin
if (!isset($_SESSION['login']) || $_SESSION['role_id'] != 1) {
    header('Location: login.php');
    exit;
}

// hapus buku
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if (deleteBook($id) > 0) {
        echo "<script>alert('Buku berhasil dihapus!'); window.location='admin_kelola.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus buku!');</script>";
    }
}

$books = getAllBooksAdmin();
?>


<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-blue-600 mb-8">Admin Dashboard - Readly</h2>

                <nav class="space-y-2">

                    <a href="admin_dashboard.php" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100">
                        Dashboard
                    </a>
                    <a href="admin_role.php" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100">
                        Manajemen Akun
                    </a>
                    <a href="admin_kelola.php" class="flex items-center gap-2 p-2 rounded-lg bg-indigo-100 text-indigo-600 font-medium">
                        Manajemen Buku
                    </a>
                    <a href="logout.php" class="flex items-center gap-2 p-2 rounded-lg text-red-600 hover:bg-red-50">
                        Logout
                    </a>
                </nav>
            </div>

            <!-- User Info -->
            <div class="mt-8 border-t pt-4">
                <div class="flex items-center gap-3">
                    <div class="bg-gray-200 rounded-full w-10 h-10 flex items-center justify-center text-gray-500 text-xl">👤</div>
                    <div>
                        <p class="font-semibold text-gray-700"><?= htmlspecialchars($username); ?></p>
                        <p class="text-sm text-gray-500">Role: <?= htmlspecialchars($role); ?></p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">
            <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
            <p class="text-gray-600 mb-8">
                Selamat datang, <span class="font-semibold"><?= htmlspecialchars($username); ?></span> — role: <?= htmlspecialchars($role); ?>
            </p>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-blue-600">Manajemen Buku</h1>
                <a href="tambah_buku.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">+ Tambah Buku</a>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <table class="w-full border-collapse text-left">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Gambar</th>
                            <th class="p-3">Penulis</th>
                            <th class="p-3">Genre</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $b): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3"><?= $b['id']; ?></td>
                                <td class="p-3"><?= htmlspecialchars($b['title']); ?></td>
                                <td class="p-3">
                                    <?php if (!empty($b['cover_image'])): ?>
                                        <img src="img/<?= htmlspecialchars($b['cover_image']); ?>" alt="cover" class="w-16 h-20 object-cover rounded-md border">
                                    <?php else: ?>
                                        <span class="text-gray-400 italic text-sm">Tidak ada gambar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-3"><?= htmlspecialchars($b['author']); ?></td>
                                <td class="p-3"><?= htmlspecialchars($b['genre']); ?></td>
                                <td class="p-3 flex gap-2">
                                    <a href="edit_buku.php?id=<?= $b['id']; ?>" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-sm">Edit</a>
                                    <a href="?hapus=<?= $b['id']; ?>" onclick="return confirm('Yakin ingin menghapus buku ini?');" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>


        </main>
    </div>
</body>

</html>