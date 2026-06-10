<?php
// ============================================
// Koneksi Database - MySQL via XAMPP
// ============================================

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_transaksi_s6';

// Buat koneksi
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
