<?php
require_once 'auth_check.php';
include 'koneksi.php';

// ── Auto-buat baris profil jika belum ada ───────────────────
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1"));
if (!$profil) {
    mysqli_query($conn, "INSERT INTO profil_sekolah (nama_sekolah, akreditasi) VALUES ('SKADA', 'B')");
    $profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1"));
}

// ── Proses simpan ───────────────────────────────────────────
if (isset($_POST['btn-simpan'])) {
    $fields = [
        'nama_sekolah','npsn','alamat','kota','provinsi',
        'telepon','email','website','kepala_sekolah','nip_kepsek','visi','misi'
    ];
    $data = [];
    foreach ($fields as $f) {
        $data[$f] = mysqli_real_escape_string($conn, trim($_POST[$f] ?? ''));
    }
    $akreditasi = mysqli_real_escape_string($conn, $_POST['akreditasi'] ?? 'B');

    // Handle upload logo
    $logo_filename = $profil['logo'] ?? '';
    if (!empty($_FILES['logo']['name'])) {
        $ext_ok = ['jpg','jpeg','png','gif','svg','webp'];
        $ext    = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $ext_ok)) {
            if ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
                $error_msg = "Ukuran file logo maksimal 2MB.";
            } else {
                if (!is_dir('uploads')) mkdir('uploads', 0777, true);
                $logo_filename = 'logo_' . time() . '.' . $ext;
                if (!move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/' . $logo_filename)) {
                    $error_msg = "Gagal mengupload logo. Pastikan folder uploads/ bisa ditulis.";
                    $logo_filename = $profil['logo'] ?? '';
                }
            }
        } else {
            $error_msg = "Format logo tidak valid. Gunakan JPG, PNG, GIF, SVG, atau WEBP.";
        }
    }

    if (!isset($error_msg)) {
        $id = (int)$profil['id'];
        $q  = "UPDATE profil_sekolah SET
                    nama_sekolah    = '{$data['nama_sekolah']}',
                    npsn            = '{$data['npsn']}',
                    alamat          = '{$data['alamat']}',
                    kota            = '{$data['kota']}',
                    provinsi        = '{$data['provinsi']}',
                    telepon         = '{$data['telepon']}',
                    email           = '{$data['email']}',
                    website         = '{$data['website']}',
                    kepala_sekolah  = '{$data['kepala_sekolah']}',
                    nip_kepsek      = '{$data['nip_kepsek']}',
                    logo            = '$logo_filename',
                    akreditasi      = '$akreditasi',
                    visi            = '{$data['visi']}',
                    misi            = '{$data['misi']}'
               WHERE id = $id";

        if (mysqli_query($conn, $q)) {
            $_SESSION['msg']      = "Profil sekolah berhasil disimpan!";
            $_SESSION['msg_type'] = 'success';
            header("Location: setting.php");
            exit;
        } else {
            $error_msg = "Gagal menyimpan: " . mysqli_error($conn);
        }
    }

    // Refresh profil setelah gagal simpan agar form tetap terisi
    $profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1"));
}

