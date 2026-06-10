<?php
// ============================================
// Hapus Transaksi
// ============================================

require_once __DIR__ . '/includes/auth.php';
cekLogin();

require_once __DIR__ . '/config/database.php';

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Hapus transaksi milik user yang login saja
    $stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

header("Location: dashboard.php?success=hapus");
exit();
