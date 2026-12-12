<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('user', '/auth/login-user.php');
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$id_user = $_SESSION['id_user'];
$status_options = ['Menunggu Verifikasi', 'Diproses', 'Perlu Perbaikan', 'Selesai', 'Ditolak'];
$status_filter = $_GET['status'] ?? '';
if (!in_array($status_filter, $status_options, true)) {
    $status_filter = '';
}

if ($status_filter !== '') {
    $stmt = mysqli_prepare($koneksi, "SELECT pl.*, l.nama_layanan
        FROM pengajuan_layanan pl
        JOIN layanan l ON pl.id_layanan = l.id_layanan
        WHERE pl.id_user = ? AND pl.status_pengajuan = ?
        ORDER BY pl.tanggal_pengajuan DESC");
    mysqli_stmt_bind_param($stmt, "is", $id_user, $status_filter);
} else {
    $stmt = mysqli_prepare($koneksi, "SELECT pl.*, l.nama_layanan
        FROM pengajuan_layanan pl
        JOIN layanan l ON pl.id_layanan = l.id_layanan
        WHERE pl.id_user = ?
        ORDER BY pl.tanggal_pengajuan DESC");
    mysqli_stmt_bind_param($stmt, "i", $id_user);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data_pengajuan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_pengajuan[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = "Status Pengajuan";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-user.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="alert alert-success alert-auto-hide"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Status Pengajuan</h2>
        <p class="text-muted mb-4">Daftar pengajuan layanan yang telah Anda kirimkan.</p>

        <div class="form-card mb-4">
            <form action="" method="get" class="row g-2 align-items-end">
                <div class="col-md-4">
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
                                    <th>Layanan</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                    <th>Catatan Admin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_pengajuan as $p) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($p['kode_pengajuan']); ?></td>
                                        <td><?php echo htmlspecialchars($p['nama_layanan']); ?></td>
                                        <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($p['tanggal_pengajuan']))); ?></td>
                                        <td><span class="badge status-badge <?php echo badgeStatusProses($p['status_pengajuan']); ?>"><?php echo htmlspecialchars($p['status_pengajuan']); ?></span></td>
                                        <td><?php echo htmlspecialchars($p['catatan_admin'] ?: '-'); ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-gold" href="detail-pengajuan.php?id=<?= (int) $p['id_pengajuan'] ?>">Detail</a>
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
