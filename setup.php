<?php
// ============================================
// Setup Database - Jalankan sekali untuk setup
// ============================================

echo "=== Setup Database Project Fullstack S6 ===\n\n";

// Koneksi tanpa database dulu
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error . "\n");
}

// Baca dan jalankan SQL init
$sql = file_get_contents(__DIR__ . '/sql/init.sql');

if ($conn->multi_query($sql)) {
    // Proses semua result sets
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    
    echo "[OK] Database dan tabel berhasil dibuat!\n";
} else {
    echo "[ERROR] Gagal menjalankan SQL: " . $conn->error . "\n";
}

$conn->close();

// Koneksi ulang ke database yang sudah dibuat
$conn = new mysqli('localhost', 'root', '', 'db_transaksi_s6');

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error . "\n");
}

// Cek apakah admin sudah ada
$check = $conn->query("SELECT id FROM users WHERE username = 'admin'");

if ($check->num_rows == 0) {
    // Insert default admin user
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $nama = 'Administrator';
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $nama);
    
    if ($stmt->execute()) {
        echo "[OK] User admin berhasil dibuat!\n";
        echo "     Username: admin\n";
        echo "     Password: admin123\n";
    } else {
        echo "[ERROR] Gagal membuat user admin: " . $stmt->error . "\n";
    }
    
    $stmt->close();
} else {
    echo "[INFO] User admin sudah ada, skip insert.\n";
}

$conn->close();

echo "\n=== Setup selesai! ===\n";
echo "Silakan buka project di browser via XAMPP.\n";
