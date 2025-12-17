<?php
// layout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika halaman tidak ditentukan, gunakan default
if (!isset($halaman)) {
    $halaman = "index_content.php";  
}

// Judul halaman
$title = isset($page_title) ? $page_title : "LaundryApp";

// Path file konten
$file_path = __DIR__ . "/" . $halaman;
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width-width, initial-scale=1">
    <title><?= htmlspecialchars($title); ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS tambahan -->
    <link rel="stylesheet" href="/laundry/assets/css/style.css">
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">

            <!-- Logo -->
            <a href="/laundry/index.php" class="text-xl font-bold text-indigo-600">
                LaundryApp
            </a>

            <!-- Menu -->
            <div class="flex items-center gap-4">
                <?php if (!empty($_SESSION['user'])): ?>
                    <span class="text-sm text-gray-700">
                        Halo, <?= htmlspecialchars($_SESSION['user']['name']); ?>
                    </span>

                    <?php if ($_SESSION['user']['role'] === "admin"): ?>
                        <a href="/laundry/admin/dashboard.php"
                           class="px-3 py-1 text-sm bg-indigo-600 text-white rounded">
                            Admin
                        </a>
                    <?php endif; ?>

                    <a href="/laundry/logout.php"
                       class="px-3 py-1 text-sm bg-red-500 text-white rounded">
                        Logout
                    </a>

                <?php else: ?>
                    <a href="/laundry/login.php"
                       class="px-3 py-1 text-sm bg-blue-600 text-white rounded">
                        Login
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="container mx-auto px-4 py-6">

        <?php
        if (file_exists($file_path)) {
            include $file_path;
        } else {
            echo "<div class='text-red-600 font-semibold text-center'>Halaman tidak ditemukan.</div>";
        }
        ?>

    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-gray-300 mt-8">
        <div class="container mx-auto px-4 py-6 text-center">

            <p class="text-sm">
                &copy; <?= date("Y"); ?> 
                <span class="font-semibold text-white">LaundryApp</span> — Sistem Pengelolaan Laundry
            </p>

            <p class="text-xs text-gray-400 mt-1">
                Dibuat dengan ❤️ sebagai tugas UTS
            </p>

        </div>
    </footer>

</body>
</html>
