<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pengumuman WHERE judul LIKE ? ORDER BY tanggal_publish DESC");
    mysqli_stmt_bind_param($stmt, "s", $like);
} else {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pengumuman ORDER BY tanggal_publish DESC");
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data_pengumuman = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_pengumuman[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = "Kelola Pengumuman";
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
            <h2 class="page-title mb-0">Kelola Pengumuman</h2>
            <a href="<?php echo BASE_URL; ?>/admin/tambah-pengumuman.php" class="btn btn-gold">
                <i class="bi bi-plus-circle me-2"></i>Tambah Pengumuman
            </a>
        </div>

        <div class="form-card mb-4">
            <form action="" method="get" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="q" class="form-label">Cari Judul Pengumuman</label>
                    <input type="text" class="form-control" id="q" name="q" value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-gold w-100">Cari</button>
                </div>
                <?php if ($keyword !== '') : ?>
                <div class="col-md-2">
                    <a href="<?php echo BASE_URL; ?>/admin/pengumuman.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="card card-pn shadow-sm">
            <div class="card-body">
                <?php if (empty($data_pengumuman)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada data pengumuman.</div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-pn table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Tanggal Publish</th>
                                    <th>Status</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_pengumuman as $p) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($p['judul']); ?></td>
                                        <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($p['tanggal_publish']))); ?></td>
                                        <td>
                                            <span class="badge status-badge <?php echo $p['status'] === 'publish' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo htmlspecialchars($p['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($p['gambar'])) : ?>
                                                <img src="<?php echo BASE_URL; ?>/assets/img/pengumuman/<?php echo htmlspecialchars($p['gambar']); ?>" alt="" style="height:40px;border-radius:4px;">
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="table-action">
                                            <a href="<?php echo BASE_URL; ?>/admin/edit-pengumuman.php?id=<?php echo (int) $p['id_pengumuman']; ?>" class="btn btn-sm btn-gold">Edit</a>
                                            <a href="<?php echo BASE_URL; ?>/proses/proses-pengumuman.php?aksi=hapus&id=<?php echo (int) $p['id_pengumuman']; ?>"
                                               class="btn btn-sm btn-danger btn-delete-confirm"
                                               data-confirm-message="Yakin ingin menghapus pengumuman &quot;<?php echo htmlspecialchars($p['judul']); ?>&quot;?">Hapus</a>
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
