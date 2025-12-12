<?php
include '../includes/config.php';

// --- Logika Login ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    $koneksi = getConnection();

    // Sanitasi username input untuk digunakan dalam prepared statement
    $username_input = $koneksi->real_escape_string(trim($_POST['username']));
    $password_input = $_POST['password']; // Password plain text

    // 1. Ambil data user dari database berdasarkan username
    $stmt = $koneksi->prepare("SELECT password, id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $hash_db = $user['password'];

        // 2. Verifikasi password yang aman
        if (password_verify($password_input, $hash_db)) {
            // Login Berhasil
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['username'];

            $stmt->close();
            $koneksi->close();
            header('Location: dashboard.php');
            exit;
        }
    }

    // 3. Login Gagal (Jika username tidak ditemukan atau password tidak cocok)
    $_SESSION['login_error'] = 'Username atau password salah.';

    // Pastikan statement dan koneksi ditutup sebelum redirect
    if (isset($stmt)) $stmt->close();
    $koneksi->close();

    header('Location: login.php');
    exit;
}

// --- Logika Logout ---
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}
