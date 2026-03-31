<?php
require_once 'auth_check.php';
include 'koneksi.php';

if (isset($_POST['btn-tambah'])) {
    $kode      = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode'])));
    $nama      = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $ketua     = mysqli_real_escape_string($conn, trim($_POST['ketua']));
    $cek       = mysqli_query($conn, "SELECT id FROM jurusan WHERE kode='$kode'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['msg'] = "Kode $kode sudah ada!"; $_SESSION['msg_type'] = 'danger';
    } else {
        mysqli_query($conn, "INSERT INTO jurusan (kode,nama,deskripsi,ketua) VALUES('$kode','$nama','$deskripsi','$ketua')");
        $_SESSION['msg'] = "Jurusan $nama berhasil ditambahkan!"; $_SESSION['msg_type'] = 'success';
    }
    header("Location: setting_jurusan.php"); exit;
}

if (isset($_POST['btn-edit'])) {
    $id        = (int)$_POST['id'];
    $kode      = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode'])));
    $nama      = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $ketua     = mysqli_real_escape_string($conn, trim($_POST['ketua']));
    $status    = mysqli_real_escape_string($conn, $_POST['status']);
    $cek       = mysqli_query($conn, "SELECT id FROM jurusan WHERE kode='$kode' AND id != $id");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['msg'] = "Kode $kode sudah digunakan!"; $_SESSION['msg_type'] = 'danger';
    } else {
        mysqli_query($conn, "UPDATE jurusan SET kode='$kode',nama='$nama',deskripsi='$deskripsi',ketua='$ketua',status='$status' WHERE id=$id");
        $_SESSION['msg'] = "Jurusan $nama berhasil diperbarui!"; $_SESSION['msg_type'] = 'success';
    }
    header("Location: setting_jurusan.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id    = (int)$_GET['hapus'];
    $data  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama FROM jurusan WHERE id=$id"));
    $pakai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM daftar_siswa WHERE jurusan='{$data['nama']}'"))['t'];
    if ($pakai > 0) {
        $_SESSION['msg'] = "Jurusan tidak bisa dihapus, masih digunakan $pakai siswa!"; $_SESSION['msg_type'] = 'danger';
    } else {
        mysqli_query($conn, "DELETE FROM jurusan WHERE id=$id");
        $_SESSION['msg'] = "Jurusan {$data['nama']} berhasil dihapus!"; $_SESSION['msg_type'] = 'success';
    }
    header("Location: setting_jurusan.php"); exit;
}

$jurusan_list = mysqli_query($conn, "SELECT j.*, (SELECT COUNT(*) FROM daftar_siswa ds WHERE ds.jurusan=j.nama) as total_siswa FROM jurusan j ORDER BY j.nama ASC");
$edit_data    = null;
if (isset($_GET['edit'])) {
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE id=" . (int)$_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jurusan — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Kelola Jurusan</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <div style="display:grid;grid-template-columns:1fr 1.8fr;gap:1.5rem;align-items:start;">
            <!-- Form tambah/edit -->
            <div class="container-edit" style="margin:0;max-width:100%;">
                <h3><i class="fas fa-<?= $edit_data ? 'edit' : 'plus' ?>"></i> <?= $edit_data ? 'Edit Jurusan' : 'Tambah Jurusan' ?></h3>
                <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-<?= $_SESSION['msg_type'] ?>" style="margin:1rem 2rem 0;">
                    <i class="fas fa-<?= $_SESSION['msg_type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= htmlspecialchars($_SESSION['msg']) ?>
                </div>
                <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
                <?php endif; ?>
                <div class="form-edit">
                    <form method="post">
                        <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                        <?php endif; ?>
                        <div class="form-row">
                            <label>Kode</label><span>:</span>
                            <input type="text" name="kode" required maxlength="10" placeholder="RPL"
                                   value="<?= htmlspecialchars($edit_data['kode'] ?? '') ?>"
                                   style="text-transform:uppercase;">
                        </div>
                        <div class="form-row">
                            <label>Nama Jurusan</label><span>:</span>
                            <input type="text" name="nama" required placeholder="Nama lengkap jurusan"
                                   value="<?= htmlspecialchars($edit_data['nama'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <label>Ketua Jurusan</label><span>:</span>
                            <input type="text" name="ketua" placeholder="Nama ketua jurusan"
                                   value="<?= htmlspecialchars($edit_data['ketua'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <label>Deskripsi</label><span>:</span>
                            <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                        </div>
                        <?php if ($edit_data): ?>
                        <div class="form-row">
                            <label>Status</label><span>:</span>
                            <select name="status">
                                <option value="Aktif"       <?= $edit_data['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= $edit_data['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="btn-edit-container">
                            <?php if ($edit_data): ?>
                            <a href="setting_jurusan.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;"><i class="fas fa-times"></i> Batal</a>
                            <button type="submit" name="btn-edit"><i class="fas fa-save"></i> Simpan</button>
                            <?php else: ?>
                            <a href="setting.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" name="btn-tambah"><i class="fas fa-plus"></i> Tambah</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Tabel jurusan -->
            <div class="container">
                <div class="header"><h3><i class="fas fa-layer-group"></i> Daftar Jurusan</h3></div>
                <div class="table-responsive" style="padding:1.5rem;">
                    <table class="content-table">
                        <thead>
                            <tr><th>Kode</th><th>Nama Jurusan</th><th>Ketua</th><th>Siswa</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($jurusan_list) > 0):
                                while ($j = mysqli_fetch_assoc($jurusan_list)): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($j['kode']) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($j['nama']) ?>
                                    <?php if ($j['deskripsi']): ?>
                                    <small style="display:block;color:#999;font-size:0.8rem;"><?= htmlspecialchars(substr($j['deskripsi'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($j['ketua'] ?: '-') ?></td>
                                <td><span class="badge" style="background:#e8f4fd;color:#2980b9;"><?= $j['total_siswa'] ?></span></td>
                                <td><span class="badge <?= $j['status'] == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>"><?= $j['status'] ?></span></td>
                                <td class="content-setting">
                                    <a href="?edit=<?= $j['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i></a>
                                    <a href="?hapus=<?= $j['id'] ?>" class="btn-delete"
                                       onclick="return confirm('Hapus jurusan <?= htmlspecialchars(addslashes($j['nama'])) ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" style="text-align:center;padding:2rem;color:#999;">Belum ada jurusan</td></tr>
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