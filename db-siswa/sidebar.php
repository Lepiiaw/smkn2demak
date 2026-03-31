<?php
// sidebar.php — Komponen sidebar dengan info admin & logout
$current_page = basename($_SERVER['PHP_SELF']);
$is_setting   = in_array($current_page, [
    'setting.php','setting_profil.php','setting_jurusan.php',
    'setting_tahunajaran.php','setting_akun.php'
]);
$admin_nama = $_SESSION['admin_nama'] ?? 'Administrator';
?>
<div class="sidebar" id="sidebar">
    <div class="logo">
        <a href="index.php">SMK <span>Bisa</span></a>
    </div>
    <div class="menu-sidebar">
        <ul>
            <li class="<?= $current_page == 'index.php' ? 'active' : '' ?>">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            </li>
        </ul>
        <ul>
            <li class="<?= $current_page == 'daftarsiswa.php' ? 'active' : '' ?>">
                <a href="daftarsiswa.php"><i class="fas fa-users"></i> Daftar Siswa</a>
            </li>
        </ul>
        <ul>
            <li class="<?= $is_setting ? 'active' : '' ?>">
                <a href="setting.php"><i class="fas fa-cog"></i> Setting</a>
            </li>
        </ul>
    </div>
    <!-- Admin info & logout di bagian bawah sidebar -->
    <div style="position:absolute;bottom:0;left:0;right:0;padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,0.1);">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-user" style="color:white;font-size:0.9rem;"></i>
            </div>
            <div style="overflow:hidden;">
                <div style="color:white;font-size:0.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?= htmlspecialchars($admin_nama) ?>
                </div>
                <div style="color:rgba(255,255,255,0.5);font-size:0.75rem;">Administrator</div>
            </div>
        </div>
        <a href="logout.php"
           onclick="return confirm('Yakin ingin keluar?')"
           style="display:flex;align-items:center;gap:8px;color:rgba(255,255,255,0.7);font-size:0.85rem;padding:8px 10px;border-radius:6px;transition:all 0.2s;text-decoration:none;">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </div>
</div>