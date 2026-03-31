<?php
// koneksi.php — Koneksi database
// SESUAIKAN host/user/pass jika berbeda dari default XAMPP

$host = "localhost";
$user = "root";
$pass = "";          // kosong di XAMPP default
$db   = "db_sekolah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Tampilkan pesan error yang ramah pengguna (bukan error mentah)
    die("
    <div style='font-family:sans-serif;padding:2rem;background:#fff;max-width:500px;margin:4rem auto;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,0.1);border-left:5px solid #e74141;'>
        <h3 style='color:#e74141;margin:0 0 1rem'>Koneksi Database Gagal</h3>
        <p style='color:#555'>Tidak dapat terhubung ke database <strong>db_sekolah</strong>.</p>
        <p style='color:#888;font-size:0.9rem'>Pastikan:</p>
        <ul style='color:#888;font-size:0.9rem'>
            <li>XAMPP/MySQL sudah dijalankan</li>
            <li>Database <strong>db_sekolah</strong> sudah dibuat (import <strong>db_sekolah.sql</strong>)</li>
            <li>Username/password di <strong>koneksi.php</strong> sudah benar</li>
        </ul>
        <p style='color:#999;font-size:0.8rem'>Error: " . mysqli_connect_error() . "</p>
    </div>");
}

mysqli_set_charset($conn, "utf8mb4");
?>