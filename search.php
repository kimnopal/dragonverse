<?php
include 'includes/config.php';
$koneksi = getConnection();

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$search_results = [];

if (!empty($query)) {
    // Sanitize search query for SQL
    $search_term = '%' . $koneksi->real_escape_string($query) . '%';

    // Search across judul, deskripsi, and genre
    $search_sql = "SELECT * FROM film 
                   WHERE judul LIKE ? 
                   OR deskripsi LIKE ? 
                   OR genre LIKE ?
                   ORDER BY id DESC";

    $stmt = $koneksi->prepare($search_sql);
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $search_results[] = $row;
    }
    $stmt->close();
}

$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔍 Hasil Pencarian | The Great Dragon Theatre</title>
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
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #0d1321 0%, #1a1a2e 50%, #0d1321 100%);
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
            <div class="flex items-center gap-4">
                <button id="searchBtn" class="flex items-center gap-2 px-5 py-2.5 bg-transparent border border-gray-500/60 rounded-full text-[#ececec] text-sm font-medium hover:border-[#ffd700] hover:text-[#ffd700] transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Search</span>
                </button>
                <a href="admin/login.php" class="px-5 py-2.5 bg-gradient-to-r from-orange-500 to-red-600 border border-orange-500/50 rounded-full text-white text-sm font-medium hover:from-orange-600 hover:to-red-700 hover:shadow-[0_0_20px_rgba(255,140,0,0.5)] transition-all duration-300">
                    Dragon Keeper Login
                </a>
            </div>
        </div>
    </header>

    <!-- Search Results Section -->
    <main class="max-w-[1400px] mx-auto px-6 md:px-8 py-10">
        <!-- Search Header -->
        <div class="mb-10">
            <div class="flex items-center gap-4 mb-6">
                <a href="index.php" class="text-[#ffd700] hover:text-orange-400 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    Hasil Pencarian
                </h1>
            </div>

            <?php if (!empty($query)): ?>
                <div class="flex items-center gap-3 mb-8">
                    <span class="text-gray-400">Kata kunci:</span>
                    <span class="px-4 py-2 bg-[#ffd700]/20 border border-[#ffd700]/50 rounded-lg text-[#ffd700] font-semibold">
                        "<?php echo htmlspecialchars($query); ?>"
                    </span>
                    <span class="text-gray-400">
                        (<?php echo count($search_results); ?> hasil ditemukan)
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Results Grid -->
        <?php if (empty($query)): ?>
            <!-- No Query -->
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🔍</div>
                <h2 class="text-2xl font-bold text-gray-400 mb-4">Masukkan kata kunci pencarian</h2>
                <p class="text-gray-500 mb-8">Cari film naga berdasarkan judul, sinopsis, atau genre</p>
                <button onclick="document.getElementById('searchBtn').click()" class="px-6 py-3 bg-gradient-to-r from-red-600 to-orange-500 text-white rounded-lg font-semibold hover:from-red-700 hover:to-orange-600 transition-all">
                    Mulai Pencarian
                </button>
            </div>
        <?php elseif (empty($search_results)): ?>
            <!-- No Results -->
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🐉</div>
                <h2 class="text-2xl font-bold text-gray-400 mb-4">Tidak ada hasil ditemukan</h2>
                <p class="text-gray-500 mb-8">Coba gunakan kata kunci lain atau periksa ejaan</p>
                <div class="flex flex-wrap justify-center gap-3 mb-8">
                    <span class="text-sm text-gray-500">Saran pencarian:</span>
                    <a href="search.php?q=fantasy" class="px-3 py-1 bg-gray-800 rounded-full text-sm hover:bg-gray-700 transition-colors">Fantasy</a>
                    <a href="search.php?q=animation" class="px-3 py-1 bg-gray-800 rounded-full text-sm hover:bg-gray-700 transition-colors">Animation</a>
                    <a href="search.php?q=dragon" class="px-3 py-1 bg-gray-800 rounded-full text-sm hover:bg-gray-700 transition-colors">Dragon</a>
                    <a href="search.php?q=action" class="px-3 py-1 bg-gray-800 rounded-full text-sm hover:bg-gray-700 transition-colors">Action</a>
                </div>
                <a href="index.php" class="inline-block px-6 py-3 bg-gradient-to-r from-red-600 to-orange-500 text-white rounded-lg font-semibold hover:from-red-700 hover:to-orange-600 transition-all">
                    Kembali ke Beranda
                </a>
            </div>
        <?php else: ?>
            <!-- Results Found -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 lg:gap-6">
                <?php foreach ($search_results as $movie): ?>
                    <a href="detail.php?id=<?php echo $movie['id']; ?>" class="movie-card block group">
                        <div class="relative rounded-xl overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.7)]">
                            <img src="assets/images/<?php echo htmlspecialchars($movie['gambar_poster']); ?>"
                                alt="<?php echo htmlspecialchars($movie['judul']); ?>"
                                class="w-full h-[260px] lg:h-[300px] object-cover transition-all duration-300 group-hover:scale-110">
                            <!-- Hover Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <!-- Rating Badge -->
                            <div class="absolute top-2 right-2 px-2 py-1 bg-[#ffd700]/90 rounded-lg backdrop-blur-sm">
                                <span class="text-[#0d1321] text-xs font-bold">⭐ <?php echo number_format($movie['rating'], 1); ?></span>
                            </div>
                        </div>
                        <h3 class="mt-3 text-sm text-[#ffd700] font-semibold truncate group-hover:text-orange-400 transition-colors">
                            <?php echo htmlspecialchars($movie['judul']); ?>
                        </h3>
                        <div class="flex items-center gap-2 mt-1 text-xs text-gray-400">
                            <?php if (isset($movie['tahun_rilis'])): ?>
                                <span><?php echo $movie['tahun_rilis']; ?></span>
                            <?php endif; ?>
                            <?php if (isset($movie['genre'])): ?>
                                <span>•</span>
                                <span class="truncate"><?php echo htmlspecialchars($movie['genre']); ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- Search Modal -->
    <div id="searchModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeSearchModal()"></div>
        <div class="relative z-10 max-w-2xl mx-auto mt-32 px-6">
            <div class="bg-[#1a1a2e] rounded-2xl p-6 shadow-[0_20px_60px_rgba(0,0,0,0.8)] border border-gray-700/50">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6 text-[#ffd700]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari film naga..." value="<?php echo htmlspecialchars($query); ?>"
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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