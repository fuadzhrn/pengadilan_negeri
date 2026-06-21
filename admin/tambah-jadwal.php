<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');

$page_title = "Tambah Jadwal Sidang";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Tambah Jadwal Sidang</h2>

        <div class="form-card">
            <form action="<?php echo BASE_URL; ?>/proses/proses-jadwal.php?aksi=tambah" method="post">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nomor_perkara" class="form-label">Nomor Perkara</label>
                        <input type="text" class="form-control" id="nomor_perkara" name="nomor_perkara" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="pihak_terkait" class="form-label">Pihak Terkait</label>
                        <input type="text" class="form-control" id="pihak_terkait" name="pihak_terkait">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="agenda_sidang" class="form-label">Agenda Sidang</label>
                        <input type="text" class="form-control" id="agenda_sidang" name="agenda_sidang" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="ruang_sidang" class="form-label">Ruang Sidang</label>
                        <input type="text" class="form-control" id="ruang_sidang" name="ruang_sidang">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_sidang" class="form-label">Tanggal Sidang</label>
                        <input type="date" class="form-control" id="tanggal_sidang" name="tanggal_sidang" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="jam_sidang" class="form-label">Jam Sidang</label>
                        <input type="time" class="form-control" id="jam_sidang" name="jam_sidang" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="majelis_hakim" class="form-label">Majelis Hakim</label>
                        <input type="text" class="form-control" id="majelis_hakim" name="majelis_hakim">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="panitera" class="form-label">Panitera</label>
                        <input type="text" class="form-control" id="panitera" name="panitera">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="status_sidang" class="form-label">Status Sidang</label>
                    <select class="form-select" id="status_sidang" name="status_sidang">
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditunda">Ditunda</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
                <a href="<?php echo BASE_URL; ?>/admin/jadwal-sidang.php" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
