<?php
require_once 'auth_check.php';
include 'koneksi.php';

if (!isset($_GET['id'])) { header("Location: daftarsiswa.php"); exit; }
$id     = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM daftar_siswa WHERE id = $id");
if (mysqli_num_rows($result) == 0) { header("Location: daftarsiswa.php"); exit; }
$row = mysqli_fetch_assoc($result);

if (isset($_POST['btn-edit'])) {
    $nama          = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nis           = mysqli_real_escape_string($conn, trim($_POST['nis']));
    $jurusan       = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
    $alamat        = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $nama_ayah     = mysqli_real_escape_string($conn, trim($_POST['nama_ayah']));
    $nama_ibu      = mysqli_real_escape_string($conn, trim($_POST['nama_ibu']));
    $tempat_lahir  = mysqli_real_escape_string($conn, trim($_POST['tempat_lahir']));
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);

    $cek_nis = mysqli_query($conn, "SELECT id FROM daftar_siswa WHERE nis='$nis' AND id != $id");
    if (mysqli_num_rows($cek_nis) > 0) {
        $error_msg = "NIS <strong>$nis</strong> sudah digunakan siswa lain!";
        $row = array_merge($row, $_POST);
    } else {
        $q = "UPDATE daftar_siswa SET
                nama='$nama', nis='$nis', jurusan='$jurusan', alamat='$alamat',
                nama_ayah='$nama_ayah', nama_ibu='$nama_ibu',
                tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir',
                jenis_kelamin='$jenis_kelamin'
              WHERE id=$id";
        if (mysqli_query($conn, $q)) {
            $_SESSION['msg']      = "Data siswa $nama berhasil diperbarui!";
            $_SESSION['msg_type'] = 'success';
            header("Location: daftarsiswa.php");
            exit;
        } else {
            $error_msg = "Gagal memperbarui: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Edit Data Siswa</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <div class="container-edit">
            <h3><i class="fas fa-user-edit"></i> Edit Data Siswa</h3>
            <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger" style="margin:1rem 2rem 0;">
                <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
            </div>
            <?php endif; ?>
            <div class="form-edit">
                <form method="post">
                    <div class="form-row">
                        <label>Nama Lengkap</label><span>:</span>
                        <input type="text" name="nama" required value="<?= htmlspecialchars($row['nama']) ?>">
                    </div>
                    <div class="form-row">
                        <label>NIS</label><span>:</span>
                        <input type="text" name="nis" required value="<?= htmlspecialchars($row['nis']) ?>">
                    </div>
                    <div class="form-row">
                        <label>Jurusan</label><span>:</span>
                        <select name="jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php
                            $jur_list = mysqli_query($conn, "SELECT nama FROM jurusan WHERE status='Aktif' ORDER BY nama ASC");
                            $found    = false;
                            while ($jur = mysqli_fetch_assoc($jur_list)):
                                $sel = ($row['jurusan'] == $jur['nama']) ? 'selected' : '';
                                if ($sel) $found = true;
                            ?>
                            <option value="<?= htmlspecialchars($jur['nama']) ?>" <?= $sel ?>>
                                <?= htmlspecialchars($jur['nama']) ?>
                            </option>
                            <?php endwhile; ?>
                            <?php if (!$found && !empty($row['jurusan'])): ?>
                            <option value="<?= htmlspecialchars($row['jurusan']) ?>" selected>
                                <?= htmlspecialchars($row['jurusan']) ?> (nonaktif)
                            </option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Alamat</label><span>:</span>
                        <textarea name="alamat" rows="3" required><?= htmlspecialchars($row['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <label>Nama Ayah</label><span>:</span>
                        <input type="text" name="nama_ayah" value="<?= htmlspecialchars($row['nama_ayah']) ?>">
                    </div>
                    <div class="form-row">
                        <label>Nama Ibu</label><span>:</span>
                        <input type="text" name="nama_ibu" value="<?= htmlspecialchars($row['nama_ibu']) ?>">
                    </div>
                    <div class="form-row">
                        <label>Tempat Lahir</label><span>:</span>
                        <input type="text" name="tempat_lahir" value="<?= htmlspecialchars($row['tempat_lahir']) ?>">
                    </div>
                    <div class="form-row">
                        <label>Tanggal Lahir</label><span>:</span>
                        <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($row['tanggal_lahir'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Jenis Kelamin</label><span>:</span>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" id="laki"
                                       <?= ($row['jenis_kelamin'] == 'Laki-laki') ? 'checked' : '' ?> required>
                                <label for="laki"><i class="fas fa-mars"></i> Laki-laki</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" id="perempuan"
                                       <?= ($row['jenis_kelamin'] == 'Perempuan') ? 'checked' : '' ?>>
                                <label for="perempuan"><i class="fas fa-venus"></i> Perempuan</label>
                            </div>
                        </div>
                    </div>
                    <div class="btn-edit-container">
                        <a href="daftarsiswa.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" name="btn-edit">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}</script>
</body>
</html>