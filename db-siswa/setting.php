<?php
require_once 'auth_check.php';
include 'koneksi.php';

$profil        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1"));
$total_siswa   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM daftar_siswa"))['t'];
$total_jurusan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM jurusan WHERE status='Aktif'"))['t'];
$tahun_aktif   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tahun_ajaran WHERE status='Aktif' LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Setting Sistem</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <div class="setting-hero">
            <div class="setting-hero-text">
                <h2><i class="fas fa-cog"></i> Pengaturan Sistem</h2>
                <p>Kelola konfigurasi sekolah, jurusan, tahun ajaran, dan akun admin</p>
            </div>
            <div class="setting-hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $total_siswa ?></span>
                    <span class="hero-stat-label">Total Siswa</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $total_jurusan ?></span>
                    <span class="hero-stat-label">Jurusan Aktif</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $tahun_aktif ? $tahun_aktif['tahun'] : '-' ?></span>
                    <span class="hero-stat-label">Tahun Aktif</span>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?= $_SESSION['msg_type'] ?>" style="margin-bottom:1.5rem;">
            <i class="fas fa-<?= $_SESSION['msg_type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
            <?= htmlspecialchars($_SESSION['msg']) ?>
        </div>
        <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
        <?php endif; ?>

        <div class="setting-grid">
            <a href="setting_profil.php" class="setting-card">
                <div class="setting-card-icon" style="background:linear-gradient(135deg,#2D3250,#7077A1);">
                    <i class="fas fa-school"></i>
                </div>
                <div class="setting-card-body">
                    <h4>Profil Sekolah</h4>
                    <p>Nama sekolah, alamat, kepala sekolah, visi misi</p>
                </div>
                <div class="setting-card-meta">
                    <span><?= htmlspecialchars($profil['nama_sekolah'] ?? 'SMK Bisa') ?></span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
            <a href="setting_jurusan.php" class="setting-card">
                <div class="setting-card-icon" style="background:linear-gradient(135deg,#06925e,#2ecc71);">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="setting-card-body">
                    <h4>Kelola Jurusan</h4>
                    <p>Tambah, edit, dan nonaktifkan jurusan</p>
                </div>
                <div class="setting-card-meta">
                    <span><?= $total_jurusan ?> Jurusan Aktif</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
            <a href="setting_tahunajaran.php" class="setting-card">
                <div class="setting-card-icon" style="background:linear-gradient(135deg,#e67e22,#f39c12);">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="setting-card-body">
                    <h4>Tahun Ajaran</h4>
                    <p>Atur tahun ajaran dan semester aktif</p>
                </div>
                <div class="setting-card-meta">
                    <span><?= $tahun_aktif ? $tahun_aktif['tahun'] . ' ' . $tahun_aktif['semester'] : 'Belum diatur' ?></span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
            <a href="setting_akun.php" class="setting-card">
                <div class="setting-card-icon" style="background:linear-gradient(135deg,#8e44ad,#9b59b6);">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="setting-card-body">
                    <h4>Akun Admin</h4>
                    <p>Ubah username, password administrator</p>
                </div>
                <div class="setting-card-meta">
                    <span><?= htmlspecialchars($_SESSION['admin_username']) ?></span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        <!-- Info Sekolah Preview -->
        <div class="container" style="margin-top:1.5rem;">
            <div class="header"><h3><i class="fas fa-info-circle"></i> Informasi Sekolah</h3></div>
            <div class="profil-preview">
                <div class="profil-preview-logo">
                    <?php if (!empty($profil['logo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($profil['logo']) ?>" alt="Logo">
                    <?php else: ?>
                    <div class="profil-logo-placeholder"><i class="fas fa-school"></i></div>
                    <?php endif; ?>
                    <span class="badge-akreditasi">Akreditasi <?= htmlspecialchars($profil['akreditasi'] ?? 'B') ?></span>
                </div>
                <div class="profil-preview-info">
                    <h2><?= htmlspecialchars($profil['nama_sekolah'] ?? 'SMK Bisa') ?></h2>
                    <p class="profil-npsn">NPSN: <?= htmlspecialchars($profil['npsn'] ?? '-') ?></p>
                    <div class="profil-detail-grid">
                        <div class="profil-detail-item"><i class="fas fa-map-marker-alt"></i><span><?= htmlspecialchars(($profil['alamat'] ?? '-') . ', ' . ($profil['kota'] ?? '') . ', ' . ($profil['provinsi'] ?? '')) ?></span></div>
                        <div class="profil-detail-item"><i class="fas fa-phone"></i><span><?= htmlspecialchars($profil['telepon'] ?? '-') ?></span></div>
                        <div class="profil-detail-item"><i class="fas fa-envelope"></i><span><?= htmlspecialchars($profil['email'] ?? '-') ?></span></div>
                        <div class="profil-detail-item"><i class="fas fa-user-tie"></i><span>Kepsek: <?= htmlspecialchars($profil['kepala_sekolah'] ?? '-') ?></span></div>
                    </div>
                    <?php if (!empty($profil['visi'])): ?>
                    <div class="profil-visi">
                        <strong>Visi:</strong>
                        <p><?= htmlspecialchars($profil['visi']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}</script>
</body>
</html>