// Helper: tampilkan nilai field dengan fallback ke ''
function val($profil, $key) {
    return htmlspecialchars($profil[$key] ?? '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah — SKADA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profil-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        /* ── Kartu kiri: logo & info singkat ── */
        .profil-sidebar-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 14px rgba(0,0,0,0.07);
            overflow: hidden;
            position: sticky;
            top: 90px;
        }
        .profil-sidebar-top {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            padding: 2rem 1.5rem;
            text-align: center;
        }
        .logo-preview-wrap {
            width: 90px; height: 90px;
            border-radius: 16px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            overflow: hidden;
            border: 3px solid rgba(255,255,255,0.3);
        }
        .logo-preview-wrap img {
            width: 100%; height: 100%; object-fit: contain;
        }
        .logo-preview-wrap i { font-size: 2.5rem; color: rgba(255,255,255,0.7); }
        .profil-sidebar-top h3 { color: #fff; font-size: 1rem; margin: 0 0 4px; }
        .profil-sidebar-top p  { color: rgba(255,255,255,0.65); font-size: 0.82rem; margin: 0; }
        .profil-sidebar-body { padding: 1.2rem 1.4rem; }
        .sdb-item {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 8px 0; border-bottom: 1px solid #f5f5f5;
            font-size: 0.83rem;
        }
        .sdb-item:last-child { border-bottom: none; }
        .sdb-item i { color: var(--accent-color); width: 14px; margin-top: 2px; flex-shrink: 0; }
        .sdb-item span { color: #666; line-height: 1.4; }

        /* ── Form kanan ── */
        .form-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 14px rgba(0,0,0,0.07);
            overflow: hidden;
        }
        .form-card-head {
            background: var(--primary-color);
            padding: 1.1rem 1.6rem;
            border-bottom: 3px solid #ff4757;
        }
        .form-card-head h3 { color: #fff; font-size: 1.05rem; font-weight: 600; margin: 0; }
        .form-card-body { padding: 1.8rem 2rem; }

        /* Tab navigasi section */
        .form-tabs {
            display: flex; gap: 6px;
            margin-bottom: 1.8rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 0;
        }
        .form-tab {
            padding: 8px 18px;
            border-radius: 8px 8px 0 0;
            font-size: 0.85rem; font-weight: 600;
            cursor: pointer; border: none;
            background: transparent; color: #aaa;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }
        .form-tab.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }
        .form-tab:hover:not(.active) { color: var(--accent-color); }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        /* Form row khusus halaman ini (override global) */
        .pf-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            align-items: start;
            gap: 12px;
            margin-bottom: 1.1rem;
        }
        .pf-row label {
            font-weight: 600; font-size: 0.875rem;
            color: #555; padding-top: 13px;
        }
        .pf-row input,
        .pf-row select,
        .pf-row textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fafbfc;
            outline: none;
        }
        .pf-row input:focus,
        .pf-row select:focus,
        .pf-row textarea:focus {
            border-color: var(--accent-color);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(112,119,161,0.12);
        }
        .pf-row textarea { resize: vertical; min-height: 80px; }

        /* Logo upload area */
        .logo-upload-area {
            border: 2px dashed #d5d5d5;
            border-radius: 10px;
            padding: 1.2rem;
            text-align: center;
            transition: border-color 0.2s, background 0.2s;
            cursor: pointer;
            position: relative;
        }
        .logo-upload-area:hover { border-color: var(--accent-color); background: #f8f9ff; }
        .logo-upload-area input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
            width: 100%; height: 100%;
        }
        .logo-upload-area i { font-size: 1.8rem; color: #ccc; display: block; margin-bottom: 6px; }
        .logo-upload-area p { font-size: 0.82rem; color: #aaa; margin: 0; }

        .btn-save {
            display: flex; align-items: center; gap: 8px;
            background: var(--primary-color); color: #fff;
            padding: 12px 32px; border: none; border-radius: 10px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .btn-save:hover {
            background: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(45,50,80,0.25);
        }
        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            background: #f0f0f0; color: #666;
            padding: 12px 24px; border-radius: 10px;
            text-decoration: none; font-size: 0.95rem; font-weight: 600;
            transition: background 0.2s;
        }
        .btn-cancel:hover { background: #e0e0e0; color: #444; }

        .badge-akr {
            display: inline-block;
            padding: 3px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 700;
            background: #2D3250; color: #fff;
            margin-top: 6px;
        }

        @media (max-width: 900px) {
            .profil-layout { grid-template-columns: 1fr; }
            .profil-sidebar-card { position: static; }
        }
        @media (max-width: 600px) {
            .pf-row { grid-template-columns: 1fr; }
            .pf-row label { padding-top: 0; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <div class="navbar-brand">Profil Sekolah</div>
</div>
<?php include 'sidebar.php'; ?>

<section class="content">

    <?php if (isset($error_msg)): ?>
    <div class="alert alert-danger" style="margin-bottom:1.2rem;">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="profil-layout">

        <!-- ── Kartu kiri: preview profil ── -->
        <div class="profil-sidebar-card">
            <div class="profil-sidebar-top">
                <div class="logo-preview-wrap" id="logo-preview-box">
                    <?php if (!empty($profil['logo']) && file_exists('uploads/' . $profil['logo'])): ?>
                        <img src="uploads/<?= val($profil,'logo') ?>" alt="Logo" id="logo-img">
                    <?php else: ?>
                        <i class="fas fa-school" id="logo-placeholder"></i>
                    <?php endif; ?>
                </div>
                <h3><?= val($profil, 'nama_sekolah') ?: 'Nama Sekolah' ?></h3>
                <p>NPSN: <?= val($profil, 'npsn') ?: '-' ?></p>
                <span class="badge-akr">Akreditasi <?= val($profil, 'akreditasi') ?: 'B' ?></span>
            </div>
            <div class="profil-sidebar-body">
                <div class="sdb-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= (val($profil,'alamat') ?: '-') . (val($profil,'kota') ? ', ' . val($profil,'kota') : '') ?></span>
                </div>
                <div class="sdb-item">
                    <i class="fas fa-phone"></i>
                    <span><?= val($profil,'telepon') ?: '-' ?></span>
                </div>
                <div class="sdb-item">
                    <i class="fas fa-envelope"></i>
                    <span><?= val($profil,'email') ?: '-' ?></span>
                </div>
                <div class="sdb-item">
                    <i class="fas fa-globe"></i>
                    <span><?= val($profil,'website') ?: '-' ?></span>
                </div>
                <div class="sdb-item">
                    <i class="fas fa-user-tie"></i>
                    <span><?= val($profil,'kepala_sekolah') ?: '-' ?></span>
                </div>
            </div>
        </div>

        <!-- ── Form kanan ── -->
        <div class="form-card">
            <div class="form-card-head">
                <h3><i class="fas fa-school" style="margin-right:8px;"></i>Edit Profil Sekolah</h3>
            </div>
            <div class="form-card-body">

                <!-- Tab navigasi -->
                <div class="form-tabs">
                    <button class="form-tab active" onclick="switchTab(this,'tab-identitas')">
                        <i class="fas fa-id-card"></i> Identitas
                    </button>
                    <button class="form-tab" onclick="switchTab(this,'tab-kontak')">
                        <i class="fas fa-phone"></i> Kontak
                    </button>
                    <button class="form-tab" onclick="switchTab(this,'tab-kepsek')">
                        <i class="fas fa-user-tie"></i> Kepala Sekolah
                    </button>
                    <button class="form-tab" onclick="switchTab(this,'tab-visi')">
                        <i class="fas fa-star"></i> Visi & Misi
                    </button>
                </div>

                <form method="post" enctype="multipart/form-data" id="form-profil">

                    <!-- ── Tab 1: Identitas ── -->
                    <div class="tab-pane active" id="tab-identitas">
                        <div class="pf-row">
                            <label>Nama Sekolah <span style="color:#e74141;">*</span></label>
                            <input type="text" name="nama_sekolah" required
                                   value="<?= val($profil,'nama_sekolah') ?>"
                                   placeholder="Nama lengkap sekolah">
                        </div>
                        <div class="pf-row">
                            <label>NPSN</label>
                            <input type="text" name="npsn"
                                   value="<?= val($profil,'npsn') ?>"
                                   placeholder="Nomor Pokok Sekolah Nasional">
                        </div>
                        <div class="pf-row">
                            <label>Akreditasi</label>
                            <select name="akreditasi">
                                <?php foreach (['A','B','C','Belum Terakreditasi'] as $ak): ?>
                                <option value="<?= $ak ?>" <?= ($profil['akreditasi'] ?? 'B') == $ak ? 'selected' : '' ?>>
                                    <?= $ak ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="pf-row">
                            <label>Logo Sekolah</label>
                            <div>
                                <?php if (!empty($profil['logo'])): ?>
                                <div style="margin-bottom:10px;display:flex;align-items:center;gap:10px;">
                                    <img src="uploads/<?= val($profil,'logo') ?>"
                                         alt="Logo saat ini"
                                         style="height:52px;border-radius:8px;border:1px solid #eee;object-fit:contain;background:#f9f9f9;padding:4px;">
                                    <span style="font-size:0.8rem;color:#aaa;">Logo saat ini</span>
                                </div>
                                <?php endif; ?>
                                <div class="logo-upload-area" id="upload-area">
                                    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.gif,.svg,.webp"
                                           onchange="previewLogo(this)">
                                    <i class="fas fa-cloud-upload-alt" id="upload-icon"></i>
                                    <p id="upload-text">Klik atau drag file logo ke sini</p>
                                    <p style="font-size:0.75rem;color:#ccc;margin-top:4px;">JPG, PNG, SVG, WEBP — Maks 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Tab 2: Kontak & Alamat ── -->
                    <div class="tab-pane" id="tab-kontak">
                        <div class="pf-row">
                            <label>Alamat</label>
                            <textarea name="alamat" placeholder="Jalan, nomor, RT/RW..."><?= val($profil,'alamat') ?></textarea>
                        </div>
                        <div class="pf-row">
                            <label>Kota / Kabupaten</label>
                            <input type="text" name="kota" value="<?= val($profil,'kota') ?>" placeholder="Semarang">
                        </div>
                        <div class="pf-row">
                            <label>Provinsi</label>
                            <input type="text" name="provinsi" value="<?= val($profil,'provinsi') ?>" placeholder="Jawa Tengah">
                        </div>
                        <div class="pf-row">
                            <label>Telepon</label>
                            <input type="text" name="telepon" value="<?= val($profil,'telepon') ?>" placeholder="024-xxxxxxx">
                        </div>
                        <div class="pf-row">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= val($profil,'email') ?>" placeholder="sekolah@email.com">
                        </div>
                        <div class="pf-row">
                            <label>Website</label>
                            <input type="text" name="website" value="<?= val($profil,'website') ?>" placeholder="https://skada.sch.id">
                        </div>
                    </div>

                    <!-- ── Tab 3: Kepala Sekolah ── -->
                    <div class="tab-pane" id="tab-kepsek">
                        <div style="background:#f8f9fa;border-radius:10px;padding:1.2rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;">
                            <div style="width:54px;height:54px;border-radius:50%;background:var(--primary-color);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-user-tie" style="color:#fff;font-size:1.3rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:1rem;color:var(--text-dark);">
                                    <?= val($profil,'kepala_sekolah') ?: 'Belum diisi' ?>
                                </div>
                                <div style="font-size:0.82rem;color:#aaa;">
                                    NIP: <?= val($profil,'nip_kepsek') ?: '-' ?>
                                </div>
                            </div>
                        </div>
                        <div class="pf-row">
                            <label>Nama Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah"
                                   value="<?= val($profil,'kepala_sekolah') ?>"
                                   placeholder="Nama lengkap + gelar">
                        </div>
                        <div class="pf-row">
                            <label>NIP</label>
                            <input type="text" name="nip_kepsek"
                                   value="<?= val($profil,'nip_kepsek') ?>"
                                   placeholder="Nomor Induk Pegawai">
                        </div>
                    </div>

                    <!-- ── Tab 4: Visi & Misi ── -->
                    <div class="tab-pane" id="tab-visi">
                        <div class="pf-row">
                            <label>Visi</label>
                            <textarea name="visi" rows="4"
                                      placeholder="Visi sekolah..."><?= val($profil,'visi') ?></textarea>
                        </div>
                        <div class="pf-row">
                            <label>Misi</label>
                            <textarea name="misi" rows="6"
                                      placeholder="Misi sekolah (tiap poin bisa dipisah enter)..."><?= val($profil,'misi') ?></textarea>
                        </div>
                    </div>

                    <!-- ── Tombol aksi ── -->
                    <div style="display:flex;gap:12px;align-items:center;margin-top:2rem;padding-top:1.5rem;border-top:1px solid #eee;justify-content:flex-end;">
                        <a href="setting.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" name="btn-simpan" class="btn-save">
                            <i class="fas fa-save"></i> Simpan Profil
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</section>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}

// Tab switching
function switchTab(btn, tabId) {
    document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

// Preview logo sebelum upload
function previewLogo(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const area = document.getElementById('upload-area');
    document.getElementById('upload-icon').className = 'fas fa-check-circle';
    document.getElementById('upload-icon').style.color = '#06925e';
    document.getElementById('upload-text').textContent = file.name;

    // Update preview di sidebar kiri
    const reader = new FileReader();
    reader.onload = function (e) {
        const box = document.getElementById('logo-preview-box');
        box.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:contain;">';
    };
    reader.readAsDataURL(file);
}

// Jika ada error, buka tab yang bermasalah (identitas default)
<?php if (isset($error_msg)): ?>
switchTab(document.querySelector('.form-tab'), 'tab-identitas');
<?php endif; ?>
</script>

</body>
</html>