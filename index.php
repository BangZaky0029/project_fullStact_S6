<?php
// ============================================
// Index - Entry Point / Router
// ============================================

require_once __DIR__ . '/includes/auth.php';

if (sudahLogin()) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit();
