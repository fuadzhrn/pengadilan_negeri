<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

function hitungTotal($koneksi, $table) {
    $result = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM " . $table);
    if ($result) {
        return (int) mysqli_fetch_assoc($result)['total'];
    }
    return 0;
}

function hitungStatusPengajuan($koneksi, $status) {
    $stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM pengajuan_layanan WHERE status_pengajuan = ?");
    mysqli_stmt_bind_param($stmt, "s", $status);
    mysqli_stmt_execute($stmt);
    $total = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
    mysqli_stmt_close($stmt);
    return $total;
}

$total_layanan = hitungTotal($koneksi, 'layanan');
$total_pengajuan = hitungTotal($koneksi, 'pengajuan_layanan');
$total_menunggu = hitungStatusPengajuan($koneksi, 'Menunggu Verifikasi');
$total_diproses = hitungStatusPengajuan($koneksi, 'Diproses');
$total_selesai = hitungStatusPengajuan($koneksi, 'Selesai');
$total_pengaduan = hitungTotal($koneksi, 'pengaduan');
$total_jadwal = hitungTotal($koneksi, 'jadwal_sidang');
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"))['total'];

$pengajuan_terbaru = [];
$result = mysqli_query($koneksi, "SELECT pl.id_pengajuan, pl.kode_pengajuan, pl.nama_pemohon, pl.tanggal_pengajuan, pl.status_pengajuan, l.nama_layanan
    FROM pengajuan_layanan pl
    JOIN layanan l ON pl.id_layanan = l.id_layanan
    ORDER BY pl.tanggal_pengajuan DESC
    LIMIT 5");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pengajuan_terbaru[] = $row;
    }
}

$page_title = "Dashboard Admin";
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

        <h2 class="page-title">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></h2>
        <p class="text-muted mb-4">
            Dashboard ini digunakan untuk mengelola layanan, pengajuan masyarakat, jadwal sidang, pengumuman, dan data user.
        </p>

        <div class="row g-3 mb-4">
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-clipboard-check stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_layanan; ?></p>
                    <p class="stat-label">Total Layanan</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-folder2-open stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_pengajuan; ?></p>
                    <p class="stat-label">Total Pengajuan</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-hourglass-split stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_menunggu; ?></p>
                    <p class="stat-label">Pengajuan Menunggu Verifikasi</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-arrow-repeat stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_diproses; ?></p>
                    <p class="stat-label">Pengajuan Diproses</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-check2-circle stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_selesai; ?></p>
                    <p class="stat-label">Pengajuan Selesai</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="<?= BASE_URL ?>/admin/pengaduan.php?status=Semua" class="stat-card d-block text-decoration-none">
                    <i class="bi bi-megaphone stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_pengaduan; ?></p>
                    <p class="stat-label">Total Pengaduan</p>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-calendar-event stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_jadwal; ?></p>
                    <p class="stat-label">Total Jadwal Sidang</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="stat-card">
                    <i class="bi bi-people stat-icon"></i>
                    <p class="stat-value mt-2"><?php echo $total_user; ?></p>
                    <p class="stat-label">Total User</p>
                </div>
            </div>
        </div>

        <div class="card card-pn shadow-sm">
            <div class="card-header">Pengajuan Terbaru</div>
            <div class="card-body">
                <?php if (empty($pengajuan_terbaru)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada pengajuan layanan.</div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-pn table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Pengajuan</th>
                                    <th>Nama Pemohon</th>
                                    <th>Nama Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pengajuan_terbaru as $p) : ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($p['kode_pengajuan']); ?></td>
                                        <td><?php echo htmlspecialchars($p['nama_pemohon']); ?></td>
                                        <td><?php echo htmlspecialchars($p['nama_layanan']); ?></td>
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
