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
)