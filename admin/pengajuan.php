<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$status_options = ['Menunggu Verifikasi', 'Diproses', 'Perlu Perbaikan', 'Selesai', 'Ditolak'];
$status_filter = $_GET['status'] ?? '';
if (!in_array($status_filter, $status_options, true)) {
    $status_filter = '';
}
$keyword = trim($_GET['q'] ?? '');

$query = "SELECT pl.*, l.nama_layanan FROM pengajuan_layanan pl JOIN layanan l ON pl.id_layanan = l.id_layanan";
$conditions = [];
$types = '';
$params = [];

if ($status_filter !== '') {
    $conditions[] = 'pl.status_pengajuan = ?';
    $types .= 's';
    $params[] = $status_filter;
}
if ($keyword !== '') {
    $conditions[] = '(pl.kode_pengajuan LIKE ? OR pl.nama_pemohon LIKE ? OR l.nama_layanan LIKE ?)';
    $like = '%' . $keyword . '%';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if (!empty($conditions)) {
    $query .= ' WHERE ' . implode(' AND ', $conditions);
}
$query .= ' ORDER BY pl.tanggal_pengajuan DESC';

$stmt = mysqli_prepare($koneksi, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data_pengajuan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_pengajuan[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = "Kelola Pengajuan Layanan";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="alert alert-success alert-auto-hide"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Kelola Pengajuan Layanan</h2>
        <p class="text-muted mb-4">Daftar pengajuan layanan dari seluruh masyarakat.</p>

        <div class="form-card mb-4">
            <form action="" method="get" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="q" class="form-label">Cari (Kode / Nama Pemohon / Layanan)</label>
                    <input type="text" class="form-control" id="q" name="q" value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Filter Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua</option>
                        <?php foreach ($status_options as $opt) : ?>
                            <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $status_filter === $opt ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-gold w-100">Terapkan</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo BASE_URL; ?>/admin/pengajuan.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>

        <div class="card card-pn shadow-sm">
            <div class="card-body">
                <?php if (empty($data_pengajuan)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada pengajuan layanan.</div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-pn table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pengajuan</th>
                                    <th>Nama Pemohon</th>
                                    <th>Nama Layanan</th>
                                    <th>Nomor HP</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_pengajuan as $p) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($p['kode_pengajuan']); ?></td>
                                        <td><?php echo htmlspecialchars($p['nama_pemohon']); ?></td>
                                        <td><?php echo htmlspecialchars($p['nama_layanan']); ?></td>
                                        <td><?php echo htmlspecialchars($p['no_hp']); ?></td>
                                        <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($p['tanggal_pengajuan']))); ?></td>
                                        <td><span class="badge status-badge <?php echo badgeStatusProses($p['status_pengajuan']); ?>"><?php echo htmlspecialchars($p['status_pengajuan']); ?></span></td>
                                        <td class="table-action">
                                            <a href="<?php echo BASE_URL; ?>/admin/detail-pengajuan.php?id=<?php echo (int) $p['id_pengajuan']; ?>" class="btn btn-sm btn-gold">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
