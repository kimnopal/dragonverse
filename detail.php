<?php
include 'includes/config.php';
$koneksi = getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$film = null;

if ($id > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM film WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $film = $result->fetch_assoc();
    }
    $stmt->close();
}
$koneksi->close();

if (!$film) {
    header("Location: index.php");
    exit;
}

// --- LOGIKA PENGOLAHAN TRAILER (DENGAN AUTOPLAY & MUTE OPTIMIZED) ---
$embed_url = '';
if ($film['link_trailer']) {
    $trailer_url = htmlspecialchars($film['link_trailer']);

    // 1. Konversi URL ke format embed standar
    $embed_url = str_replace('watch?v=', 'embed/', $trailer_url);

    // 2. Membersihkan URL dari query string yang tidak perlu (lebih kuat)
    $parts = parse_url($embed_url);

    // 3. Rekonstruksi URL dasar dengan protokol HTTPS
    $base_url = 'https://' . $parts['host'] . $parts['path'];

    // 4. Menambahkan parameter Autoplay, Mute, Loop, dan Playlist
    //    Ini adalah konfigurasi paling agresif agar Autoplay berfungsi
    $video_id = basename($parts['path']);
    $embed_url = $base_url . '?autoplay=1&mute=1&rel=0&loop=1&playlist=' . $video_id;
}
// ---------------------------------

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail | <?php echo htmlspecialchars($film['judul']); ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dragon-dark': '#0d1321',
                        'dragon-darker': '#03071e',
                        'card-dark': '#141414',
                        'text-light': '#ececec',
                        'accent-gold': '#ffd700',
                        'accent-orange': '#ff8c00',
                        'accent-red': '#b22222',
                        'action-btn': '#e50914',
                    },
                    fontFamily: {
                        'display': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #03071e 0%, #0d1321 50%, #03071e 100%);
        }

        /* Animated Gold Border */
        .gold-border-card {
            position: relative;
            background: #141414;
            border-radius: 1rem;
        }

        .gold-border-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 1rem;
            padding: 2px;
            background: linear-gradient(135deg, #ffd700, #ff8c00, #ffd700, #b8860b, #ffd700);
            background-size: 300% 300%;
            animation: borderGlow 4s ease infinite;
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            z-index: -1;
        }

        @keyframes borderGlow {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        /* Gold Border for Trailer */
        .trailer-container {
            position: relative;
            border: 2px solid #ffd700;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.15);
        }

        /* Rating Fire Animation */
        .rating-naga span {
            font-size: 2rem;
            cursor: pointer;
            filter: grayscale(100%);
            transition: all 0.3s ease;
            display: inline-block;
        }

        .rating-naga span:hover {
            transform: scale(1.2);
            filter: grayscale(0%);
        }

        .rating-naga span.rated {
            filter: grayscale(0%);
            animation: fireGlow 1s ease infinite alternate;
        }

        @keyframes fireGlow {
            from {
                filter: drop-shadow(0 0 2px #ff6b00);
            }

            to {
                filter: drop-shadow(0 0 8px #ff6b00);
            }
        }

        /* Section Underline */
        .section-title {
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, #ffd700, transparent);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #03071e;
        }

        ::-webkit-scrollbar-thumb {
            background: #ffd700;
            border-radius: 4px;
        }
    </style>
</head>

<body class="min-h-screen text-[#ececec]">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-gradient-to-r from-[#03071e] via-[#0d1321] to-[#03071e] px-6 md:px-12 py-4 shadow-[0_4px_30px_rgba(0,0,0,0.8)] border-b border-gray-800/50">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3 group">
                <span class="text-3xl md:text-4xl">🐉</span>
                <h1 class="text-[#ffd700] text-xl md:text-2xl lg:text-3xl uppercase tracking-wider font-black drop-shadow-[0_0_15px_rgba(255,215,0,0.4)] group-hover:drop-shadow-[0_0_25px_rgba(255,215,0,0.6)] transition-all">
                    THE GREAT DRAGON THEATRE
                </h1>
            </a>
            <a href="index.php" class="px-5 py-2.5 bg-gradient-to-r from-red-700 to-red-900 border border-red-600/50 rounded-lg text-white text-sm font-semibold hover:from-red-600 hover:to-red-800 hover:shadow-[0_0_20px_rgba(185,28,28,0.5)] transition-all duration-300">
                Kembali Ke Daftar
            </a>
        </div>
    </header>

    <main class="max-w-[1200px] mx-auto px-6 md:px-8 py-10">
        <!-- Movie Title -->
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-8 leading-tight">
            <?php echo htmlspecialchars($film['judul']); ?>
        </h1>

        <!-- Trailer Section -->
        <?php if ($embed_url): ?>
            <div class="trailer-container mb-10">
                <div class="relative w-full pb-[56.25%] h-0 overflow-hidden bg-black">
                    <iframe
                        class="absolute top-0 left-0 w-full h-full border-none"
                        src="<?php echo $embed_url; ?>"
                        title="Trailer Film <?php echo htmlspecialchars($film['judul']); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        <?php endif; ?>

        <!-- Movie Detail Card -->
        <div class="gold-border-card p-8 md:p-10 lg:p-12">
            <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
                <!-- Poster -->
                <div class="flex-shrink-0 flex justify-center lg:justify-start">
                    <div class="relative">
                        <img src="assets/images/<?php echo htmlspecialchars($film['gambar_poster']); ?>"
                            alt="Poster <?php echo htmlspecialchars($film['judul']); ?>"
                            class="w-[280px] md:w-[300px] lg:w-[320px] h-auto rounded-lg shadow-[0_10px_40px_rgba(0,0,0,0.6)] border-[3px] border-[#ffd700]">
                        <!-- Poster Glow Effect -->
                        <div class="absolute inset-0 rounded-lg shadow-[0_0_40px_rgba(255,215,0,0.15)] pointer-events-none"></div>
                    </div>
                </div>

                <!-- Movie Info -->
                <div class="flex-1 min-w-0">
                    <!-- Tags/Badges -->
                    <div class="flex flex-wrap gap-3 mb-8">
                        <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 rounded-full font-semibold text-sm text-white shadow-lg">
                            <?php echo htmlspecialchars($film['durasi']); ?>
                        </span>
                        <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 rounded-full font-semibold text-sm text-white shadow-lg">
                            <?php echo htmlspecialchars($film['genre']); ?>
                        </span>
                        <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 rounded-full font-semibold text-sm text-white shadow-lg">
                            <?php echo htmlspecialchars($film['rating_usia']); ?>
                        </span>
                        <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 rounded-full font-bold text-sm text-white shadow-lg">
                            Harga Tiket: Rp <?php echo number_format($film['harga_tiket'], 0, ',', '.'); ?>
                        </span>
                    </div>

                    <!-- Rating Section -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg md:text-xl font-semibold text-white mb-4">
                            Nilai Film Ini (Kekuatan Naga)
                        </h3>
                        <div id="rating-container" class="rating-naga flex gap-1">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span data-value="<?php echo $i; ?>" class="select-none">🔥</span>
                            <?php endfor; ?>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">(Tersimpan di sesi Anda)</p>
                    </div>

                    <!-- Synopsis Section -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg md:text-xl font-semibold text-white mb-4">
                            Sinopsis
                        </h3>
                        <p class="text-gray-400 text-sm md:text-base leading-relaxed text-justify">
                            <?php echo nl2br(htmlspecialchars($film['deskripsi'])); ?>
                        </p>
                    </div>

                    <!-- Schedule Section -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg md:text-xl font-semibold text-white mb-4">
                            Jadwal Tayang Hari Ini (Status: <?php echo htmlspecialchars($film['status_tayang']); ?>)
                        </h3>
                        <p class="text-[#ffd700] font-bold text-lg">
                            <?php echo htmlspecialchars($film['jadwal_tayang']); ?>
                        </p>
                    </div>

                    <!-- YouTube Button -->
                    <?php if ($film['link_trailer']): ?>
                        <a href="<?php echo htmlspecialchars($film['link_trailer']); ?>"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 rounded-lg font-semibold text-white shadow-lg hover:shadow-[0_0_25px_rgba(220,38,38,0.5)] transition-all duration-300 group">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                            Tonton Trailer di YouTube
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Logika Rating menggunakan Local Storage
        const filmId = <?php echo json_encode($id); ?>;
        const ratingContainer = document.getElementById('rating-container');
        const stars = ratingContainer.querySelectorAll('span');
        const storageKey = 'film_rating_' + filmId;

        // Ambil rating tersimpan
        const savedRating = localStorage.getItem(storageKey);
        if (savedRating) {
            updateRatingDisplay(parseInt(savedRating));
        }

        // Event Listener untuk Rating
        stars.forEach(star => {
            star.addEventListener('click', () => {
                const value = parseInt(star.dataset.value);
                localStorage.setItem(storageKey, value);
                updateRatingDisplay(value);

                // Custom toast notification instead of alert
                showToast('Anda memberi ' + value + ' Naga Terbang! 🔥');
            });
            star.addEventListener('mouseover', () => {
                const value = parseInt(star.dataset.value);
                updateRatingDisplay(value);
            });
            star.addEventListener('mouseout', () => {
                const currentRating = localStorage.getItem(storageKey) || 0;
                updateRatingDisplay(parseInt(currentRating));
            });
        });

        function updateRatingDisplay(rating) {
            stars.forEach(star => {
                if (parseInt(star.dataset.value) <= rating) {
                    star.classList.add('rated');
                } else {
                    star.classList.remove('rated');
                }
            });
        }

        // Toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-8 left-1/2 -translate-x-1/2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-lg shadow-2xl z-50 animate-bounce';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s';
                setTimeout(() => toast.remove(), 500);
            }, 2500);
        }
    </script>
</body>

</html>