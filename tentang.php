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


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: #667eea;
        }

        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: #667eea;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-gray-800">Readly</h1>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600 transition">Beranda</a>
                    <a href="review.php" class="text-gray-600 hover:text-blue-600 transition">Review Terbaru</a>
                    <a href="#" class="text-blue-600 font-medium">Tentang</a>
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
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-5xl font-bold mb-6">Tentang Readly</h2>
                <p class="text-xl text-blue-100">Platform komunitas pembaca Indonesia yang menghubungkan pecinta buku dari seluruh nusantara</p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h3 class="text-4xl font-bold text-gray-800 mb-4">Misi Kami</h3>
                    <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto mb-6"></div>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-8">
                        <h4 class="text-2xl font-bold text-gray-800 mb-4">Membangun Komunitas</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Menciptakan ruang bagi para pembaca untuk saling berbagi pengalaman, rekomendasi, dan diskusi mendalam tentang buku-buku favorit mereka.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8">
                        <h4 class="text-2xl font-bold text-gray-800 mb-4">Menginspirasi Literasi</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Mendorong budaya membaca di Indonesia dengan menyediakan review berkualitas yang membantu pembaca menemukan buku yang tepat untuk mereka.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-8">
                        <h4 class="text-2xl font-bold text-gray-800 mb-4">Review Terpercaya</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Menyajikan ulasan yang jujur, objektif, dan berkualitas dari komunitas pembaca yang passionate dan dapat dipercaya.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl p-8">
                        <h4 class="text-2xl font-bold text-gray-800 mb-4">Platform Mudah</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Menyediakan platform yang user-friendly dan mudah diakses untuk berbagi review, memberikan rating, dan berinteraksi dengan pembaca lain.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-6">
                    <h3 class="text-4xl font-bold text-gray-800 mb-4">Cerita Kami</h3>
                </div>

                <div class="bg-white rounded-2xl p-8 md:p-4">
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        Readly lahir dari kecintaan kami terhadap buku dan keinginan untuk membangun komunitas pembaca yang solid di Indonesia. Kami percaya bahwa setiap buku memiliki cerita, dan setiap pembaca memiliki perspektif unik yang layak dibagikan.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        Berawal dari sebuah grup kecil pembaca yang sering berkumpul untuk membahas buku, kami menyadari betapa berharganya rekomendasi dari sesama pembaca. Review yang jujur dan detail dapat membantu orang menemukan buku yang benar-benar sesuai dengan minat mereka.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Hari ini, Readly telah berkembang menjadi platform yang menghubungkan ribuan pembaca di seluruh Indonesia. Kami terus berkomitmen untuk menyediakan ruang yang nyaman, inklusif, dan inspiratif bagi siapa saja yang mencintai buku.
                    </p>
                </div>
            </div>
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