<?php
include '../includes/config.php';
checkAdminAuth(); // Proteksi Halaman

$koneksi = getConnection();

// PERBAIKAN KRITIS: Inisialisasi variabel untuk menghindari "Undefined variable" warnings.
$film_edit = null;

// --- LOGIKA CRUD (POST: INSERT/UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    // Sanitasi input
    $judul = sanitize_html_input($_POST['judul']);
    $deskripsi = sanitize_html_input($_POST['deskripsi']);
    $rating = isset($_POST['rating']) ? (float)$_POST['rating'] : 0.0;
    $tahun_rilis = isset($_POST['tahun_rilis']) ? (int)$_POST['tahun_rilis'] : date('Y');
    $durasi = sanitize_html_input($_POST['durasi']);
    $genre = sanitize_html_input($_POST['genre']);
    $rating_usia = sanitize_html_input($_POST['rating_usia']);
    $jadwal_tayang = sanitize_html_input($_POST['jadwal_tayang']);
    $link_trailer = sanitize_html_input($_POST['link_trailer']);
    $harga_tiket = (int)($_POST['harga_tiket'] ?? 0);
    $status_tayang = sanitize_html_input($_POST['status_tayang']);

    $gambar_poster = '';

    // Handle Upload Gambar
    if (isset($_FILES['gambar_poster']) && $_FILES['gambar_poster']['error'] == 0) {
        $target_dir = "../assets/images/";
        $gambar_poster = time() . '_' . basename($_FILES["gambar_poster"]["name"]);
        $target_file = $target_dir . $gambar_poster;

        // Memastikan file berhasil diunggah sebelum melanjutkan
        if (!move_uploaded_file($_FILES["gambar_poster"]["tmp_name"], $target_file)) {
            echo "<script>alert('Error: Gagal mengunggah file.');</script>";
            $gambar_poster = ''; // Reset jika gagal
        }
    } else if ($id > 0) {
        // Ambil gambar lama saat EDIT jika tidak ada file baru diupload
        $stmt_old = $koneksi->prepare("SELECT gambar_poster FROM film WHERE id = ?");
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $result_old = $stmt_old->get_result();
        if ($row_old = $result_old->fetch_assoc()) {
            $gambar_poster = $row_old['gambar_poster'];
        }
        $stmt_old->close();
    }

    if ($id > 0) {
        // UPDATE 
        $stmt = $koneksi->prepare("UPDATE film SET judul=?, deskripsi=?, rating=?, tahun_rilis=?, durasi=?, genre=?, rating_usia=?, jadwal_tayang=?, link_trailer=?, gambar_poster=?, harga_tiket=?, status_tayang=? WHERE id=?");
        $stmt->bind_param("ssdissssssisi", $judul, $deskripsi, $rating, $tahun_rilis, $durasi, $genre, $rating_usia, $jadwal_tayang, $link_trailer, $gambar_poster, $harga_tiket, $status_tayang, $id);
    } else {
        // INSERT 
        $stmt = $koneksi->prepare("INSERT INTO film (judul, deskripsi, rating, tahun_rilis, durasi, genre, rating_usia, jadwal_tayang, link_trailer, gambar_poster, harga_tiket, status_tayang) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdissssssis", $judul, $deskripsi, $rating, $tahun_rilis, $durasi, $genre, $rating_usia, $jadwal_tayang, $link_trailer, $gambar_poster, $harga_tiket, $status_tayang);
    }

    if ($stmt->execute()) {
        header('Location: dashboard.php');
        exit;
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

// --- LOGIKA CRUD (GET: DELETE/READ EDIT) ---
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $koneksi->prepare("DELETE FROM film WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit;
        }
        $stmt->close();
    }

    if ($_GET['action'] == 'edit' && isset($_GET['id'])) {
        $id_edit = (int)$_GET['id'];
        $stmt = $koneksi->prepare("SELECT * FROM film WHERE id = ?");
        $stmt->bind_param("i", $id_edit);
        $stmt->execute();
        $result = $stmt->get_result();
        $film_edit = $result->fetch_assoc();
        $stmt->close();
    }
}

