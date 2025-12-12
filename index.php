<?php
include 'includes/config.php';
$koneksi = getConnection();

// Fetch featured movies for hero carousel (limit 5)
$featured_query = "SELECT * FROM film ORDER BY id DESC LIMIT 5";
$featured_result = $koneksi->query($featured_query);
$featured_movies = [];
while ($row = $featured_result->fetch_assoc()) {
    $featured_movies[] = $row;
}

// Fetch top 3 trending movies
$trending_query = "SELECT * FROM film ORDER BY id DESC LIMIT 3";
$trending_result = $koneksi->query($trending_query);
$trending_movies = [];
while ($row = $trending_result->fetch_assoc()) {
    $trending_movies[] = $row;
}

// Fetch top rated movies (Paling Teratas) - limit 5
$toprated_query = "SELECT * FROM film ORDER BY id DESC LIMIT 5";
$toprated_result = $koneksi->query($toprated_query);
$toprated_movies = [];
while ($row = $toprated_result->fetch_assoc()) {
    $toprated_movies[] = $row;
}

// Fetch now playing movies (Sedang Tayang) - limit 5
$nowplaying_query = "SELECT * FROM film WHERE status_tayang LIKE '%Regular%' OR status_tayang LIKE '%Premiere%' ORDER BY id DESC LIMIT 5";
$nowplaying_result = $koneksi->query($nowplaying_query);
$nowplaying_movies = [];
while ($row = $nowplaying_result->fetch_assoc()) {
    $nowplaying_movies[] = $row;
}

// If no movies match status filter, get all movies
if (empty($nowplaying_movies)) {
    $nowplaying_query = "SELECT * FROM film ORDER BY id DESC LIMIT 5";
    $nowplaying_result = $koneksi->query($nowplaying_query);
    while ($row = $nowplaying_result->fetch_assoc()) {
        $nowplaying_movies[] = $row;
    }
}

$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐉 The Great Dragon Theatre | Jadwal Fantasi Epik</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dragon-dark': '#0d1321',
                        'dragon-darker': '#03071e',
                        'card-dark': '#1a1a2e',
                        'text-light': '#ececec',
                        'accent-gold': '#ffd700',
                        'accent-orange': '#ff8c00',
                        'accent-red': '#b22222',
                        'action-btn': '#e63946',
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
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #0d1321 0%, #1a1a2e 50%, #0d1321 100%);
        }

        @keyframes flicker {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .flame-icon {
            animation: flicker 1.5s infinite;
        }

        /* Hero Swiper Styles */
        #heroCarousel .swiper-button-next,
        #heroCarousel .swiper-button-prev {
            color: #ffd700 !important;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        #heroCarousel .swiper-button-next:hover,
        #heroCarousel .swiper-button-prev:hover {
            opacity: 1;
        }

        #heroCarousel .swiper-pagination-bullet {
            background-color: rgba(255, 255, 255, 0.5);
            width: 8px;
            height: 8px;
        }

        #heroCarousel .swiper-pagination-bullet-active {
            background-color: #ffd700 !important;
        }

        /* Radial gradient utility */
        .bg-gradient-radial {
            background: radial-gradient(circle, var(--tw-gradient-stops));
        }

        /* Line clamp utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Movie Cards Hover */
        .movie-card {
            transition: all 0.3s ease;
        }

        .movie-card:hover {
            transform: translateY(-8px);
        }

        .movie-card:hover img {
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.3);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0d1321;
        }

        ::-webkit-scrollbar-thumb {
            background: #ffd700;
            border-radius: 4px;
        }

        /* Hero Card Gradient */
        .hero-card-bg {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.98) 0%, rgba(13, 19, 33, 0.95) 100%);
        }
    </style>
</head>

