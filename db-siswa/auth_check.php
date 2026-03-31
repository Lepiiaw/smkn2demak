<?php
// auth_check.php — Wajib di-include di semua halaman protected
// Letakkan SEBELUM output HTML apapun

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    // Simpan halaman yang mau dikunjungi agar bisa redirect setelah login
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}
?>