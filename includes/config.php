<?php
session_start();

// --- Konfigurasi Database ---
define('DB_HOST', 'localhost:3306');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'bioskop_naga');

/**
 * Fungsi untuk mendapatkan koneksi mysqli.
 */
function getConnection() {
    $koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($koneksi->connect_error) {
        die("Koneksi Database Gagal: " . $koneksi->connect_error);
    }
    return $koneksi;
}

/**
 * Fungsi sanitasi dasar untuk input HTML.
 */
function sanitize_html_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data);
}

/**
 * Fungsi untuk memastikan user adalah Admin (Dragon Keeper) yang sudah login.
 */
function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}
?>