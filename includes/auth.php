<?php
// includes/auth.php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Arahkan ke login di root folder pages
    header("Location: ../pages/login.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';

 $current_user = [
    'id' => $_SESSION['user_id'],
    'nama' => $_SESSION['nama_lengkap'],
    'role' => $_SESSION['role']
];

// TAMBAHKAN BARIS INI: Path absolut menuju folder proyek di htdocs
 $base_url = "/abbasy_stok/pages"; 
?>