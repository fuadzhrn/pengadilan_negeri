<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM layanan WHERE nama_layanan LIKE ? ORDER BY nama_layanan ASC");
    mysqli_stmt_bind_param($stmt, "s", $like);
} else {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM layanan ORDER BY nama_layanan ASC");
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data_layanan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_layanan[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = "Kelola Layanan";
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

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="page-title mb-0">Kelola Layanan</h2>
            <a href="<?php echo BASE_URL; ?>/admin/tambah-layanan.php" class="btn btn-gold">
                <i class="bi bi-plus-circle me-2"></i>Tambah Layanan
            </a>
        </div>

        <div class="form-card mb-4">
            <form action="" method="get" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="q" class="form-label">Cari Nama Layanan</label>
                    <input type="text" class="form-control" id="q" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Ketik nama layanan...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-gold w-100">Cari</button>
                </div>
                <?php if ($keyword !== '') : ?>
                <div class="col-md-2">
                    <a href="<?php echo BASE_URL; ?>/admin/layanan.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="card card-pn shadow-sm">
            <div class="card-body">
                <?php if (empty($data_layanan)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada data layanan.</div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-pn table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th>Biaya</th>
                                    <th>Estimasi Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_layanan as $layanan) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($layanan['nama_layanan']); ?></td>
                                        <td><?php echo htmlspecialchars(mb_strimwidth($layanan['deskripsi'] ?? '', 0, 80, '...')); ?></td>
                                        <td><?php echo htmlspecialchars($layanan['biaya'] ?: 'Gratis'); ?></td>
                                        <td><?php echo htmlspecialchars($layanan['estimasi_waktu'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge status-badge <?php echo $layanan['status'] === 'aktif' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo htmlspecialchars($layanan['status']); ?>
                                            </span>
                                        </td>
                                        <td class="table-action">
                                            <a href="<?php echo BASE_URL; ?>/admin/edit-layanan.php?id=<?php echo (int) $layanan['id_layanan']; ?>" class="btn btn-sm btn-gold">Edit</a>
                                            <a href="<?php echo BASE_URL; ?>/proses/proses-layanan.php?aksi=hapus&id=<?php echo (int) $layanan['id_layanan']; ?>"
                                               class="btn btn-sm btn-danger btn-delete-confirm"
                                               data-confirm-message="Yakin ingin menghapus layanan &quot;<?php echo htmlspecialchars($layanan['nama_layanan']); ?>&quot;?">Hapus</a>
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
