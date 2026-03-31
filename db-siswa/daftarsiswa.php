<?php
require_once 'auth_check.php';
include 'koneksi.php';

$limit  = 10;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Search & filter
$search  = trim($_GET['search'] ?? '');
$filter_jurusan = trim($_GET['jurusan'] ?? '');
$filter_jk      = trim($_GET['jk'] ?? '');

$conditions = [];
if ($search !== '')         $conditions[] = "(nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%' OR nis LIKE '%" . mysqli_real_escape_string($conn, $search) . "%')";
if ($filter_jurusan !== '') $conditions[] = "jurusan = '" . mysqli_real_escape_string($conn, $filter_jurusan) . "'";
if ($filter_jk !== '')      $conditions[] = "jenis_kelamin = '" . mysqli_real_escape_string($conn, $filter_jk) . "'";

$where = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

$result      = mysqli_query($conn, "SELECT * FROM daftar_siswa $where ORDER BY nama ASC LIMIT $limit OFFSET $offset");
$total_row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_siswa $where"));
$total_pages = $total_row['total'] > 0 ? (int)ceil($total_row['total'] / $limit) : 1;

// Daftar jurusan untuk filter dropdown
$jurusan_opts = mysqli_query($conn, "SELECT DISTINCT jurusan FROM daftar_siswa ORDER BY jurusan ASC");

