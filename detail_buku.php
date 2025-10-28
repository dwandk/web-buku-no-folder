<?php
session_start();
require 'function.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$user_role = $_SESSION['role_id'];



$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id === 0) {
    header("Location: beranda.php");
    exit;
}


$book_data = query("SELECT * FROM books WHERE id = $book_id LIMIT 1");
if (empty($book_data)) {
    header("Location: beranda.php");
    exit;
}
$book = $book_data[0];


$reviews = query("
    SELECT r.*, u.username 
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.book_id = $book_id
    ORDER BY r.created_at DESC
");


$result = mysqli_query($conn, "SELECT AVG(rating) AS avg_rating FROM reviews WHERE book_id = $book_id");
$avg = mysqli_fetch_assoc($result);
$avg_rating = $avg['avg_rating'] ? number_format($avg['avg_rating'], 1) : "0";
$rounded_rating = round($avg['avg_rating'] ?? 0);



if (isset($_POST['submit_review'])) {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);


    $comment_safe = mysqli_real_escape_string($conn, $comment);

    if ($rating >= 1 && $rating <= 5) {
        $query_insert = "
            INSERT INTO reviews (book_id, user_id, rating, comment, created_at)
            VALUES ('$book_id', '$user_id', '$rating', '$comment_safe', NOW())
        ";

        if (mysqli_query($conn, $query_insert)) {
            header("Location: detail_buku.php?id=$book_id");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($book['title']); ?> - Detail Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex-grow: 1;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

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

    <main class="container mx-auto px-6 lg:px-4 py-10">
        <a href="beranda.php" class="text-blue-600 hover:text-blue-700 hover:underline mb-6 inline-block text-base font-medium">← Kembali ke Daftar Buku</a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-12 bg-white p-8 rounded-2xl shadow-xl">

            <div class="lg:col-span-1 flex flex-col items-center">
                <img src="img/<?= htmlspecialchars($book['cover_image']); ?>"
                    alt="<?= htmlspecialchars($book['title']); ?>"
                    class="w-full max-w-xs rounded-2xl shadow-2xl object-cover border-4 border-gray-100 transform hover:scale-[1.01] transition duration-300">

                <div class="flex flex-col items-center mt-6 p-4 bg-gray-50 rounded-xl w-full">
                    <p class="text-xs text-gray-500 font-semibold uppercase">Rata-rata Rating</p>
                    <p class="text-5xl font-extrabold text-gray-900 my-2"><?= $avg_rating; ?></p>
                    <div class="text-xl text-yellow-500">
                        <?= str_repeat("⭐", $rounded_rating); ?>
                        <?= str_repeat("☆", 5 - $rounded_rating); ?>
                    </div>
                    <span class="text-sm text-gray-600 mt-2">
                        dari total <?= count($reviews); ?>
                    </span>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 leading-tight">
                    <?= htmlspecialchars($book['title']); ?>
                </h1>

                <div class="flex flex-wrap gap-x-6 gap-y-2 text-md text-gray-600 mb-8 pb-4 border-b">
                    <p>Penulis: <span class="font-semibold text-gray-800"><?= htmlspecialchars($book['author']); ?></span></p>
                    <p>Genre: <span class="font-semibold text-gray-800"><?= htmlspecialchars($book['genre']); ?></span></p>
                </div>

                <h3 class="text-2xl font-bold text-gray-800 mb-3">Sinopsis</h3>
                <p class="text-gray-700 leading-relaxed mb-10 text-justify border-b pb-2">
                    <?= nl2br(htmlspecialchars($book['description'])); ?>
                </p>

                <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                    <h3 class="text-2xl font-bold text-black-600 mb-5">Tulis Ulasan Anda</h3>
                    <form method="POST" class="space-y-4">
                        <div>
                            <label for="rating" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Rating</label>
                            <select id="rating" name="rating" required class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="" disabled selected>Pilih rating...</option>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i; ?>"><?= str_repeat("⭐", $i); ?> (<?= $i; ?>/5)</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div>
                            <label for="comment" class="block text-sm font-semibold text-gray-700 mb-2">Komentar/Ulasan</label>
                            <textarea id="comment" name="comment" rows="4" class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Bagikan kesan Anda tentang buku ini..." required></textarea>
                        </div>

                        <button type="submit" name="submit_review" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition shadow-md">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 mt-16 mb-8 border-b pb-3">Ulasan Pembaca Lain</h2>

        <?php if (!empty($reviews)): ?>
            <div class="space-y-6">
                <?php foreach ($reviews as $review): ?>
                    <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition duration-300">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-2 pb-2 border-b">
                            <div>
                                <p class="font-bold text-lg text-gray-800">@<?= htmlspecialchars($review['username']); ?></p>
                                <p class="text-sm text-yellow-600 mt-1">
                                    Rating: <span class="text-lg"><?= str_repeat("⭐", $review['rating']); ?></span>
                                </p>
                            </div>
                            <span class="text-xs text-gray-500 mt-2 sm:mt-0">
                                Dibuat pada: <?= date("d F Y", strtotime($review['created_at'])); ?>
                            </span>
                        </div>
                        <p class="text-gray-700 leading-relaxed mt-2"><?= htmlspecialchars($review['comment']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded-lg">
                <p>Belum ada ulasan untuk buku ini. Jadilah yang pertama untuk membagikan pendapat Anda!</p>
            </div>
        <?php endif; ?>

    </main>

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