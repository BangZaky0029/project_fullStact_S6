<?php
// ============================================
// Dashboard - Daftar Transaksi
// ============================================

require_once __DIR__ . '/includes/auth.php';
cekLogin();

require_once __DIR__ . '/config/database.php';

$user_id = $_SESSION['user_id'];

// Ambil ringkasan
$ringkasan = $conn->query("
    SELECT 
        COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END), 0) as total_masuk,
        COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END), 0) as total_keluar,
        COUNT(*) as total_transaksi
    FROM transaksi WHERE user_id = $user_id
")->fetch_assoc();

$saldo = $ringkasan['total_masuk'] - $ringkasan['total_keluar'];

// Ambil daftar transaksi
$transaksi_list = $conn->query("
    SELECT * FROM transaksi 
    WHERE user_id = $user_id 
    ORDER BY tanggal DESC, created_at DESC
");

// Pesan sukses
$success = $_GET['success'] ?? '';
$pesan = '';
if ($success === 'tambah') $pesan = 'Transaksi berhasil ditambahkan!';
if ($success === 'edit') $pesan = 'Transaksi berhasil diupdate!';
if ($success === 'hapus') $pesan = 'Transaksi berhasil dihapus!';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard - Sistem Transaksi Fullstack S6">
    <title>Dashboard — Sistem Transaksi</title>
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
        <!-- Pesan Sukses -->
        <?php if (!empty($pesan)): ?>
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- Ringkasan Cards -->
        <div class="summary-cards">
            <div class="summary-card card-income">
                <div class="summary-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="19" x2="12" y2="5"></line>
                        <polyline points="5 12 12 5 19 12"></polyline>
                    </svg>
                </div>
                <div class="summary-info">
                    <span class="summary-label">Pemasukan</span>
                    <span class="summary-value">Rp <?= number_format($ringkasan['total_masuk'], 0, ',', '.') ?></span>
                </div>
            </div>
            
            <div class="summary-card card-expense">
                <div class="summary-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <polyline points="19 12 12 19 5 12"></polyline>
                    </svg>
                </div>
                <div class="summary-info">
                    <span class="summary-label">Pengeluaran</span>
                    <span class="summary-value">Rp <?= number_format($ringkasan['total_keluar'], 0, ',', '.') ?></span>
                </div>
            </div>
            
            <div class="summary-card card-balance">
                <div class="summary-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                    </svg>
                </div>
                <div class="summary-info">
                    <span class="summary-label">Saldo</span>
                    <span class="summary-value <?= $saldo < 0 ? 'text-danger' : '' ?>">
                        Rp <?= number_format($saldo, 0, ',', '.') ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="card">
            <div class="card-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                    Daftar Transaksi
                </h2>
                <a href="transaksi_tambah.php" class="btn btn-primary" id="btn-tambah">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Transaksi
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table" id="tabel-transaksi">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transaksi_list->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $transaksi_list->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                    <td>
                                        <span class="badge <?= $row['jenis'] === 'masuk' ? 'badge-success' : 'badge-danger' ?>">
                                            <?= $row['jenis'] === 'masuk' ? '↑ Masuk' : '↓ Keluar' ?>
                                        </span>
                                    </td>
                                    <td class="<?= $row['jenis'] === 'masuk' ? 'text-success' : 'text-danger' ?>">
                                        Rp <?= number_format($row['jumlah'], 0, ',', '.') ?>
                                    </td>
                                    <td class="action-cell">
                                        <a href="transaksi_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            Edit
                                        </a>
                                        <a href="transaksi_hapus.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                                           title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <p>Belum ada transaksi.</p>
                                    <a href="transaksi_tambah.php" class="btn btn-primary btn-sm">Tambah Transaksi Pertama</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>Tugas Individu — Pemrograman Fullstack Semester 6 &copy; <?= date('Y') ?></p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
