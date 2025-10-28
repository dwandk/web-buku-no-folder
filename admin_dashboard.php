<?php
require 'function.php';
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

// Cek apakah role sesuai (role_id = 1 = admin)
if ($_SESSION['role_id'] != 1) {
    header('Location: beranda.php');
    exit;
}

// Ambil data user dari session
$username = $_SESSION['username'];
$role = $_SESSION['role_id']; // ganti ke role_id, bukan role
?>

<!DOCTYPE html>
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
                    <a href="#" class="flex items-center gap-2 p-2 rounded-lg bg-indigo-100 text-indigo-600 font-medium">
                        Dashboard
                    </a>
                    <a href="admin_role.php" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100">
                        Manajemen Akun
                    </a>
                    <a href="admin_kelola.php" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100">
                        Kelola Buku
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Card Manajemen Role -->
                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-md transition">
                    <h2 class="text-lg font-semibold mb-2">Manajemen Role</h2>
                    <p class="text-gray-600 mb-3">Tambah / edit / hapus artikel.</p>
                    <a href="admin_role.php" class="text-indigo-600 font-medium hover:underline">
                        Buka manajemen role
                    </a>
                </div>

                <!-- Card Kelola Komentar -->
                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-md transition">
                    <h2 class="text-lg font-semibold mb-2">Kelola Komentar</h2>
                    <p class="text-gray-600 mb-3">Review pesan atau komentar dari pengunjung.</p>
                    <a href="admin_kelola.php" class="text-indigo-600 font-medium hover:underline">
                        Lihat komentar →
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>