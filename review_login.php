<?php
session_start();
require 'function.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: review.php');
    exit;
}

// Ambil data user dari session
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$user_role = $_SESSION['role_id'];

// --- Pagination + Search ---
$limit = 6; // tampil 6 buku per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Keyword pencarian
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

// Ambil data buku sesuai pencarian dan halaman
$books = getBooksPaginated($limit, $offset, $keyword);
$total_books = countAllBooks($keyword);
$total_pages = ceil($total_books / $limit);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Readly - Platform Review Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: #667eea;
        }

        .book-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar-->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-gray-800">Readly</h1>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="beranda.php" class="text-gray-600 hover:text-blue-600 transition">Beranda</a>
                    <a href="beranda.php" class="text-blue-600 font-medium">Review Buku</a>
                </div>

                <div class="flex items-center space-x-3">


                    <!-- User Dropdown -->
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold"><?php echo strtoupper(substr($username, 0, 1)); ?></span>
                            </div>
                            <span class="font-medium"><?php echo htmlspecialchars($username); ?></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="dropdown" class="dropdown absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 border border-gray-200">
                            <?php if ($user_role === 'admin'): ?>
                                <a href="admin_dashboard.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Admin Dashboard</span>
                                    </div>
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                            <?php endif; ?>
                            <a href="dashboard.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </div>
                            </a>
                            <div class="border-t border-gray-200 my-1"></div>
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Logout</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-10">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Search Bar -->
                <form action="" method="GET" class="bg-white rounded-lg shadow-xl p-2 flex items-center max-w-2xl mx-auto">
                    <svg class="w-6 h-6 text-gray-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($keyword ?? ''); ?>"
                        placeholder="Cari judul buku, penulis, atau genre..."
                        class="flex-1 px-4 py-3 text-gray-800 outline-none bg-transparent">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>


    <!-- Reviews Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-3xl font-bold text-gray-800">Review Terbaru</h3>
                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
            </div>
            <?php
            ?>

            <?php
            // $books = getAllBooks();
            ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($books as $row) : ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                        <!-- Gambar buku -->
                        <img src="img/<?= htmlspecialchars($row['cover_image']); ?>"
                            alt="<?= htmlspecialchars($row["title"]); ?>"
                            class="w-full h-64 object-cover">

                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                <a href="detail_buku.php?id=<?= $row['id']; ?>"
                                    class="text-blue-600 hover:underline hover:text-blue-800 transition">
                                    <?= htmlspecialchars($row["title"]); ?>
                                </a>
                            </h3>

                            <p class="text-sm text-gray-500 mb-2">
                                <?= htmlspecialchars($row["author"]); ?>
                            </p>

                            <!-- Rating -->
                            <div class="flex items-center mb-3 text-yellow-400">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= round($row["avg_rating"])): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.781 
                                1.402 8.173L12 18.896l-7.336 3.868 
                                1.402-8.173L.132 9.21l8.2-1.192z" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11.049 2.927l1.518 4.674a1 1 0 00.95.69h4.911
                                    c.969 0 1.371 1.24.588 1.81l-3.975 2.889a1 1 0 
                                    00-.364 1.118l1.518 4.674L12 17.77l-3.975 2.89
                                    1.518-4.674a1 1 0 00-.364-1.118L5.204 10.1
                                    c-.783-.57-.38-1.81.588-1.81h4.911
                                    a1 1 0 00.95-.69l1.518-4.674z" />
                                        </svg>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <span class="ml-2 text-sm text-gray-600"><?= number_format($row["avg_rating"], 1); ?>/5</span>
                            </div>

                            <!-- Deskripsi -->
                            <p class="text-gray-600 text-sm mb-3 line-clamp-3">
                                <?= htmlspecialchars(substr($row["description"], 0, 100)); ?>...
                            </p>

                            <!-- Footer -->
                            <div class="flex justify-between items-center text-sm text-gray-500 border-t pt-2">
                                <span class="flex items-center gap-1">
                                    💬 <?= $row["total_reviews"]; ?>
                                </span>
                                <span><?= date("d M Y", strtotime($row["created_at"])); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Pagination -->
        <div class="flex justify-center mt-10 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1; ?>&search=<?= urlencode($keyword); ?>"
                    class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300">&laquo;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i; ?>&search=<?= urlencode($keyword); ?>"
                    class="px-3 py-2 rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                    <?= $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1; ?>&search=<?= urlencode($keyword); ?>"
                    class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300">&raquo;</a>
            <?php endif; ?>
        </div>

    </section>





    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-6">
        <div class="container mx-auto px-4 text-center">
            <h4 class="text-white font-bold text-lg mb-2">Readly</h4>
            <p class="text-sm mb-4">Temukan dan bagikan ulasan buku favoritmu.</p>
            <p class="text-xs text-gray-500">&copy; 2025 Readly. All rights reserved.</p>
        </div>
    </footer>

</body>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('dropdown');
        dropdown.classList.toggle('hidden');
    }

    // Tutup dropdown kalau klik di luar area
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('dropdown');
        const button = e.target.closest('button[onclick="toggleDropdown()"]');
        if (!button && !e.target.closest('#dropdown')) {
            dropdown.classList.add('hidden');
        }
    });
</script>


</html>