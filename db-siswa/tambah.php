<?php
require_once 'auth_check.php';
include 'koneksi.php';

if (isset($_POST['btn-tambah'])) {
    $nama          = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nis           = mysqli_real_escape_string($conn, trim($_POST['nis']));
    $jurusan       = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
    $alamat        = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $nama_ayah     = mysqli_real_escape_string($conn, trim($_POST['nama_ayah']));
    $nama_ibu      = mysqli_real_escape_string($conn, trim($_POST['nama_ibu']));
    $tempat_lahir  = mysqli_real_escape_string($conn, trim($_POST['tempat_lahir']));
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);

    $cek_nis = mysqli_query($conn, "SELECT id FROM daftar_siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($cek_nis) > 0) {
        $error_msg = "NIS <strong>$nis</strong> sudah terdaftar! Gunakan NIS yang berbeda.";
    } else {
        $query  = "INSERT INTO daftar_siswa (nama,nis,jurusan,alamat,nama_ayah,nama_ibu,tempat_lahir,tanggal_lahir,jenis_kelamin)
                   VALUES('$nama','$nis','$jurusan','$alamat','$nama_ayah','$nama_ibu','$tempat_lahir','$tanggal_lahir','$jenis_kelamin')";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $_SESSION['msg']      = "Data siswa $nama berhasil ditambahkan!";
            $_SESSION['msg_type'] = 'success';
            header("Location: daftarsiswa.php");
            exit;
        } else {
            $error_msg = "Gagal menambahkan data: " . mysqli_error($conn);
        }
    }
}
$jur_list = mysqli_query($conn, "SELECT nama FROM jurusan WHERE status='Aktif' ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Tambah Data Siswa</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <div class="container-edit">
            <h3><i class="fas fa-user-plus"></i> Tambah Data Siswa Baru</h3>
            <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger" style="margin:1rem 2rem 0;">
                <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
            </div>
            <?php endif; ?>
            <div class="form-edit">
                <form method="post">
                    <div class="form-row">
                        <label>Nama Lengkap</label><span>:</span>
                        <input type="text" name="nama" required placeholder="Nama lengkap siswa"
                               value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>NIS</label><span>:</span>
                        <input type="text" name="nis" required placeholder="Nomor Induk Siswa"
                               value="<?= htmlspecialchars($_POST['nis'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Jurusan</label><span>:</span>
                        <select name="jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php
                            while ($jur = mysqli_fetch_assoc($jur_list)):
                                $sel = (($_POST['jurusan'] ?? '') == $jur['nama']) ? 'selected' : '';
                            ?>
                            <option value="<?= htmlspecialchars($jur['nama']) ?>" <?= $sel ?>>
                                <?= htmlspecialchars($jur['nama']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Alamat</label><span>:</span>
                        <textarea name="alamat" rows="3" required placeholder="Alamat lengkap"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <label>Nama Ayah</label><span>:</span>
                        <input type="text" name="nama_ayah" placeholder="Nama ayah"
                               value="<?= htmlspecialchars($_POST['nama_ayah'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Nama Ibu</label><span>:</span>
                        <input type="text" name="nama_ibu" placeholder="Nama ibu"
                               value="<?= htmlspecialchars($_POST['nama_ibu'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Tempat Lahir</label><span>:</span>
                        <input type="text" name="tempat_lahir" placeholder="Kota kelahiran"
                               value="<?= htmlspecialchars($_POST['tempat_lahir'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Tanggal Lahir</label><span>:</span>
                        <input type="date" name="tanggal_lahir"
                               value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <label>Jenis Kelamin</label><span>:</span>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" id="laki"
                                       <?= (($_POST['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'checked' : '' ?> required>
                                <label for="laki"><i class="fas fa-mars"></i> Laki-laki</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" id="perempuan"
                                       <?= (($_POST['jenis_kelamin'] ?? '') == 'Perempuan') ? 'checked' : '' ?>>
                                <label for="perempuan"><i class="fas fa-venus"></i> Perempuan</label>
                            </div>
                        </div>
                    </div>
                    <div class="btn-edit-container">
                        <a href="daftarsiswa.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" name="btn-tambah">
                            <i class="fas fa-plus"></i> Tambah Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}</script>
</body>
</html>