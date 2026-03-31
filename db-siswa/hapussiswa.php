<?php
require_once 'auth_check.php';
include 'koneksi.php';

if (!isset($_GET['id'])) { header("Location: daftarsiswa.php"); exit; }
$id    = (int)$_GET['id'];
$check = mysqli_query($conn, "SELECT nama FROM daftar_siswa WHERE id=$id");
if (mysqli_num_rows($check) == 0) {
    $_SESSION['msg']      = "Data tidak ditemukan.";
    $_SESSION['msg_type'] = 'danger';
    header("Location: daftarsiswa.php"); exit;
}
$data = mysqli_fetch_assoc($check);
if (mysqli_query($conn, "DELETE FROM daftar_siswa WHERE id=$id")) {
    $_SESSION['msg']      = "Data siswa {$data['nama']} berhasil dihapus!";
    $_SESSION['msg_type'] = 'success';
} else {
    $_SESSION['msg']      = "Gagal menghapus: " . mysqli_error($conn);
    $_SESSION['msg_type'] = 'danger';
}
header("Location: daftarsiswa.php");
exit;