<body class="min-h-screen text-[#ececec]">
    <!-- Header -->
    <header class="absolute top-0 left-0 right-0 z-50 px-6 md:px-12 py-5">
        <nav class="flex justify-end items-center gap-4">
            <button id="searchBtn" class="flex items-center gap-2 px-5 py-2.5 bg-transparent border border-gray-500/60 rounded-full text-[#ececec] text-sm font-medium hover:border-[#ffd700] hover:text-[#ffd700] transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Search</span>
            </button>
            <a href="admin/login.php" class="px-5 py-2.5 bg-gradient-to-r from-orange-500 to-red-600 border border-orange-500/50 rounded-full text-white text-sm font-medium hover:from-orange-600 hover:to-red-700 hover:shadow-[0_0_20px_rgba(255,140,0,0.5)] transition-all duration-300">
                Dragon Keeper Login
            </a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="relative min-h-[600px] lg:min-h-[650px] flex items-center">
        <!-- Background Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0d1321] via-[#1a1a2e]/90 to-[#0d1321]"></div>

        <div class="relative z-10 w-full max-w-[1600px] mx-auto px-6 md:px-12 lg:px-20 pt-24 pb-12">
            <div class="flex flex-col lg:flex-row items-center justify-center gap-10 lg:gap-16">
                <!-- Left Content -->
                <div class="flex-shrink-0 w-full lg:w-[380px] text-center lg:text-right ">
                    <div class="flex items-start justify-center lg:justify-end gap-3 mb-6">
                        <span class="text-5xl lg:text-6xl mt-1">🐉</span>
                        <h1 class="text-[#ffd700] text-4xl lg:text-5xl font-black uppercase leading-[1.1] tracking-wide drop-shadow-[0_0_30px_rgba(255,215,0,0.3)]">
                            THE<br>GREAT<br>DRAGON<br>THEATRE
                        </h1>
                    </div>
                    <p class="text-gray-400 text-xs lg:text-sm leading-relaxed mb-8 mx-auto lg:mx-0">
                        Koleksi film & series naga terlengkap dan paling liar di dunia. Update cepat · kualitas 4K · no blur · no iklan nyebelin. Satu tempat untuk semua fetish sisik, api, dan dosa abadi. Masuk sekarang, atau selamanya penasaran.
                    </p>
                    <a href="#films" class="inline-block bg-gradient-to-r from-red-600 to-orange-500 text-white px-8 py-3 rounded-lg font-bold text-sm uppercase tracking-wider hover:from-red-700 hover:to-orange-600 hover:shadow-[0_0_30px_rgba(229,9,20,0.6)] hover:scale-105 transition-all duration-300">
                        Lihat Sekarang
                    </a>
                </div>

                <!-- Right - Hero Carousel -->
                <div class="flex-1 w-full max-w-[650px]">
                    <div class="swiper h-[420px] lg:h-[450px]" id="heroCarousel">
                        <div class="swiper-wrapper">
                            <?php if (!empty($featured_movies)): ?>
                                <?php foreach ($featured_movies as $index => $movie): ?>
                                    <div class="swiper-slide">
                                        <div class="flex h-full bg-[#1a1a2e]/90 backdrop-blur-sm rounded-2xl overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.8)] border border-gray-700/30">
                                            <!-- Poster -->
                                            <div class="w-[45%] flex-shrink-0 relative overflow-hidden">
                                                <img src="assets/images/<?php echo htmlspecialchars($movie['gambar_poster']); ?>"
                                                    alt="<?php echo htmlspecialchars($movie['judul']); ?>"
                                                    class="w-full h-full object-cover">
                                                <!-- Gradient overlay on poster -->
                                                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-[#1a1a2e]/30"></div>
                                            </div>
                                            <!-- Info -->
                                            <div class="flex-1 p-6 lg:p-8 flex flex-col justify-between hero-card-bg relative">
                                                <div>
                                                    <div class="flex justify-between items-start gap-3 mb-4">
                                                        <h3 class="text-[#ffd700] text-xl lg:text-2xl font-black uppercase tracking-wide leading-tight flex-1 drop-shadow-[0_0_15px_rgba(255,215,0,0.4)]">
                                                            <?php echo htmlspecialchars($movie['judul']); ?>
                                                        </h3>
                                                        <a href="detail.php?id=<?php echo $movie['id']; ?>"
                                                            class="flex-shrink-0 w-12 h-12 bg-[#ffd700] rounded-full flex items-center justify-center text-[#0d1321] text-xl font-bold shadow-[0_0_20px_rgba(255,215,0,0.6)] hover:scale-110 hover:shadow-[0_0_30px_rgba(255,215,0,0.8)] transition-all duration-300">
                                                            ▶
                                                        </a>
                                                    </div>
                                                    <div class="flex items-center gap-2 text-sm text-gray-300 mb-4">
                                                        <?php
                                                        $rating = isset($movie['rating']) ? number_format((float)$movie['rating'], 1) : '4.0';
                                                        $tahun = isset($movie['tahun_rilis']) ? $movie['tahun_rilis'] : '';
                                                        ?>
                                                        <span class="text-[#ffd700]"><?php echo $rating; ?></span>
                                                        <span>⭐</span>
                                                        <?php if ($tahun): ?>
                                                            <span class="text-gray-500">|</span>
                                                            <span><?php echo $tahun; ?></span>
                                                        <?php endif; ?>
                                                        <span class="text-gray-500">|</span>
                                                        <span><?php echo htmlspecialchars($movie['durasi']); ?></span>
                                                    </div>
                                                    <p class="text-gray-400 text-xs lg:text-sm leading-relaxed line-clamp-5">
                                                        <?php echo htmlspecialchars($movie['deskripsi']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <!-- Navigation -->
                        <div class="swiper-button-next !w-10 !h-10 !-right-2 after:!text-lg"></div>
                        <div class="swiper-button-prev !w-10 !h-10 !-left-2 after:!text-lg"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Top 3 Section -->
    <section class="py-16 lg:py-24 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0d1321] via-[#1a1a2e] to-[#0d1321]"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-radial from-orange-500/10 via-red-600/5 to-transparent rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-[1400px] mx-auto px-6 md:px-8">
            <!-- Section Header -->
            <div class="text-center mb-14">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-gradient-to-r from-orange-500/20 to-red-600/20 rounded-full border border-orange-500/30 mb-4">
                    <span class="flame-icon text-lg">🔥</span>
                    <span class="text-orange-400 text-xs font-semibold uppercase tracking-widest">Paling Populer Minggu Ini</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-black text-white">
                    <span class="bg-gradient-to-r from-[#ffd700] via-orange-400 to-red-500 bg-clip-text text-transparent">TRENDING</span>
                    <span class="text-white/90">TOP 3</span>
                </h2>
            </div>

            <!-- Trending Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <?php if (!empty($trending_movies)): ?>
                    <?php foreach ($trending_movies as $index => $movie): ?>
                        <?php
                        $rankColors = [
                            0 => ['border' => 'border-[#ffd700]', 'glow' => 'shadow-[0_0_60px_rgba(255,215,0,0.3)]', 'badge' => 'from-[#ffd700] to-amber-600', 'text' => 'text-[#ffd700]'],
                            1 => ['border' => 'border-gray-400', 'glow' => 'shadow-[0_0_40px_rgba(192,192,192,0.2)]', 'badge' => 'from-gray-300 to-gray-500', 'text' => 'text-gray-300'],
                            2 => ['border' => 'border-amber-700', 'glow' => 'shadow-[0_0_40px_rgba(180,83,9,0.2)]', 'badge' => 'from-amber-600 to-amber-800', 'text' => 'text-amber-600'],
                        ];
                        $colors = $rankColors[$index];
                        $rating = isset($movie['rating']) ? number_format((float)$movie['rating'], 1) : '4.0';
                        ?>
                        <a href="detail.php?id=<?php echo $movie['id']; ?>" class="group relative block">
                            <!-- Rank Number Background -->
                            <div class="absolute -left-4 lg:-left-8 -top-6 lg:-top-10 z-20 pointer-events-none">
                                <span class="text-[120px] lg:text-[180px] font-black leading-none <?php echo $colors['text']; ?> opacity-20 group-hover:opacity-40 transition-opacity duration-500" style="text-shadow: 0 0 80px currentColor;">
                                    <?php echo $index + 1; ?>
                                </span>
                            </div>

                            <!-- Card -->
                            <div class="relative rounded-2xl overflow-hidden <?php echo $colors['border']; ?> border-2 <?php echo $colors['glow']; ?> group-hover:scale-[1.02] group-hover:shadow-[0_30px_80px_rgba(0,0,0,0.8)] transition-all duration-500 bg-[#1a1a2e]">
                                <!-- Poster Image -->
                                <div class="relative h-[420px] lg:h-[500px] overflow-hidden">
                                    <img src="assets/images/<?php echo htmlspecialchars($movie['gambar_poster']); ?>"
                                        alt="<?php echo htmlspecialchars($movie['judul']); ?>"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                                    <!-- Gradient Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0d1321] via-[#0d1321]/40 to-transparent"></div>

                                    <!-- Rank Badge -->
                                    <div class="absolute top-4 right-4 z-10">
                                        <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-xl bg-gradient-to-br <?php echo $colors['badge']; ?> flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                                            <span class="text-[#0d1321] text-xl lg:text-2xl font-black">#<?php echo $index + 1; ?></span>
                                        </div>
                                    </div>

                                    <!-- Play Button (appears on hover) -->
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500">
                                        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border-2 border-white/50 transform scale-50 group-hover:scale-100 transition-transform duration-500">
                                            <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Movie Info -->
                                <div class="absolute bottom-0 left-0 right-0 p-5 lg:p-6">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#ffd700]/20 backdrop-blur-sm">
                                            <span class="text-[#ffd700] text-sm">⭐</span>
                                            <span class="text-[#ffd700] text-sm font-bold"><?php echo $rating; ?></span>
                                        </div>
                                        <span class="text-gray-400 text-sm"><?php echo htmlspecialchars($movie['durasi']); ?></span>
                                        <?php if (isset($movie['tahun_rilis']) && $movie['tahun_rilis']): ?>
                                            <span class="text-gray-500">•</span>
                                            <span class="text-gray-400 text-sm"><?php echo $movie['tahun_rilis']; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="text-white text-lg lg:text-xl font-bold leading-tight group-hover:text-[#ffd700] transition-colors duration-300 line-clamp-2">
                                        <?php echo htmlspecialchars($movie['judul']); ?>
                                    </h3>
                                    <?php if (isset($movie['genre']) && $movie['genre']): ?>
                                        <p class="text-gray-500 text-sm mt-2 truncate"><?php echo htmlspecialchars($movie['genre']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Paling Teratas Section -->
    <section class="py-10 lg:py-14">
        <div class="max-w-[1400px] mx-auto px-6 md:px-8">
            <h2 class="text-[#ececec] text-xl lg:text-2xl font-bold mb-8">
                Paling Teratas
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 lg:gap-6">
                <?php if (!empty($toprated_movies)): ?>
                    <?php foreach ($toprated_movies as $movie): ?>
                        <a href="detail.php?id=<?php echo $movie['id']; ?>" class="movie-card block group">
                            <div class="relative rounded-xl overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.7)]">
                                <img src="assets/images/<?php echo htmlspecialchars($movie['gambar_poster']); ?>"
                                    alt="<?php echo htmlspecialchars($movie['judul']); ?>"
                                    class="w-full h-[260px] lg:h-[300px] object-cover transition-all duration-300 group-hover:scale-110">
                                <!-- Hover Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <h3 class="mt-3 text-sm text-[#ffd700] font-semibold truncate group-hover:text-orange-400 transition-colors">
                                <?php echo htmlspecialchars($movie['judul']); ?>
                            </h3>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Sedang Tayang Section -->
    <section id="films" class="py-10 lg:py-14 pb-20">
        <div class="max-w-[1400px] mx-auto px-6 md:px-8">
            <h2 class="text-[#ececec] text-xl lg:text-2xl font-bold mb-8">
                Sedang Tayang
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 lg:gap-6">
                <?php if (!empty($nowplaying_movies)): ?>
                    <?php foreach ($nowplaying_movies as $movie): ?>
                        <a href="detail.php?id=<?php echo $movie['id']; ?>" class="movie-card block group">
                            <div class="relative rounded-xl overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.7)]">
                                <img src="assets/images/<?php echo htmlspecialchars($movie['gambar_poster']); ?>"
                                    alt="<?php echo htmlspecialchars($movie['judul']); ?>"
                                    class="w-full h-[260px] lg:h-[300px] object-cover transition-all duration-300 group-hover:scale-110">
                                <!-- Hover Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <h3 class="mt-3 text-sm text-[#ffd700] font-semibold truncate group-hover:text-orange-400 transition-colors">
                                <?php echo htmlspecialchars($movie['judul']); ?>
                            </h3>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Search Modal -->
    <div id="searchModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeSearchModal()"></div>
        <div class="relative z-10 max-w-2xl mx-auto mt-32 px-6">
            <div class="bg-[#1a1a2e] rounded-2xl p-6 shadow-[0_20px_60px_rgba(0,0,0,0.8)] border border-gray-700/50">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6 text-[#ffd700]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari film naga..."
                        class="flex-1 bg-transparent text-xl text-white placeholder-gray-500 focus:outline-none">
                    <button onclick="closeSearchModal()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Hero Carousel
            new Swiper('#heroCarousel', {
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                navigation: {
                    nextEl: '#heroCarousel .swiper-button-next',
                    prevEl: '#heroCarousel .swiper-button-prev',
                },
                speed: 600,
            });

            // Search Modal
            const searchBtn = document.getElementById('searchBtn');
            const searchModal = document.getElementById('searchModal');
            const searchInput = document.getElementById('searchInput');

            searchBtn.addEventListener('click', () => {
                searchModal.classList.remove('hidden');
                setTimeout(() => searchInput.focus(), 100);
            });

            window.closeSearchModal = () => {
                searchModal.classList.add('hidden');
            };

            // Close on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeSearchModal();
                }
            });

            // Search on Enter
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const query = searchInput.value.trim();
                    if (query) {
                        window.location.href = `search.php?q=${encodeURIComponent(query)}`;
                    }
                }
            });
        });
    </script>
</body>

</html>