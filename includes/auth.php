<?php
// ============================================
// Auth Middleware - Cek Session Login
// ============================================

session_start();

function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function sudahLogin() {
    return isset($_SESSION['user_id']);
}
