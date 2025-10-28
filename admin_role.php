<?php
session_start();
require 'function.php';

// pastikan admin
if (!isset($_SESSION['login']) || $_SESSION['role_id'] != 1) {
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
$role = $_SESSION['role_id'];


// kalau admin klik tombol update
if (isset($_POST['update_role'])) {
    if (updateUserRole($_POST['user_id'], $_POST['role_id'])) {
        echo "<script>alert('Role berhasil diubah!'); window.location='admin_role.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal ubah role!');</script>";
    }
}

$users = getAllUsers();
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
                    <a href="admin_dashboard.php" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100">
                        Dashboard
                    </a>
                    <a href="admin_role.php" class="flex items-center gap-2 p-2 rounded-lg bg-indigo-100 text-indigo-600 font-medium">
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

            <h1 class="text-3xl font-bold text-blue-600 mb-6">Manajemen Role Pengguna</h1>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <table class="w-full border-collapse text-left">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Username</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Role</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3"><?= $user['id'] ?></td>
                                <td class="p-3"><?= htmlspecialchars($user['username']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($user['role_name']) ?></td>
                                <td class="p-3">
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" class="flex items-center gap-2">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <select name="role_id" class="border rounded-lg px-2 py-1 text-sm">
                                                <option value="1" <?= $user['role_id'] == 1 ? 'selected' : '' ?>>Admin</option>
                                                <option value="2" <?= $user['role_id'] == 2 ? 'selected' : '' ?>>User</option>
                                            </select>
                                            <button
                                                name="update_role"
                                                class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-indigo-700 text-sm">
                                                Simpan
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm">Tidak bisa ubah diri sendiri</span>
                                    <?php endif; ?>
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