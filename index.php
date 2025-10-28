<?php
session_start();

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if ($_SESSION['role_id'] == 1) {
        // Admin
        header("Location: admin_dashboard.php");
        exit;
    } else {
        // User biasa
        header("Location: beranda.php");
        exit;
    }
}
?>

<?php
require 'function.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookReviewHub - Platform Review Buku Online</title>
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
                    <a href="#" class="text-blue-600 font-medium">Beranda</a>
                    <a href="review.php" class="text-gray-600 hover:text-blue-600 transition">Review Terbaru</a>
                    <a href="tentang.php" class="text-gray-600 hover:text-blue-600 transition">Tentang</a>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="login.php" class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition">
                        Masuk
                    </a>
                    <a href="register.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-5xl font-bold mb-6">Temukan & Bagikan Review Buku Terbaik</h2>
                <p class="text-xl mb-8 text-blue-100">Platform komunitas pembaca untuk berbagi pendapat, menemukan buku baru, dan terhubung dengan sesama book lover</p>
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
            $books = array_slice(getAllBooks(), 0, 3);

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
                                <?= htmlspecialchars($row["title"]); ?>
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
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-blue-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-4xl font-bold mb-4">Siap Berbagi Review Anda?</h3>
            <p class="text-xl mb-8 text-blue-100">Bergabunglah dengan komunitas pembaca dan mulai berbagi pendapat tentang buku favorit Anda</p>
            <a href="register.php" class="inline-block px-8 py-4 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                Mulai Sekarang - Gratis!
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-6">
        <div class="container mx-auto px-4 text-center">
            <h4 class="text-white font-bold text-lg mb-2">Readly</h4>
            <p class="text-sm mb-4">Temukan dan bagikan ulasan buku favoritmu.</p>
            <p class="text-xs text-gray-500">&copy; 2025 andika. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>