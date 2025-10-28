<?php
session_start();
require_once 'function.php';


if (isset($_COOKIE['login']) && $_COOKIE['login'] == 'true') {
    $_SESSION['login'] = true;
}


if (isset($_SESSION["login"])) {
    if ($_SESSION["role_id"] == 1) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: beranda.php");
    }
    exit;
}

// Jalankan login hanya jika tombol diklik
if (isset($_POST["login"])) {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : '';
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["role_id"] = $row["role_id"];
            $_SESSION["login"] = true;


            if (isset($_POST["remember"])) {
                setcookie('login', 'true', time() + 60);
            }


            if ($row["role_id"] == 1) {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: beranda.php");
            }

            exit;
        }
    }

    $error = true;
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Readly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
                    <a href="index.php" class="text-blue-600 font-medium">Beranda</a>
                    <a href="review.php" class="text-gray-600 hover:text-blue-600 transition">Review Terbaru</a>
                    <a href="tentang.php" class="text-gray-600 hover:text-blue-600 transition">Tentang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="py-12 md:py-10">
        <div class="container mx-auto px-4">
            <div class="max-w-md mx-auto">

                <!-- Login Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
                        <p class="text-gray-600">Masuk ke akun Readly Anda</p>
                    </div>

                    <div id="error-alert" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                        <span id="error-message">Username atau password salah!</span>
                    </div>

                    <form action="" method="POST" class="space-y-5">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>
                            <input
                                type="text"
                                id="email"
                                name="email"
                                required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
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
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="Masukkan password">
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center">
                                <input
                                    id="remember"
                                    name="remember"
                                    type="checkbox"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="remember" class="ml-2 text-gray-700">
                                    Ingat saya
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            name="login"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-lg">
                            Masuk
                        </button>
                        <div class="text-center text-sm text-gray-600">
                            Belum punya akun?
                            <a href="register.php" class="text-blue-600 hover:text-blue-700 font-medium">
                                Daftar sekarang
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        function showError(message) {
            const errorAlert = document.getElementById('error-alert');
            const errorMessage = document.getElementById('error-message');
            errorMessage.textContent = message;
            errorAlert.classList.remove('hidden');
        }
    </script>
</body>

</html>

// Upload github
// 1. git init
// 2. git add .
// 3. git commit -m "commit"
// 4. git branch -M main
// 5. git remote add origin https:github.com/username/nama-repo.git
// 6. git push -u origin main