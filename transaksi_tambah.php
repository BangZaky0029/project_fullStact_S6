<?php
// ============================================
// Tambah Transaksi
// ============================================

require_once __DIR__ . '/includes/auth.php';
cekLogin();

require_once __DIR__ . '/config/database.php';

$error = '';
$form_data = [
    'tanggal' => date('Y-m-d'),
    'keterangan' => '',
    'jenis' => 'masuk',
    'jumlah' => ''
];

// Proses tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data['tanggal'] = trim($_POST['tanggal'] ?? '');
    $form_data['keterangan'] = trim($_POST['keterangan'] ?? '');
    $form_data['jenis'] = $_POST['jenis'] ?? 'masuk';
    $form_data['jumlah'] = trim($_POST['jumlah'] ?? '');
    
    // Validasi
    if (empty($form_data['tanggal']) || empty($form_data['keterangan']) || empty($form_data['jumlah'])) {
        $error = 'Semua field harus diisi!';
    } elseif (!is_numeric($form_data['jumlah']) || $form_data['jumlah'] <= 0) {
        $error = 'Jumlah harus berupa angka positif!';
    } elseif (!in_array($form_data['jenis'], ['masuk', 'keluar'])) {
        $error = 'Jenis transaksi tidak valid!';
    } else {
        $stmt = $conn->prepare("INSERT INTO transaksi (user_id, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, ?)");
        $user_id = $_SESSION['user_id'];
        $stmt->bind_param("isssd", $user_id, $form_data['tanggal'], $form_data['keterangan'], $form_data['jenis'], $form_data['jumlah']);
        
        if ($stmt->execute()) {
            header("Location: dashboard.php?success=tambah");
            exit();
        } else {
            $error = 'Gagal menyimpan transaksi: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tambah Transaksi - Sistem Transaksi Fullstack S6">
    <title>Tambah Transaksi — Sistem Transaksi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
            <span>Sistem Transaksi</span>
        </div>
        <div class="navbar-user">
            <span class="user-greeting">Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></span>
            <a href="logout.php" class="btn btn-logout" id="btn-logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Logout
            </a>
        </div>
    </nav>

    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Transaksi Baru
                </h2>
                <a href="dashboard.php" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Kembali
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="transaksi_tambah.php" class="transaction-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal">Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal" 
                               value="<?= htmlspecialchars($form_data['tanggal']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="jenis">Jenis Transaksi</label>
                        <select id="jenis" name="jenis" required>
                            <option value="masuk" <?= $form_data['jenis'] === 'masuk' ? 'selected' : '' ?>>↑ Pemasukan</option>
                            <option value="keluar" <?= $form_data['jenis'] === 'keluar' ? 'selected' : '' ?>>↓ Pengeluaran</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" 
                           placeholder="Contoh: Gaji bulan Juni, Bayar listrik, dll"
                           value="<?= htmlspecialchars($form_data['keterangan']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah (Rp)</label>
                    <input type="number" id="jumlah" name="jumlah" 
                           placeholder="Contoh: 500000"
                           value="<?= htmlspecialchars($form_data['jumlah']) ?>" 
                           min="1" step="1" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="btn-simpan">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Simpan Transaksi
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>Tugas Individu — Pemrograman Fullstack Semester 6 &copy; <?= date('Y') ?></p>
    </footer>
</body>
</html>
