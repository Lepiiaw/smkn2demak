<?php
require_once 'auth_check.php';
include 'koneksi.php';

$admin_id = $_SESSION['admin_id'];
$admin    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE id=$admin_id"));

if (isset($_POST['btn-simpan'])) {
    $nama        = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $username    = mysqli_real_escape_string($conn, trim($_POST['username']));
    $pw_lama     = $_POST['password_lama'];
    $pw_baru     = $_POST['password_baru'];
    $pw_konfirm  = $_POST['password_konfirm'];

    // Verifikasi password lama
    if (!password_verify($pw_lama, $admin['password'])) {
        $error_msg = "Password lama tidak sesuai!";
    } elseif (empty($username)) {
        $error_msg = "Username tidak boleh kosong!";
    } else {
        // Cek duplikat username
        $cek = mysqli_query($conn, "SELECT id FROM admin WHERE username='$username' AND id != $admin_id");
        if (mysqli_num_rows($cek) > 0) {
            $error_msg = "Username <strong>$username</strong> sudah digunakan!";
        } else {
            // Update username & nama
            $q = "UPDATE admin SET nama='$nama', username='$username' WHERE id=$admin_id";

            // Update password jika diisi
            if (!empty($pw_baru)) {
                if ($pw_baru !== $pw_konfirm) {
                    $error_msg = "Konfirmasi password baru tidak cocok!";
                    goto skip_update;
                }
                if (strlen($pw_baru) < 6) {
                    $error_msg = "Password baru minimal 6 karakter!";
                    goto skip_update;
                }
                $hash = password_hash($pw_baru, PASSWORD_DEFAULT);
                $q    = "UPDATE admin SET nama='$nama', username='$username', password='$hash' WHERE id=$admin_id";
            }

            if (mysqli_query($conn, $q)) {
                $_SESSION['admin_username'] = $username;
                $_SESSION['admin_nama']     = $nama;
                $_SESSION['msg']            = "Akun berhasil diperbarui!";
                $_SESSION['msg_type']       = 'success';
                header("Location: setting.php");
                exit;
            } else {
                $error_msg = "Gagal memperbarui: " . mysqli_error($conn);
            }
        }
    }
    skip_update:
    // Refresh data admin
    $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE id=$admin_id"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Admin — SMK Bisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <div class="navbar-brand">Akun Admin</div>
    </div>
    <?php include 'sidebar.php'; ?>
    <section class="content">
        <div class="container-edit" style="max-width:620px;">
            <h3><i class="fas fa-user-shield"></i> Kelola Akun Admin</h3>
            <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger" style="margin:1rem 2rem 0;">
                <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
            </div>
            <?php endif; ?>
            <div class="form-edit">
                <div style="background:#f8f9fa;border-radius:8px;padding:1rem 1.2rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:12px;">
                    <div style="width:50px;height:50px;border-radius:50%;background:var(--primary-color);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-user" style="color:white;font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;color:var(--text-dark);"><?= htmlspecialchars($admin['nama']) ?></div>
                        <div style="color:#888;font-size:0.85rem;">@<?= htmlspecialchars($admin['username']) ?> · Administrator</div>
                    </div>
                </div>
                <form method="post">
                    <div class="form-section-title"><i class="fas fa-id-card"></i> Informasi Akun</div>
                    <div class="form-row">
                        <label>Nama Lengkap</label><span>:</span>
                        <input type="text" name="nama" required value="<?= htmlspecialchars($admin['nama']) ?>">
                    </div>
                    <div class="form-row">
                        <label>Username</label><span>:</span>
                        <input type="text" name="username" required value="<?= htmlspecialchars($admin['username']) ?>">
                    </div>
                    <div class="form-section-title" style="margin-top:1.5rem;"><i class="fas fa-key"></i> Ubah Password</div>
                    <p style="font-size:0.85rem;color:#888;margin-bottom:1rem;">Kosongkan bagian password baru jika tidak ingin mengubah password.</p>
                    <div class="form-row">
                        <label>Password Lama</label><span>:</span>
                        <input type="password" name="password_lama" required placeholder="Masukkan password saat ini" autocomplete="current-password">
                    </div>
                    <div class="form-row">
                        <label>Password Baru</label><span>:</span>
                        <input type="password" name="password_baru" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                    </div>
                    <div class="form-row">
                        <label>Konfirmasi</label><span>:</span>
                        <input type="password" name="password_konfirm" placeholder="Ulangi password baru" autocomplete="new-password">
                    </div>
                    <div class="btn-edit-container">
                        <a href="setting.php" class="btn" style="background:#95a5a6;color:white;margin-right:10px;">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" name="btn-simpan">
                            <i class="fas fa-save"></i> Simpan Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}</script>
</body>
</html>