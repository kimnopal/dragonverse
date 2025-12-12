<?php
include '../includes/config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Keeper Login</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bg-dark': '#03071e',
                        'card-dark': '#141414',
                        'text-light': '#ececec',
                        'accent-gold': '#ffd700',
                        'accent-red': '#b22222',
                        'action-btn': '#e50914',
                    }
                }
            }
        }
    </script>
</head>
<body class="flex justify-center items-center min-h-screen bg-[#0d0d0d]">
    <div class="bg-[#141414] p-10 rounded-lg shadow-[0_0_25px_rgba(255,215,0,0.2)] w-[350px] text-center border border-[#b22222]">
        <h2 class="border-b-2 border-[#b22222] pb-4 mb-8 text-[#ffd700] text-3xl">🐲 Dragon Keeper Login</h2>
        <?php if ($error): ?>
            <p class="text-red-400 mb-4"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="auth.php" method="POST">
            <div class="mb-6">
                <label for="username" class="block text-[#ffd700] mb-2 text-lg">Username</label>
                <input type="text" id="username" name="username" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-[#ffd700] mb-2 text-lg">Password</label>
                <input type="password" id="password" name="password" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
            </div>
            <button type="submit" class="w-full px-8 py-4 bg-[#b22222] text-white font-bold text-lg uppercase tracking-wide rounded-md transition-all hover:bg-[#ff4500] hover:scale-105 hover:shadow-[0_0_15px_rgba(178,34,34,0.6)]">MASUK KE RUANG NAGA</button>
            <p class="mt-5"><a href="../index.php" class="text-gray-400 hover:text-[#ffd700] transition-colors">Kembali ke Situs Publik</a></p>
        </form>
    </div>
</body>
</html>