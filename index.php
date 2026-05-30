<?php
// index.php
session_start();

// Jika tombol Logout ditekan (menghapus session)
if (isset($_GET['logout'])) {
    session_unset();   // Hapus semua variabel session
    session_destroy(); // Hancurkan session
    header("Location: pages/login.php"); // Arahkan ke login
    exit;
}

// Cek apakah user sudah login
if (isset($_SESSION['user_id'])) {
    // Jika sudah, arahkan ke dashboard
    header("Location: pages/dashboard.php");
    exit;
} else {
    // Jika belum, arahkan ke halaman login
    header("Location: pages/login.php");
    exit;
}
?>