<?php
require_once 'auth_check.php';
include 'koneksi.php';

$total_siswa     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_siswa"))['total'];
$total_laki      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_siswa WHERE jenis_kelamin='Laki-laki'"))['total'];
$total_perempuan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_siswa WHERE jenis_kelamin='Perempuan'"))['total'];
$tahun_aktif     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tahun_ajaran WHERE status='Aktif' LIMIT 1"));
$total_jurusan   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jurusan WHERE status='Aktif'"))['total'];
$profil          = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_sekolah, kepala_sekolah FROM profil_sekolah LIMIT 1"));

$siswa_baru = mysqli_query($conn,
    "SELECT nama, nis, jurusan, jenis_kelamin, created_at
     FROM daftar_siswa ORDER BY created_at DESC LIMIT 6");

$per_jurusan = mysqli_query($conn,
    "SELECT j.kode, j.nama,
            COUNT(ds.id) as total,
            SUM(ds.jenis_kelamin='Laki-laki') as laki,
            SUM(ds.jenis_kelamin='Perempuan') as perempuan
     FROM jurusan j
     LEFT JOIN daftar_siswa ds ON ds.jurusan = j.nama
     WHERE j.status = 'Aktif'
     GROUP BY j.id ORDER BY total DESC");

$bulan_ini = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM daftar_siswa
     WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SKADA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== WELCOME BANNER ===== */
        .welcome-banner {
            background: linear-gradient(135deg, #2D3250 0%, #424769 55%, #7077A1 100%);
            border-radius: 16px;
            padding: 1.8rem 2.2rem;
            margin-bottom: 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(45,50,80,0.3);
            animation: fadeUp 0.45s ease both;
        }
        .welcome-banner::before {
            content: '';
            position: absolute; right: -50px; top: -50px;
            width: 200px; height: 200px; border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }
        .welcome-banner::after {
            content: '';
            position: absolute; right: 100px; bottom: -70px;
            width: 150px; height: 150px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .welcome-text { z-index: 1; }
        .welcome-text h2 {
            color: #fff; font-size: 1.45rem; margin: 0 0 6px;
            font-weight: 700;
        }
        .welcome-text p { color: rgba(255,255,255,0.68); font-size: 0.88rem; margin: 0; }
        .welcome-meta { display: flex; gap: 1.2rem; z-index: 1; }
        .wm-box {
            text-align: center;
            background: rgba(255,255,255,0.12);
            padding: 0.8rem 1.4rem;
            border-radius: 12px;
            backdrop-filter: blur(4px);
        }
        .wm-num   { display: block; font-size: 1.7rem; font-weight: 700; color: #fff; line-height: 1; }
        .wm-label { display: block; font-size: 0.72rem; color: rgba(255,255,255,0.65); margin-top: 4px; }

        /* ===== STAT CARDS ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.2rem;
            margin-bottom: 1.75rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.35rem 1.4rem;
            box-shadow: 0 2px 14px rgba(0,0,0,0.07);
            display: flex; align-items: center; gap: 1rem;
            position: relative; overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
            animation: fadeUp 0.5s ease both;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,0,0,0.12); }
        .stat-card::after {
            content: '';
            position: absolute; right: -20px; top: -20px;
            width: 90px; height: 90px; border-radius: 50%;
            opacity: 0.07;
        }
        .stat-card.c-blue  { border-left: 5px solid #3498db; }
        .stat-card.c-blue::after  { background: #3498db; }
        .stat-card.c-pink  { border-left: 5px solid #e84393; }
        .stat-card.c-pink::after  { background: #e84393; }
        .stat-card.c-green { border-left: 5px solid #06925e; }
        .stat-card.c-green::after { background: #06925e; }
        .stat-card.c-amber { border-left: 5px solid #f39c12; }
        .stat-card.c-amber::after { background: #f39c12; }

        .stat-ico {
            width: 54px; height: 54px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.45rem; flex-shrink: 0;
        }
        .stat-ico.blue  { background: #ebf5fb; color: #3498db; }
        .stat-ico.pink  { background: #fde8f3; color: #e84393; }
        .stat-ico.green { background: #e8f8f2; color: #06925e; }
        .stat-ico.amber { background: #fef5e7; color: #f39c12; }

        .stat-txt h4 {
            font-size: 0.75rem; color: #aaa; margin: 0 0 3px;
            text-transform: uppercase; letter-spacing: 0.6px; font-weight: 600;
        }
        .stat-txt h2 { font-size: 2rem; font-weight: 700; color: var(--text-dark); margin: 0; line-height: 1; }
        .stat-txt small { font-size: 0.75rem; color: #bbb; }

        /* ===== QUICK ACCESS ===== */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
            margin-bottom: 1.75rem;
        }
        .quick-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.1rem 1.4rem;
            box-shadow: 0 2px 14px rgba(0,0,0,0.07);
            display: flex; align-items: center; gap: 1rem;
            text-decoration: none; color: var(--text-dark);
            border: 2px solid transparent;
            transition: transform 0.22s, box-shadow 0.22s, border-color 0.22s;
            animation: fadeUp 0.5s ease 0.08s both;
        }
        .quick-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(0,0,0,0.12);
            border-color: var(--accent-color);
        }
        .quick-ico {
            width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }
        .quick-txt h4 { font-size: 0.9rem; font-weight: 700; margin: 0 0 2px; }
        .quick-txt p  { font-size: 0.78rem; color: #aaa; margin: 0; }

        /* ===== PANEL ===== */
        .mid-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 1.2rem;
        }
        .panel {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 14px rgba(0,0,0,0.07);
            overflow: hidden;
            animation: fadeUp 0.5s ease 0.12s both;
        }
        .panel-head {
            padding: 1rem 1.4rem;
            background: var(--primary-color);
            border-bottom: 3px solid #ff4757;
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-head h3 { color: #fff; font-size: 0.97rem; font-weight: 600; margin: 0; }
        .panel-head a  { color: rgba(255,255,255,0.7); font-size: 0.8rem; text-decoration: none; transition: color 0.2s; }
        .panel-head a:hover { color: #fff; }
        .panel-body { padding: 1.2rem 1.4rem; }

        /* Progress jurusan */
        .j-row { margin-bottom: 1.1rem; }
        .j-row:last-child { margin-bottom: 0; }
        .j-meta {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 5px; gap: 6px;
        }
        .j-left { display: flex; align-items: center; gap: 6px; min-width: 0; }
        .j-kode {
            font-size: 0.7rem; font-weight: 700;
            background: var(--primary-color); color: #fff;
            padding: 2px 8px; border-radius: 20px; white-space: nowrap;
        }
        .j-nama {
            font-size: 0.85rem; font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .j-right { display: flex; gap: 10px; font-size: 0.8rem; align-items: center; flex-shrink: 0; }
        .j-right .lk { color: #3498db; }
        .j-right .pr { color: #e84393; }
        .j-right .tot { font-weight: 700; color: var(--text-dark); }
        .bar-wrap { background: #eff0f2; border-radius: 20px; height: 8px; overflow: hidden; }
        .bar-fill {
            height: 100%; border-radius: 20px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            transition: width 0.9s cubic-bezier(.25,.8,.25,1);
            width: 0%;
        }

        /* Siswa terbaru */
        .s-item {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 0; border-bottom: 1px solid #f5f5f5;
        }
        .s-item:last-child { border-bottom: none; }
        .s-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.95rem; flex-shrink: 0;
        }
        .s-detail { flex: 1; min-width: 0; }
        .s-detail .nm {
            font-weight: 600; font-size: 0.88rem; color: var(--text-dark);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .s-detail .sub { font-size: 0.77rem; color: #bbb; }
        .s-date { font-size: 0.73rem; color: #ccc; white-space: nowrap; }

        /* ===== ANIMASI ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1100px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 900px) {
            .mid-grid { grid-template-columns: 1fr; }
            .quick-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .quick-grid { grid-template-columns: 1fr; }
            .welcome-meta { display: none; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <div class="navbar-brand">Dashboard</div>
</div>

<?php include 'sidebar.php'; ?>

<section class="content">

    <!-- ===== WELCOME BANNER ===== -->
    <div class="welcome-banner">
        <div class="welcome-text">
            <h2>
                <i class="fas fa-graduation-cap" style="margin-right:8px;opacity:0.85;"></i>
                Halo, <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?>!
            </h2>
            <p>
                <?php if ($tahun_aktif): ?>
                    <i class="fas fa-calendar-check" style="margin-right:4px;"></i>
                    Tahun Ajaran <?= htmlspecialchars($tahun_aktif['tahun']) ?> &mdash; Semester <?= htmlspecialchars($tahun_aktif['semester']) ?>
                <?php else: ?>
                    <i class="fas fa-exclamation-triangle" style="margin-right:4px;"></i>
                    Belum ada tahun ajaran aktif &mdash;
                    <a href="setting_tahunajaran.php" style="color:#fff;font-weight:600;">Atur sekarang</a>
                <?php endif; ?>
                &nbsp;&bull;&nbsp; <?= htmlspecialchars($profil['nama_sekolah'] ?? 'SKADA') ?>
            </p>
        </div>
        <div class="welcome-meta">
            <div class="wm-box">
                <span class="wm-num"><?= $total_siswa ?></span>
                <span class="wm-label">Total Siswa</span>
            </div>
            <div class="wm-box">
                <span class="wm-num"><?= $total_jurusan ?></span>
                <span class="wm-label">Jurusan</span>
            </div>
            <div class="wm-box">
                <span class="wm-num"><?= $bulan_ini ?></span>
                <span class="wm-label">Baru Bulan Ini</span>
            </div>
        </div>
    </div>

    <!-- ===== STAT CARDS ===== -->
    <div class="stat-grid">
        <div class="stat-card c-blue" style="animation-delay:0.05s">
            <div class="stat-ico blue"><i class="fas fa-users"></i></div>
            <div class="stat-txt">
                <h4>Total Siswa</h4>
                <h2><?= $total_siswa ?></h2>
                <small><?= $bulan_ini > 0 ? "+$bulan_ini bulan ini" : "Belum ada penambahan" ?></small>
            </div>
        </div>
        <div class="stat-card c-blue" style="animation-delay:0.1s">
            <div class="stat-ico blue"><i class="fas fa-mars"></i></div>
            <div class="stat-txt">
                <h4>Laki-laki</h4>
                <h2><?= $total_laki ?></h2>
                <small><?= $total_siswa > 0 ? round(($total_laki/$total_siswa)*100) : 0 ?>% dari total</small>
            </div>
        </div>
        <div class="stat-card c-pink" style="animation-delay:0.15s">
            <div class="stat-ico pink"><i class="fas fa-venus"></i></div>
            <div class="stat-txt">
                <h4>Perempuan</h4>
                <h2><?= $total_perempuan ?></h2>
                <small><?= $total_siswa > 0 ? round(($total_perempuan/$total_siswa)*100) : 0 ?>% dari total</small>
            </div>
        </div>
        <div class="stat-card c-green" style="animation-delay:0.2s">
            <div class="stat-ico green"><i class="fas fa-layer-group"></i></div>
            <div class="stat-txt">
                <h4>Jurusan Aktif</h4>
                <h2><?= $total_jurusan ?></h2>
                <small>Program keahlian</small>
            </div>
        </div>
    </div>

    <!-- ===== QUICK ACCESS ===== -->
    <div class="quick-grid">
        <a href="tambah.php" class="quick-card">
            <div class="quick-ico" style="background:#e8f8f2;color:#06925e;">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="quick-txt">
                <h4>Tambah Siswa</h4>
                <p>Daftarkan siswa baru</p>
            </div>
            <i class="fas fa-chevron-right" style="margin-left:auto;color:#ddd;font-size:0.85rem;"></i>
        </a>
        <a href="daftarsiswa.php" class="quick-card">
            <div class="quick-ico" style="background:#ebf5fb;color:#3498db;">
                <i class="fas fa-list-ul"></i>
            </div>
            <div class="quick-txt">
                <h4>Daftar Siswa</h4>
                <p>Kelola data <?= $total_siswa ?> siswa</p>
            </div>
            <i class="fas fa-chevron-right" style="margin-left:auto;color:#ddd;font-size:0.85rem;"></i>
        </a>
        <a href="setting.php" class="quick-card">
            <div class="quick-ico" style="background:#f0eeff;color:#7077A1;">
                <i class="fas fa-sliders-h"></i>
            </div>
            <div class="quick-txt">
                <h4>Pengaturan</h4>
                <p>Profil, jurusan & akun</p>
            </div>
            <i class="fas fa-chevron-right" style="margin-left:auto;color:#ddd;font-size:0.85rem;"></i>
        </a>
    </div>

    <!-- ===== BAWAH: Statistik Jurusan + Siswa Terbaru ===== -->
    <div class="mid-grid">

        <!-- Statistik per jurusan -->
        <div class="panel">
            <div class="panel-head">
                <h3><i class="fas fa-chart-bar" style="margin-right:8px;"></i>Statistik per Jurusan</h3>
                <a href="setting_jurusan.php"><i class="fas fa-cog"></i> Kelola</a>
            </div>
            <div class="panel-body">
                <?php if (mysqli_num_rows($per_jurusan) > 0):
                    while ($pj = mysqli_fetch_assoc($per_jurusan)):
                        $persen = $total_siswa > 0 ? round(($pj['total']/$total_siswa)*100) : 0;
                ?>
                <div class="j-row">
                    <div class="j-meta">
                        <div class="j-left">
                            <span class="j-kode"><?= htmlspecialchars($pj['kode']) ?></span>
                            <span class="j-nama"><?= htmlspecialchars($pj['nama']) ?></span>
                        </div>
                        <div class="j-right">
                            <span class="lk"><i class="fas fa-mars"></i> <?= (int)$pj['laki'] ?></span>
                            <span class="pr"><i class="fas fa-venus"></i> <?= (int)$pj['perempuan'] ?></span>
                            <span class="tot"><?= $pj['total'] ?></span>
                        </div>
                    </div>
                    <div class="bar-wrap">
                        <div class="bar-fill" data-width="<?= $persen ?>"></div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div style="text-align:center;padding:2.5rem 1rem;color:#bbb;">
                    <i class="fas fa-inbox" style="font-size:2.5rem;display:block;margin-bottom:1rem;opacity:0.3;"></i>
                    <p style="margin-bottom:1rem;">Belum ada data jurusan.</p>
                    <a href="setting_jurusan.php" class="btn btn-primary" style="display:inline-flex;font-size:0.85rem;padding:8px 18px;">
                        <i class="fas fa-plus"></i> Tambah Jurusan
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Siswa terbaru -->
        <div class="panel">
            <div class="panel-head">
                <h3><i class="fas fa-user-clock" style="margin-right:8px;"></i>Siswa Terbaru</h3>
                <a href="daftarsiswa.php">Lihat semua <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="panel-body" style="padding-top:0.5rem;">
                <?php if (mysqli_num_rows($siswa_baru) > 0):
                    while ($s = mysqli_fetch_assoc($siswa_baru)):
                        $inisial = mb_strtoupper(mb_substr($s['nama'], 0, 1));
                        $warna   = $s['jenis_kelamin'] === 'Laki-laki' ? '#3498db' : '#e84393';
                        $tgl     = date('d M Y', strtotime($s['created_at']));
                ?>
                <div class="s-item">
                    <div class="s-avatar" style="background:<?= $warna ?>;"><?= $inisial ?></div>
                    <div class="s-detail">
                        <div class="nm"><?= htmlspecialchars($s['nama']) ?></div>
                        <div class="sub"><?= htmlspecialchars($s['nis']) ?> &bull; <?= htmlspecialchars($s['jurusan']) ?></div>
                    </div>
                    <div class="s-date"><?= $tgl ?></div>
                </div>
                <?php endwhile; else: ?>
                <div style="text-align:center;padding:2.5rem 1rem;color:#bbb;">
                    <i class="fas fa-users" style="font-size:2.5rem;display:block;margin-bottom:1rem;opacity:0.3;"></i>
                    <p style="margin-bottom:1rem;">Belum ada data siswa.</p>
                    <a href="tambah.php" class="btn btn-success" style="display:inline-flex;font-size:0.85rem;padding:8px 18px;">
                        <i class="fas fa-plus"></i> Tambah Siswa
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</section>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // Animasi progress bar pakai data-width
    window.addEventListener('load', function () {
        setTimeout(function () {
            document.querySelectorAll('.bar-fill').forEach(function (bar) {
                bar.style.width = bar.getAttribute('data-width') + '%';
            });
        }, 150);
    });
</script>

</body>
</html>