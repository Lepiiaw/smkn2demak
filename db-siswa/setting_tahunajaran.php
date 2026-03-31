<?php
require_once 'auth_check.php';
include 'koneksi.php';

if (isset($_POST['btn-tambah'])) {
    $tahun    = mysqli_real_escape_string($conn, trim($_POST['tahun']));
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $cek      = mysqli_query($conn, "SELECT id FROM tahun_ajaran WHERE tahun='$tahun' AND semester='$semester'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['msg'] = "Tahun ajaran $tahun $semester sudah ada!"; $_SESSION['msg_type'] = 'danger';
    } else {
        mysqli_query($conn, "INSERT INTO tahun_ajaran (tahun,semester) VALUES('$tahun','$semester')");
        $_SESSION['msg'] = "Tahun ajaran $tahun $semester berhasil ditambahkan!"; $_SESSION['msg_type'] = 'success';
    }
    header("Location: setting_tahunajaran.php"); exit;
}

if (isset($_GET['aktifkan'])) {
    $id = (int)$_GET['aktifkan'];
    mysqli_query($conn, "UPDATE tahun_ajaran SET status='Tidak Aktif'");
    mysqli_query($conn, "UPDATE tahun_ajaran SET status='Aktif' WHERE id=$id");
    $ta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tahun_ajaran WHERE id=$id"));
    $_SESSION['msg'] = "Tahun ajaran {$ta['tahun']} {$ta['semester']} diaktifkan!"; $_SESSION['msg_type'] = 'success';
    header("Location: setting_tahunajaran.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id   = (int)$_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tahun_ajaran WHERE id=$id"));
    if ($data['status'] == 'Aktif') {
        $_SESSION['msg'] = "Tahun ajaran aktif tidak bisa dihapus!"; $_SESSION['msg_type'] = 'danger';
    } else {
        mysqli_query($conn, "DELETE FROM tahun_ajaran WHERE id=$id");
        $_SESSION['msg'] = "Tahun ajaran {$data['tahun']} {$data['semester']} dihapus!"; $_SESSION['msg_type'] = 'success';
    }
    header("Location: setting_tahunajaran.php"); exit;
}

$ta_list  = mysqli_query($conn, "SELECT * FROM tahun_ajaran ORDER BY tahun DESC, semester ASC");
$ta_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tahun_ajaran WHERE status='Aktif' LIMIT 1"));

$tahun_skrg   = (int)date('Y');
$tahun_options = [];
for ($y = $tahun_skrg - 1; $y <= $tahun_skrg + 3; $y++) {
    $tahun_options[] = $y . '/' . ($y + 1);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tahun Ajaran — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Tahun Ajaran</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <?php if ($ta_aktif): ?>
        <div class="ta-aktif-banner"><i class="fas fa-calendar-check"></i><div><strong>Tahun Ajaran Aktif</strong><span><?= htmlspecialchars($ta_aktif['tahun'] . ' — Semester ' . $ta_aktif['semester']) ?></span></div></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?= $_SESSION['msg_type'] ?>" style="margin-bottom:1.5rem;">
            <i class="fas fa-<?= $_SESSION['msg_type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
            <?= htmlspecialchars($_SESSION['msg']) ?>
        </div>
        <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
        <?php endif; ?>
        <div style="display:grid;grid-template-columns:320px 1fr;gap:1.5rem;align-items:start;">
            <!-- Form tambah -->
            <div class="container-edit" style="margin:0;max-width:100%;">
                <h3><i class="fas fa-plus-circle"></i> Tambah Tahun Ajaran</h3>
                <div class="form-edit">
                    <form method="post">
                        <div class="form-row">
                            <label>Tahun</label><span>:</span>
                            <select name="tahun">
                                <?php foreach ($tahun_options as $opt): ?>
                                <option value="<?= $opt ?>"><?= $opt ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <label>Semester</label><span>:</span>
                            <select name="semester">
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="btn-edit-container">
                            <a href="setting.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" name="btn-tambah"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Tabel tahun ajaran -->
            <div class="container">
                <div class="header"><h3><i class="fas fa-calendar-alt"></i> Daftar Tahun Ajaran</h3></div>
                <div class="table-responsive" style="padding:1.5rem;">
                    <table class="content-table">
                        <thead>
                            <tr><th>Tahun</th><th>Semester</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($ta_list) > 0):
                                mysqli_data_seek($ta_list, 0);
                                while ($ta = mysqli_fetch_assoc($ta_list)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($ta['tahun']) ?></strong></td>
                                <td><?= htmlspecialchars($ta['semester']) ?></td>
                                <td>
                                    <?php if ($ta['status'] == 'Aktif'): ?>
                                    <span class="badge badge-aktif"><i class="fas fa-check-circle"></i> Aktif</span>
                                    <?php else: ?>
                                    <span class="badge badge-nonaktif">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="content-setting">
                                    <?php if ($ta['status'] != 'Aktif'): ?>
                                    <a href="?aktifkan=<?= $ta['id'] ?>" class="btn-edit"
                                       onclick="return confirm('Aktifkan tahun ajaran ini? Tahun ajaran lain akan dinonaktifkan.')">
                                        <i class="fas fa-toggle-on"></i> Aktifkan
                                    </a>
                                    <a href="?hapus=<?= $ta['id'] ?>" class="btn-delete"
                                       onclick="return confirm('Hapus tahun ajaran ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <span style="color:#999;font-size:0.85rem;"><i class="fas fa-lock"></i> Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="4" style="text-align:center;padding:2rem;color:#999;">Belum ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}</script>
</body>
</html>