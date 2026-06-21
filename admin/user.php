<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM users WHERE role = 'user' ORDER BY nama ASC");
$data_user = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data_user[] = $row;
    }
}

$page_title = "Kelola User";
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

        <h2 class="page-title">Kelola User</h2>
        <p class="text-muted mb-4">Daftar akun masyarakat yang terdaftar pada sistem.</p>

        <div class="card card-pn shadow-sm">
            <div class="card-body">
                <?php if (empty($data_user)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada data user.</div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-pn table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Nomor HP</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_user as $u) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($u['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><?php echo htmlspecialchars($u['no_hp'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($u['alamat'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge status-badge <?php echo $u['status'] === 'aktif' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo htmlspecialchars($u['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($u['created_at']))); ?></td>
                                        <td class="table-action">
                                            <?php if ($u['status'] === 'aktif') : ?>
                                                <a href="<?php echo BASE_URL; ?>/proses/proses-user.php?id=<?php echo (int) $u['id_user']; ?>&status=nonaktif"
                                                   class="btn btn-sm btn-secondary btn-delete-confirm"
                                                   data-confirm-message="Nonaktifkan akun &quot;<?php echo htmlspecialchars($u['nama']); ?>&quot;?">Nonaktifkan</a>
                                            <?php else : ?>
                                                <a href="<?php echo BASE_URL; ?>/proses/proses-user.php?id=<?php echo (int) $u['id_user']; ?>&status=aktif"
                                                   class="btn btn-sm btn-gold btn-delete-confirm"
                                                   data-confirm-message="Aktifkan kembali akun &quot;<?php echo htmlspecialchars($u['nama']); ?>&quot;?">Aktifkan</a>
                                            <?php endif; ?>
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
