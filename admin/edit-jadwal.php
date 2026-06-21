<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$id_jadwal = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM jadwal_sidang WHERE id_jadwal = ?");
mysqli_stmt_bind_param($stmt, "i", $id_jadwal);
mysqli_stmt_execute($stmt);
$jadwal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$page_title = "Edit Jadwal Sidang";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Edit Jadwal Sidang</h2>

        <?php if (!$jadwal) : ?>
            <div class="alert alert-danger">Data jadwal sidang tidak ditemukan.</div>
        <?php else : ?>
            <div class="form-card">
                <form action="<?php echo BASE_URL; ?>/proses/proses-jadwal.php?aksi=edit&id=<?php echo (int) $jadwal['id_jadwal']; ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomor_perkara" class="form-label">Nomor Perkara</label>
                            <input type="text" class="form-control" id="nomor_perkara" name="nomor_perkara" value="<?php echo htmlspecialchars($jadwal['nomor_perkara']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pihak_terkait" class="form-label">Pihak Terkait</label>
                            <input type="text" class="form-control" id="pihak_terkait" name="pihak_terkait" value="<?php echo htmlspecialchars($jadwal['pihak_terkait'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="agenda_sidang" class="form-label">Agenda Sidang</label>
                            <input type="text" class="form-control" id="agenda_sidang" name="agenda_sidang" value="<?php echo htmlspecialchars($jadwal['agenda_sidang'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ruang_sidang" class="form-label">Ruang Sidang</label>
                            <input type="text" class="form-control" id="ruang_sidang" name="ruang_sidang" value="<?php echo htmlspecialchars($jadwal['ruang_sidang'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_sidang" class="form-label">Tanggal Sidang</label>
                            <input type="date" class="form-control" id="tanggal_sidang" name="tanggal_sidang" value="<?php echo htmlspecialchars($jadwal['tanggal_sidang']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jam_sidang" class="form-label">Jam Sidang</label>
                            <input type="time" class="form-control" id="jam_sidang" name="jam_sidang" value="<?php echo htmlspecialchars(substr($jadwal['jam_sidang'], 0, 5)); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="majelis_hakim" class="form-label">Majelis Hakim</label>
                            <input type="text" class="form-control" id="majelis_hakim" name="majelis_hakim" value="<?php echo htmlspecialchars($jadwal['majelis_hakim'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="panitera" class="form-label">Panitera</label>
                            <input type="text" class="form-control" id="panitera" name="panitera" value="<?php echo htmlspecialchars($jadwal['panitera'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="status_sidang" class="form-label">Status Sidang</label>
                        <select class="form-select" id="status_sidang" name="status_sidang">
                            <option value="Terjadwal" <?php echo $jadwal['status_sidang'] === 'Terjadwal' ? 'selected' : ''; ?>>Terjadwal</option>
                            <option value="Selesai" <?php echo $jadwal['status_sidang'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            <option value="Ditunda" <?php echo $jadwal['status_sidang'] === 'Ditunda' ? 'selected' : ''; ?>>Ditunda</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="<?php echo BASE_URL; ?>/admin/jadwal-sidang.php" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