// Ambil semua data untuk tabel READ
$result_list = $koneksi->query("SELECT * FROM film ORDER BY id DESC");

$form_title = $film_edit ? "Ubah Data Film" : "Tambah Film Naga Baru";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Keeper Dashboard</title>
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
    <style>
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(229, 9, 20, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(229, 9, 20, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(229, 9, 20, 0);
            }
        }

        .status-Premiere {
            animation: pulse 1.5s infinite;
        }
    </style>
</head>

<body class="bg-[#222] text-[#ececec] font-sans">
    <header class="bg-gradient-to-b from-[#03071e] to-[#03071e] px-12 py-6 shadow-[0_3px_20px_rgba(0,0,0,0.9)] flex justify-between items-center flex-col md:flex-row gap-5">
        <div class="text-[#ffd700] text-4xl md:text-5xl uppercase tracking-widest font-black drop-shadow-[0_0_8px_rgba(255,215,0,0.5)] text-center md:text-left">🐲 DRAGON KEEPER PANEL</div>
        <div class="flex gap-4 items-center">
            <span class="text-gray-300">Role: <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
            <a href="../index.php" class="text-[#ececec] px-5 py-2.5 border border-[#141414] rounded-md font-medium bg-[#141414] hover:bg-[#b22222] hover:border-[#b22222] hover:text-white hover:shadow-[0_0_15px_rgba(178,34,34,0.7)] transition-all">Lihat Situs Publik</a>
            <a href="auth.php?action=logout" class="text-white px-5 py-2.5 border border-[#b22222] rounded-md font-medium bg-[#b22222] hover:bg-[#ff4500] hover:border-[#ff4500] hover:shadow-[0_0_15px_rgba(178,34,34,0.7)] transition-all">Logout</a>
        </div>
    </header>

    <div class="max-w-[1400px] mx-auto px-8 my-10">
        <h2 class="text-[#ececec] uppercase mb-8 text-3xl relative pb-4 text-center">
            <?php echo $form_title; ?>
            <span class="absolute left-1/2 transform -translate-x-1/2 bottom-0 w-20 h-1 bg-[#ffd700] rounded"></span>
        </h2>
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="mb-10">
            <?php if ($film_edit): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($film_edit['id']); ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="judul" class="block text-[#ffd700] mb-2 text-lg">Judul Film</label>
                    <input type="text" id="judul" name="judul" value="<?php echo $film_edit ? htmlspecialchars($film_edit['judul']) : ''; ?>" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]" placeholder="Masukkan Judul Film">
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-[#ffd700] mb-2 text-lg">Sinopsis</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]" placeholder="Masukkan Sinopsis Film"><?php echo $film_edit ? htmlspecialchars($film_edit['deskripsi']) : ''; ?></textarea>
                </div>

                <div>
                    <label for="rating" class="block text-[#ffd700] mb-2 text-lg">Rating (0.0 - 10.0)</label>
                    <input type="number" id="rating" name="rating" step="0.1" min="0" max="10" value="<?php echo $film_edit ? htmlspecialchars($film_edit['rating']) : null; ?>" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]" placeholder="0.0 - 10.0">
                </div>

                <div>
                    <label for="tahun_rilis" class="block text-[#ffd700] mb-2 text-lg">Tahun Rilis</label>
                    <input type="number" id="tahun_rilis" name="tahun_rilis" min="1900" max="2099" value="<?php echo $film_edit ? htmlspecialchars($film_edit['tahun_rilis']) : null; ?>" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]" placeholder="2025">
                </div>

                <div>
                    <label for="durasi" class="block text-[#ffd700] mb-2 text-lg">Durasi</label>
                    <input type="text" id="durasi" name="durasi" value="<?php echo $film_edit ? htmlspecialchars($film_edit['durasi']) : ''; ?>" placeholder="1 jam 45 menit" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                </div>

                <div>
                    <label for="genre" class="block text-[#ffd700] mb-2 text-lg">Genre</label>
                    <input type="text" id="genre" name="genre" value="<?php echo $film_edit ? htmlspecialchars($film_edit['genre']) : ''; ?>" placeholder="Fantasy, Animation" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                </div>

                <div>
                    <label for="rating_usia" class="block text-[#ffd700] mb-2 text-lg">Rating Usia</label>
                    <input type="text" id="rating_usia" name="rating_usia" value="<?php echo $film_edit ? htmlspecialchars($film_edit['rating_usia']) : ''; ?>" placeholder="+7, +13, R" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                </div>

                <div>
                    <label for="status_tayang" class="block text-[#ffd700] mb-2 text-lg">Status Tayang</label>
                    <select id="status_tayang" name="status_tayang" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                        <option value="">Pilih Status Tayang</option>
                        <option value="Premiere" <?php echo ($film_edit && $film_edit['status_tayang'] == 'Premiere') ? 'selected' : ''; ?>>Premiere</option>
                        <option value="Regular" <?php echo ($film_edit && $film_edit['status_tayang'] == 'Regular') ? 'selected' : ''; ?>>Regular</option>
                        <option value="Re-Run" <?php echo ($film_edit && $film_edit['status_tayang'] == 'Re-Run') ? 'selected' : ''; ?>>Re-Run</option>
                    </select>
                </div>

                <div>
                    <label for="harga_tiket" class="block text-[#ffd700] mb-2 text-lg">Harga Tiket (Rp)</label>
                    <input type="number" id="harga_tiket" name="harga_tiket" value="<?php echo $film_edit ? htmlspecialchars($film_edit['harga_tiket']) : null; ?>" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]" placeholder="0">
                </div>

                <div>
                    <label for="jadwal_tayang" class="block text-[#ffd700] mb-2 text-lg">Jadwal Tayang</label>
                    <input type="text" id="jadwal_tayang" name="jadwal_tayang" value="<?php echo $film_edit ? htmlspecialchars($film_edit['jadwal_tayang']) : ''; ?>" placeholder="08:30, 15:00, 21:00" required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                </div>

                <div class="md:col-span-2">
                    <label for="link_trailer" class="block text-[#ffd700] mb-2 text-lg">Link Trailer YouTube</label>
                    <input type="text" id="link_trailer" name="link_trailer" value="<?php echo $film_edit ? htmlspecialchars($film_edit['link_trailer']) : ''; ?>" placeholder="https://www.youtube.com/watch?v=..." required class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700]">
                </div>

                <div class="md:col-span-2">
                    <label for="gambar_poster" class="block text-[#ffd700] mb-2 text-lg">Poster (<?php echo $film_edit ? 'Opsional: Ganti jika perlu' : 'Wajib'; ?>)</label>
                    <input type="file" id="gambar_poster" name="gambar_poster" accept="image/*" <?php echo $film_edit ? '' : 'required'; ?> class="w-full px-3 py-3 rounded-md border-2 border-gray-700 bg-gray-800 text-[#ececec] focus:outline-none focus:border-[#ffd700] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-[#ffd700] file:text-[#111] file:font-semibold hover:file:bg-yellow-400">
                    <?php if ($film_edit && $film_edit['gambar_poster']): ?>
                        <div class="mt-3 flex items-center gap-4">
                            <img src="../assets/images/<?php echo htmlspecialchars($film_edit['gambar_poster']); ?>" alt="Current Poster" class="w-20 h-28 object-cover rounded border border-gray-600">
                            <span class="text-gray-400 text-sm">Poster saat ini: <?php echo htmlspecialchars($film_edit['gambar_poster']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-8 flex gap-4">
                <button type="submit" class="px-8 py-4 bg-[#b22222] text-white font-bold text-xl uppercase tracking-wide rounded-md transition-all hover:bg-[#ff4500] hover:scale-105 hover:shadow-[0_0_15px_rgba(178,34,34,0.6)]">
                    <?php echo $film_edit ? "Simpan Perubahan" : "Tambah Film"; ?>
                </button>
                <?php if ($film_edit): ?>
                    <a href="dashboard.php" class="inline-flex items-center px-6 py-4 bg-gray-600 text-white rounded-md font-medium hover:bg-gray-700 transition-all">
                        ✖ Batal Edit
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <hr class="my-10 border-gray-600">

        <h2 class="text-[#ececec] uppercase mb-8 text-3xl relative pb-4 text-center">
            Daftar Film Yang Dijadwalkan
            <span class="absolute left-1/2 transform -translate-x-1/2 bottom-0 w-20 h-1 bg-[#ffd700] rounded"></span>
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full border-separate border-spacing-0">
                <thead>
                    <tr>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none rounded-tl-lg">ID</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Poster</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Judul</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Rating</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Tahun</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Status</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Harga</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none">Jadwal</th>
                        <th class="bg-[#b22222] text-white uppercase text-sm tracking-wide px-4 py-4 border-none rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_list->num_rows > 0) {
                        $row_count = 0;
                        while ($row = $result_list->fetch_assoc()) {
                            $row_count++;
                            $bg_color = $row_count % 2 == 0 ? 'bg-[#262626]' : 'bg-[#141414]';
                            echo '<tr class="' . $bg_color . ' hover:bg-[#333] transition-colors">';
                            echo '<td class="px-4 py-4 border-none rounded-l-md text-center font-mono">' . $row['id'] . '</td>';
                            echo '<td class="px-4 py-4 border-none">';
                            if ($row['gambar_poster']) {
                                echo '<img src="../assets/images/' . htmlspecialchars($row['gambar_poster']) . '" alt="Poster" class="w-12 h-16 object-cover rounded">';
                            } else {
                                echo '<div class="w-12 h-16 bg-gray-700 rounded flex items-center justify-center text-gray-500">?</div>';
                            }
                            echo '</td>';
                            echo '<td class="px-4 py-4 border-none font-medium">' . htmlspecialchars($row['judul']) . '</td>';
                            echo '<td class="px-4 py-4 border-none text-center"><span class="text-[#ffd700] font-bold">⭐ ' . number_format($row['rating'], 1) . '</span></td>';
                            echo '<td class="px-4 py-4 border-none text-center">' . $row['tahun_rilis'] . '</td>';

                            $status_class = '';
                            if ($row['status_tayang'] == 'Premiere') {
                                $status_class = 'status-Premiere bg-[#e50914] text-[#ffd700]';
                            } elseif ($row['status_tayang'] == 'Regular') {
                                $status_class = 'bg-green-700 text-white';
                            } elseif ($row['status_tayang'] == 'Re-Run') {
                                $status_class = 'bg-purple-700 text-white';
                            }
                            echo '<td class="px-4 py-4 border-none"><span class="inline-block px-2.5 py-1 rounded font-bold text-sm ' . $status_class . '">' . htmlspecialchars($row['status_tayang']) . '</span></td>';
                            echo '<td class="px-4 py-4 border-none text-[#ffd700] font-semibold">Rp ' . number_format($row['harga_tiket'], 0, ',', '.') . '</td>';
                            echo '<td class="px-4 py-4 border-none text-sm">' . htmlspecialchars($row['jadwal_tayang']) . '</td>';
                            echo '<td class="px-4 py-4 border-none rounded-r-md">';
                            echo '<div class="flex gap-2">';
                            echo '<a href="dashboard.php?action=edit&id=' . $row['id'] . '" class="inline-block px-4 py-2 rounded bg-[#ffd700] text-[#111] font-bold hover:bg-yellow-400 transition-colors" title="Edit">Edit</a>';
                            echo '<a href="dashboard.php?action=delete&id=' . $row['id'] . '" class="inline-block px-4 py-2 rounded bg-[#e50914] text-white font-bold hover:bg-red-600 transition-colors" onclick="return confirm(\'Yakin hapus film: ' . htmlspecialchars(addslashes($row['judul'])) . '?\')" title="Hapus">Hapus</a>';
                            echo '</div>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr class="bg-[#141414]"><td colspan="9" class="px-4 py-8 border-none text-center text-gray-400">🐉 Belum ada data film naga. Tambahkan film pertama!</td></tr>';
                    }
                    $koneksi->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>