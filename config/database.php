<?php
// config/database.php

 $host = 'localhost';
 $dbname = 'db_abbasy_stok';
 $username = 'root'; // Default XAMPP
 $password = '';     // Default XAMPP (kosong)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set mode error PDO ke Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set fetch mode default ke Associative Array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan program dan tampilkan pesan
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>