// Build query string untuk pagination (tanpa 'page')
$qs_parts = [];
if ($search !== '')         $qs_parts[] = 'search=' . urlencode($search);
if ($filter_jurusan !== '') $qs_parts[] = 'jurusan=' . urlencode($filter_jurusan);
if ($filter_jk !== '')      $qs_parts[] = 'jk=' . urlencode($filter_jk);
$qs_base = count($qs_parts) > 0 ? implode('&', $qs_parts) . '&' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa — SKADA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            padding: 1.4rem 1.6rem;
            border-bottom: 1px solid #f0f0f0;
        }
        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 200px;
            max-width: 380px;
        }
        .search-wrap i {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #bbb; font-size: 0.9rem;
            pointer-events: none;
        }
        .search-wrap input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fafbfc;
        }
        .search-wrap input:focus {
            border-color: var(--accent-color);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(112,119,161,0.1);
        }
        .filter-select {
            padding: 10px 14px;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-size: 0.88rem;
            outline: none;
            background: #fafbfc;
            cursor: pointer;
            transition: border-color 0.2s;
            color: #555;
        }
        .filter-select:focus { border-color: var(--accent-color); }

        .btn-search {
            padding: 10px 20px;
            background: var(--primary-color); color: #fff;
            border: none; border-radius: 8px;
            font-size: 0.9rem; font-weight: 600;
            cursor: pointer; transition: background 0.2s, transform 0.2s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-search:hover { background: var(--accent-color); transform: translateY(-1px); }

        .btn-reset {
            padding: 10px 14px;
            background: #f0f0f0; color: #777;
            border: none; border-radius: 8px;
            font-size: 0.9rem; cursor: pointer;
            transition: background 0.2s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-reset:hover { background: #e0e0e0; color: #444; }

        .btn-tambah-top {
            margin-left: auto;
            padding: 10px 20px;
            background: var(--success-color); color: #fff;
            border-radius: 8px; text-decoration: none;
            font-size: 0.9rem; font-weight: 600;
            display: flex; align-items: center; gap: 6px;
            transition: background 0.2s, transform 0.2s;
            white-space: nowrap;
        }
        .btn-tambah-top:hover { background: #057a4a; transform: translateY(-1px); }

        /* ── Info bar ── */
        .info-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem 1.6rem;
            background: #f8f9fc;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.82rem;
            color: #888;
            flex-wrap: wrap;
            gap: 8px;
        }
        .filter-tags { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-tag {
            background: var(--primary-color); color: #fff;
            padding: 3px 10px; border-radius: 20px;
            font-size: 0.75rem; font-weight: 600;
            display: flex; align-items: center; gap: 5px;
        }
        .filter-tag a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 0.85em; }
        .filter-tag a:hover { color: #fff; }

        /* ── Tabel ── */
        .tbl-wrap { overflow-x: auto; padding: 0; }
        .siswa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }
        .siswa-table thead tr {
            background: #f4f6fb;
            border-bottom: 2px solid #e8ecf5;
        }
        .siswa-table thead th {
            padding: 12px 14px;
            text-align: left;
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            white-space: nowrap;
        }
        .siswa-table tbody tr {
            border-bottom: 1px solid #f5f5f5;
            transition: background 0.15s;
        }
        .siswa-table tbody tr:hover { background: #f8f9ff; }
        .siswa-table tbody tr:last-child { border-bottom: none; }
        .siswa-table tbody td {
            padding: 12px 14px;
            color: #555;
            vertical-align: middle;
        }

        /* Kolom nama dengan avatar */
        .nama-cell { display: flex; align-items: center; gap: 10px; }
        .row-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.85rem; flex-shrink: 0;
        }
        .nama-main { font-weight: 600; color: var(--text-dark); }
        .nama-sub  { font-size: 0.77rem; color: #bbb; margin-top: 1px; }

        /* Badge NIS */
        .nis-badge {
            background: #f0f0f0; color: #666;
            padding: 3px 10px; border-radius: 6px;
            font-size: 0.8rem; font-family: monospace;
            white-space: nowrap;
        }

        /* Badge jurusan */
        .jur-badge {
            background: #eef2ff; color: var(--primary-color);
            padding: 3px 10px; border-radius: 6px;
            font-size: 0.78rem; font-weight: 600;
            white-space: nowrap;
        }

        /* Aksi */
        .aksi-cell { display: flex; gap: 6px; }
        .btn-aksi {
            padding: 6px 14px; border-radius: 6px;
            font-size: 0.8rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: 5px;
            text-decoration: none; transition: all 0.2s;
            border: none; cursor: pointer;
        }
        .btn-aksi.edit   { background: #e8f8f2; color: #06925e; }
        .btn-aksi.edit:hover { background: #06925e; color: #fff; }
        .btn-aksi.hapus  { background: #fef2f2; color: #e74141; }
        .btn-aksi.hapus:hover { background: #e74141; color: #fff; }

        /* Badge jenis kelamin */
        .badge-lk { background: #3498db; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
        .badge-pr { background: #e84393; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #bbb;
        }
        .empty-state i { font-size: 3.5rem; display: block; margin-bottom: 1rem; opacity: 0.3; }
        .empty-state p { font-size: 0.95rem; margin-bottom: 1.5rem; }

        /* ── Pagination ── */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4px;
            padding: 1.2rem;
            border-top: 1px solid #f0f0f0;
        }
        .pg-btn {
            min-width: 36px; height: 36px;
            border-radius: 8px; border: none;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.88rem; font-weight: 600;
            cursor: pointer; text-decoration: none;
            transition: all 0.2s;
        }
        .pg-btn.active  { background: var(--primary-color); color: #fff; }
        .pg-btn.normal  { background: #f4f4f4; color: #666; }
        .pg-btn.normal:hover { background: #e8e8e8; }
        .pg-btn.nav     { background: var(--primary-color); color: #fff; padding: 0 14px; }
        .pg-btn.nav:hover { background: var(--accent-color); }
        .pg-btn.nav.disabled { background: #e8e8e8; color: #bbb; cursor: not-allowed; pointer-events: none; }
        .pg-dots { color: #bbb; padding: 0 4px; }

        @media (max-width: 768px) {
            .toolbar { gap: 8px; }
            .search-wrap { max-width: 100%; }
            .btn-tambah-top { margin-left: 0; width: 100%; justify-content: center; }
            .siswa-table thead { display: none; }
            .siswa-table tbody tr { display: block; border: 1px solid #e8e8e8; border-radius: 10px; margin-bottom: 10px; }
            .siswa-table tbody td { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; border-bottom: 1px solid #f5f5f5; }
            .siswa-table tbody td::before { content: attr(data-label); font-weight: 700; color: var(--text-dark); font-size: 0.8rem; }
            .siswa-table tbody td:last-child { border-bottom: none; }
            .nama-cell { flex-direction: row; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <div class="navbar-brand">Daftar Siswa</div>
</div>

<?php include 'sidebar.php'; ?>

<section class="content">

    <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?>" style="margin-bottom:1.2rem;">
        <i class="fas fa-<?= $_SESSION['msg_type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= htmlspecialchars($_SESSION['msg']) ?>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
    <?php endif; ?>

    <div style="background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,0.07);overflow:hidden;">

        <!-- Judul -->
        <div style="background:var(--primary-color);padding:1.1rem 1.6rem;border-bottom:3px solid #ff4757;display:flex;align-items:center;justify-content:space-between;">
            <h3 style="color:#fff;font-size:1.05rem;font-weight:600;margin:0;">
                <i class="fas fa-users" style="margin-right:8px;"></i>Daftar Siswa
            </h3>
            <span style="background:rgba(255,255,255,0.15);color:#fff;padding:3px 14px;border-radius:20px;font-size:0.82rem;font-weight:600;">
                <?= $total_row['total'] ?> siswa
            </span>
        </div>

        <!-- Toolbar pencarian & filter -->
        <form method="GET" id="filter-form">
            <div class="toolbar">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search"
                           value="<?= htmlspecialchars($search) ?>"
                           placeholder="Cari nama atau NIS...">
                </div>

                <select name="jurusan" class="filter-select" onchange="document.getElementById('filter-form').submit()">
                    <option value="">Semua Jurusan</option>
                    <?php
                    mysqli_data_seek($jurusan_opts, 0);
                    while ($jo = mysqli_fetch_assoc($jurusan_opts)):
                    ?>
                    <option value="<?= htmlspecialchars($jo['jurusan']) ?>"
                            <?= $filter_jurusan === $jo['jurusan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($jo['jurusan']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>

                <select name="jk" class="filter-select" onchange="document.getElementById('filter-form').submit()">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki"  <?= $filter_jk === 'Laki-laki'  ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan"   <?= $filter_jk === 'Perempuan'  ? 'selected' : '' ?>>Perempuan</option>
                </select>

                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Cari
                </button>

                <?php if ($search !== '' || $filter_jurusan !== '' || $filter_jk !== ''): ?>
                <a href="daftarsiswa.php" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
                <?php endif; ?>

                <a href="tambah.php" class="btn-tambah-top">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </a>
            </div>
        </form>

        <!-- Info bar -->
        <div class="info-bar">
            <div>
                Menampilkan
                <strong><?= mysqli_num_rows($result) ?></strong>
                dari <strong><?= $total_row['total'] ?></strong> siswa
                <?php if ($page > 1): ?>· Halaman <?= $page ?> / <?= $total_pages ?><?php endif; ?>
            </div>
            <div class="filter-tags">
                <?php if ($search !== ''): ?>
                <span class="filter-tag">
                    <i class="fas fa-search" style="font-size:0.7em;"></i> "<?= htmlspecialchars($search) ?>"
                    <a href="?<?= http_build_query(array_filter(['jurusan'=>$filter_jurusan,'jk'=>$filter_jk])) ?>">×</a>
                </span>
                <?php endif; ?>
                <?php if ($filter_jurusan !== ''): ?>
                <span class="filter-tag">
                    <i class="fas fa-layer-group" style="font-size:0.7em;"></i> <?= htmlspecialchars($filter_jurusan) ?>
                    <a href="?<?= http_build_query(array_filter(['search'=>$search,'jk'=>$filter_jk])) ?>">×</a>
                </span>
                <?php endif; ?>
                <?php if ($filter_jk !== ''): ?>
                <span class="filter-tag">
                    <i class="fas fa-<?= $filter_jk === 'Laki-laki' ? 'mars' : 'venus' ?>" style="font-size:0.7em;"></i> <?= htmlspecialchars($filter_jk) ?>
                    <a href="?<?= http_build_query(array_filter(['search'=>$search,'jurusan'=>$filter_jurusan])) ?>">×</a>
                </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel -->
        <div class="tbl-wrap">
            <table class="siswa-table">
                <thead>
                    <tr>
                        <th style="width:44px;">No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat / Tanggal Lahir</th>
                        <th>Orang Tua</th>
                        <th style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) > 0):
                    $no = $offset + 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        $inisial = mb_strtoupper(mb_substr($row['nama'], 0, 1));
                        $warna   = $row['jenis_kelamin'] === 'Laki-laki' ? '#3498db' : '#e84393';
                        $tgl_lahir = $row['tanggal_lahir'] ? date('d M Y', strtotime($row['tanggal_lahir'])) : '-';
                ?>
                <tr>
                    <td data-label="No" style="font-size:0.82rem;color:#bbb;font-weight:600;text-align:center;">
                        <?= $no ?>
                    </td>
                    <td data-label="Nama">
                        <div class="nama-cell">
                            <div class="row-avatar" style="background:<?= $warna ?>;"><?= $inisial ?></div>
                            <div>
                                <div class="nama-main"><?= htmlspecialchars($row['nama']) ?></div>
                                <div class="nama-sub"><?= htmlspecialchars($row['alamat'] ?? '-') ?></div>
                            </div>
                        </div>
                    </td>
                    <td data-label="NIS">
                        <span class="nis-badge"><?= htmlspecialchars($row['nis']) ?></span>
                    </td>
                    <td data-label="Jurusan">
                        <span class="jur-badge"><?= htmlspecialchars($row['jurusan']) ?></span>
                    </td>
                    <td data-label="Jenis Kelamin">
                        <?php if ($row['jenis_kelamin'] === 'Laki-laki'): ?>
                            <span class="badge-lk"><i class="fas fa-mars"></i> L</span>
                        <?php else: ?>
                            <span class="badge-pr"><i class="fas fa-venus"></i> P</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="TTL" style="font-size:0.83rem;color:#666;">
                        <?= htmlspecialchars($row['tempat_lahir'] ?: '-') ?><br>
                        <span style="color:#bbb;"><?= $tgl_lahir ?></span>
                    </td>
                    <td data-label="Orang Tua" style="font-size:0.83rem;color:#666;">
                        <div><i class="fas fa-male" style="color:#3498db;width:14px;"></i> <?= htmlspecialchars($row['nama_ayah'] ?: '-') ?></div>
                        <div><i class="fas fa-female" style="color:#e84393;width:14px;"></i> <?= htmlspecialchars($row['nama_ibu'] ?: '-') ?></div>
                    </td>
                    <td data-label="Aksi">
                        <div class="aksi-cell">
                            <a href="editsiswa.php?id=<?= $row['id'] ?>" class="btn-aksi edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapussiswa.php?id=<?= $row['id'] ?>" class="btn-aksi hapus"
                               onclick="return confirm('Hapus data <?= htmlspecialchars(addslashes($row['nama'])) ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php
                        $no++;
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-<?= ($search || $filter_jurusan || $filter_jk) ? 'search' : 'inbox' ?>"></i>
                            <p>
                                <?php if ($search || $filter_jurusan || $filter_jk): ?>
                                    Tidak ada siswa yang cocok dengan filter yang dipilih.
                                <?php else: ?>
                                    Belum ada data siswa terdaftar.
                                <?php endif; ?>
                            </p>
                            <?php if ($search || $filter_jurusan || $filter_jk): ?>
                            <a href="daftarsiswa.php" class="btn-search" style="display:inline-flex;text-decoration:none;">
                                <i class="fas fa-times"></i> Hapus Filter
                            </a>
                            <?php else: ?>
                            <a href="tambah.php" class="btn-tambah-top" style="display:inline-flex;margin:0;">
                                <i class="fas fa-plus"></i> Tambah Siswa Pertama
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?<?= $qs_base ?>page=<?= $page - 1 ?>" class="pg-btn nav">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php else: ?>
            <span class="pg-btn nav disabled"><i class="fas fa-chevron-left"></i></span>
            <?php endif; ?>

            <?php
            $start = max(1, $page - 2);
            $end   = min($total_pages, $page + 2);
            if ($start > 1): ?><span class="pg-dots">…</span><?php endif;
            for ($p = $start; $p <= $end; $p++):
            ?>
            <?php if ($p === $page): ?>
            <span class="pg-btn active"><?= $p ?></span>
            <?php else: ?>
            <a href="?<?= $qs_base ?>page=<?= $p ?>" class="pg-btn normal"><?= $p ?></a>
            <?php endif; ?>
            <?php endfor;
            if ($end < $total_pages): ?><span class="pg-dots">…</span><?php endif; ?>

            <?php if ($page < $total_pages): ?>
            <a href="?<?= $qs_base ?>page=<?= $page + 1 ?>" class="pg-btn nav">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php else: ?>
            <span class="pg-btn nav disabled"><i class="fas fa-chevron-right"></i></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}
</script>

</body>
</html>