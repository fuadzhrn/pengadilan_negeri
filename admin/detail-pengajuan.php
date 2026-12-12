<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

$id_pengajuan = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT pl.*, l.nama_layanan, l.deskripsi AS deskripsi_layanan
    FROM pengajuan_layanan pl
    JOIN layanan l ON pl.id_layanan = l.id_layanan
    WHERE pl.id_pengajuan = ?");
mysqli_stmt_bind_param($stmt, "i", $id_pengajuan);
mysqli_stmt_execute($stmt);
$pengajuan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if ($pengajuan && $koneksi->execute_query('SELECT 1 FROM proses_surat WHERE id_pengajuan=?', [$id_pengajuan])->num_rows) {
    require_once dirname(__DIR__) . '/includes/surat.php';
    $petugas = true;
    require dirname(__DIR__) . '/includes/detail-surat.php';
    exit;
}
$dokumen = null;
if ($pengajuan) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM dokumen_pengajuan WHERE id_pengajuan = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id_pengajuan);
    mysqli_stmt_execute($stmt);
    $dokumen = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$status_options = ['Menunggu Verifikasi', 'Diproses', 'Selesai', 'Ditolak'];

$page_title = "Detail Pengajuan";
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

        <h2 class="page-title">Detail Pengajuan</h2>

        <?php if (!$pengajuan) : ?>
            <div class="alert alert-danger">Data pengajuan tidak ditemukan.</div>
        <?php else : ?>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card card-pn shadow-sm">
                        <div class="card-header">Informasi Pengajuan</div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tr><th width="35%">Kode Pengajuan</th><td><?php echo htmlspecialchars($pengajuan['kode_pengajuan']); ?></td></tr>
                                <tr><th>Nama Pemohon</th><td><?php echo htmlspecialchars($pengajuan['nama_pemohon']); ?></td></tr>
                                <tr><th>Nomor Identitas</th><td><?php echo htmlspecialchars($pengajuan['no_identitas'] ?: '-'); ?></td></tr>
                                <tr><th>Nomor HP</th><td><?php echo htmlspecialchars($pengajuan['no_hp']); ?></td></tr>
                                <tr><th>Alamat</th><td><?php echo htmlspecialchars($pengajuan['alamat']); ?></td></tr>
                                <tr><th>Nama Layanan</th><td><?php echo htmlspecialchars($pengajuan['nama_layanan']); ?></td></tr>
                                <tr><th>Deskripsi Layanan</th><td><?php echo htmlspecialchars($pengajuan['deskripsi_layanan'] ?: '-'); ?></td></tr>
                                <tr><th>Keterangan Pemohon</th><td><?php echo nl2br(htmlspecialchars($pengajuan['keterangan'] ?: '-')); ?></td></tr>
                                <tr><th>Tanggal Pengajuan</th><td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($pengajuan['tanggal_pengajuan']))); ?></td></tr>
                                <tr><th>Status Pengajuan</th><td><span class="badge status-badge <?php echo badgeStatusProses($pengajuan['status_pengajuan']); ?>"><?php echo htmlspecialchars($pengajuan['status_pengajuan']); ?></span></td></tr>
                                <tr><th>Catatan Admin</th><td><?php echo nl2br(htmlspecialchars($pengajuan['catatan_admin'] ?: '-')); ?></td></tr>
                                <tr>
                                    <th>Dokumen Pendukung</th>
                                    <td>
                                        <?php if ($dokumen) : ?>
                                            <a href="<?php echo BASE_URL; ?>/proses/berkas-pengajuan.php?jenis=lama&amp;id=<?= (int) $dokumen['id_dokumen'] ?>" target="_blank">
                                                <i class="bi bi-file-earmark-arrow-down me-1"></i>Lihat Dokumen
                                            </a>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="form-card">
                        <h5 class="mb-3">Update Status Pengajuan</h5>
                        <form action="<?php echo BASE_URL; ?>/proses/proses-admin-pengajuan.php" method="post">
                            <input type="hidden" name="id_pengajuan" value="<?php echo (int) $pengajuan['id_pengajuan']; ?>">
                            <div class="mb-3">
                                <label for="status_pengajuan" class="form-label">Status Pengajuan</label>
                                <select class="form-select" id="status_pengajuan" name="status_pengajuan" required>
                                    <?php foreach ($status_options as $opt) : ?>
                                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $pengajuan['status_pengajuan'] === $opt ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="catatan_admin" class="form-label">Catatan Admin</label>
                                <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="4"><?php echo htmlspecialchars($pengajuan['catatan_admin'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-gold">
                                <i class="bi bi-save me-2"></i>Simpan
                            </button>
                            <a href="<?php echo BASE_URL; ?>/admin/pengajuan.php" class="btn btn-outline-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
