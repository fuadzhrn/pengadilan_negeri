<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');

$page_title = "Tambah Layanan";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Tambah Layanan</h2>
        <p class="text-muted mb-4">Lengkapi formulir berikut untuk menambah layanan pengadilan baru.</p>

        <div class="form-card">
            <form action="<?php echo BASE_URL; ?>/proses/proses-layanan.php?aksi=tambah" method="post">
                <div class="mb-3">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="persyaratan" class="form-label">Persyaratan</label>
                    <textarea class="form-control" id="persyaratan" name="persyaratan" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="biaya" class="form-label">Biaya</label>
                        <input type="text" class="form-control" id="biaya" name="biaya" placeholder="Gratis">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                        <input type="text" class="form-control" id="estimasi_waktu" name="estimasi_waktu" placeholder="3 hari kerja">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
                <a href="<?php echo BASE_URL; ?>/admin/layanan.php" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
