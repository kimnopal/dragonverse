-- ============================================
-- Fresh Seed Migration (Like Laravel's migrate:fresh --seed)
-- Drops all tables and recreates them with fresh data
-- Usage: mysql -u root -p bioskop_naga < migrations/run_all_migrations.sql
-- ============================================

-- Set foreign key checks off temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================
-- 1. DROP ALL TABLES (Fresh Start)
-- ============================================

DROP TABLE IF EXISTS film;
DROP TABLE IF EXISTS users;

-- ============================================
-- 2. CREATE TABLES
-- ============================================

-- Create users table
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create film table
CREATE TABLE film (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT NOT NULL,
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    rating DECIMAL(3,1) NOT NULL,
    tahun_rilis YEAR NOT NULL,
    durasi VARCHAR(50) NOT NULL,
    genre VARCHAR(50) NOT NULL,
    rating_usia VARCHAR(100) NOT NULL,
    jadwal_tayang VARCHAR(100) NOT NULL,
    link_trailer VARCHAR(255) NOT NULL,
    harga_tiket INT UNSIGNED NOT NULL,
    status_tayang VARCHAR(100) NOT NULL,
    gambar_poster VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. SEED DATA
-- ============================================

-- Seed users data
INSERT INTO users (username, password)
VALUES ('admin', '$2a$12$KDl9Jr8c.Hbg0sC8kpLPuO7HjI88lTINyYA4Muzl4kzSyTKr/i3Ky');

-- Seed film data
INSERT INTO film (judul, deskripsi, rating, tahun_rilis, durasi, genre, rating_usia, jadwal_tayang, link_trailer, harga_tiket, status_tayang, gambar_poster) VALUES
('How to Train Your Dragon', 'Seorang remaja Viking bernama Hiccup berteman dengan naga yang terluka, menentang tradisi sukunya yang membenci naga, dan mengajarkan perdamaian antara manusia dan naga.', 4.0, 2010, '1 jam 38 menit', 'Animasi, Petualangan', 'PG', '18:00, 21:00', 'https://www.youtube.com/watch?v=oKiYuIsPxYk', 50000, 'Premiere', 'How To Train Your Dragon.jpeg'),

('Raya and the Last Dragon', 'Raya, seorang pejuang pemberani, berkelana mencari naga terakhir untuk mengembalikan keharmonisan di negeri Kumandra yang terpecah.', 4.5, 2021, '1 jam 47 menit', 'Animasi, Fantasi', 'PG', '19:00, 21:30', 'https://www.youtube.com/watch?v=1VIZ89FEjYI', 55000, 'Regular', 'Raya n the Last Dragon.jpeg'),

('Dungeons & Dragons: Honor Among Thieves', 'Sekelompok pencuri yang tidak mungkin bekerja sama harus menyelamatkan dunia dari ancaman besar dalam petualangan epik Dungeons & Dragons.', 4.2, 2023, '2 jam 14 menit', 'Fantasi, Petualangan', 'PG-13', '18:30, 21:00', 'https://www.youtube.com/watch?v=IiMinixSXII', 60000, 'Regular', 'Dungeos & Dragons.jpeg'),

('Dragonheart', 'Seorang ksatria yang kehilangan harapan berteman dengan naga terakhir di dunia, dan bersama-sama mereka melawan raja yang jahat.', 4.1, 1996, '1 jam 43 menit', 'Fantasi, Petualangan', 'PG-13', '20:00', 'https://www.youtube.com/watch?v=YQ1eiEveN9Y', 45000, 'Re-Run', 'Dragon Rider.jpeg'),

('The Hobbit: An Unexpected Journey', 'Bilbo Baggins bergabung dengan sekelompok kurcaci dalam perjalanan epik untuk merebut kembali Gunung Kesepian dari naga Smaug.', 4.3, 2012, '2 jam 49 menit', 'Fantasi, Petualangan', 'PG-13', '19:00, 22:00', 'https://www.youtube.com/watch?v=JTSoD4BBCJc', 65000, 'Regular', 'How To Train Your Dragon.jpeg'),

('Reign of Fire', 'Di masa depan pasca-apokaliptik, naga-naga bangkit dan menguasai dunia. Sekelompok manusia berjuang untuk bertahan hidup.', 3.8, 2002, '1 jam 41 menit', 'Aksi, Fantasi', 'PG-13', '20:30', 'https://www.youtube.com/watch?v=7q7V7dpY9vY', 50000, 'Regular', 'Dragon Rider.jpeg'),

('Spirited Away', 'Chihiro menemukan dirinya di dunia roh yang misterius, di mana ia bertemu dengan Haku yang bisa berubah menjadi naga, dan harus bekerja keras untuk menyelamatkan orang tuanya.', 4.7, 2001, '2 jam 5 menit', 'Animasi, Fantasi', 'PG', '18:00, 20:30', 'https://www.youtube.com/watch?v=ByXuk9QqQkk', 55000, 'Regular', 'How To Train Your Dragon.jpeg'),

('Mulan', 'Mulan menyamar sebagai pria untuk menggantikan ayahnya yang sakit dalam perang, dan dibantu oleh naga kecil bernama Mushu dalam petualangannya.', 4.4, 1998, '1 jam 27 menit', 'Animasi, Petualangan', 'G', '19:30', 'https://www.youtube.com/watch?v=wAbGAkkLgcY', 45000, 'Re-Run', 'Raya n the Last Dragon.jpeg'),

('Wish Dragon', 'Seorang mahasiswa muda menemukan teko ajaib yang berisi naga yang bisa mengabulkan tiga permintaan, mengubah hidupnya selamanya.', 4.0, 2021, '1 jam 38 menit', 'Animasi, Komedi', 'PG', '18:00, 20:00', 'https://www.youtube.com/watch?v=1L3vIEvQJN4', 50000, 'Regular', 'WISH DRAGON.jpeg'),

('How to Train Your Dragon 2', 'Hiccup dan Toothless menemukan rahasia tersembunyi yang mengancam masa depan manusia dan naga, memaksa mereka untuk membuat pilihan yang akan menentukan nasib kedua ras.', 4.3, 2014, '1 jam 42 menit', 'Animasi, Petualangan', 'PG', '19:00, 21:30', 'https://www.youtube.com/watch?v=Z9a4PvzlqoQ', 55000, 'Regular', 'How To Train Your Dragon.jpeg');

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- 4. VERIFICATION
-- ============================================

-- Show table counts
SELECT 'Users Table' AS 'Table', COUNT(*) AS 'Total Records' FROM users
UNION ALL
SELECT 'Film Table' AS 'Table', COUNT(*) AS 'Total Records' FROM film;

-- Show sample data
SELECT '=== Sample Film Data ===' AS '';
SELECT id, judul, rating, tahun_rilis, status_tayang FROM film LIMIT 5;

SELECT '=== Migration Completed Successfully! ===' AS '';
