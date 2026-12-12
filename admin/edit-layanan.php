<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$id_layanan = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM layanan WHERE id_layanan = ?");
mysqli_stmt_bind_param($stmt, "i", $id_layanan);
mysqli_stmt_execute($stmt);
$layanan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

require_once dirname(__DIR__) . '/includes/surat.php';
$configSurat = $koneksi->execute_query('SELECT * FROM layanan_surat WHERE id_layanan=?', [$id_layanan])->fetch_assoc();
$page_title = "Edit Layanan";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['success'])): ?><p class="alert alert-success"><?= hSurat($_SESSION['success']) ?></p><?php unset($_SESSION['success']); endif; ?>
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Edit Layanan</h2>

        <?php if (!$layanan) : ?>
            <div class="alert alert-danger">Data layanan tidak ditemukan.</div>
        <?php else : ?>
            <div class="form-card">
                <form action="<?php echo BASE_URL; ?>/proses/proses-layanan.php?aksi=edit&id=<?php echo (int) $layanan['id_layanan']; ?>" method="post">
                    <div class="mb-3">
                        <label for="nama_layanan" class="form-label">Nama Layanan</label>
                        <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="<?php echo htmlspecialchars($layanan['nama_layanan']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($layanan['deskripsi'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="persyaratan" class="form-label">Persyaratan</label>
                        <textarea class="form-control" id="persyaratan" name="persyaratan" rows="3"><?php echo htmlspecialchars($layanan['persyaratan'] ?? ''); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="biaya" class="form-label">Biaya</label>
                            <input type="text" class="form-control" id="biaya" name="biaya" value="<?php echo htmlspecialchars($layanan['biaya'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                            <input type="text" class="form-control" id="estimasi_waktu" name="estimasi_waktu" value="<?php echo htmlspecialchars($layanan['estimasi_waktu'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="aktif" <?php echo $layanan['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?php echo $layanan['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="<?php echo BASE_URL; ?>/admin/layanan.php" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
            <?php if ($configSurat): ?>
                <form method="post" action="<?= BASE_URL ?>/proses/syarat-surat.php" class="form-card mt-4">
                    <h3 class="h5">Dokumen permohonan surat</h3>
                    <p>Satu nama dokumen per baris. Daftar ini berlaku untuk permohonan baru.</p>
                    <input type="hidden" name="id_layanan" value="<?= $id_layanan ?>">
                    <input type="hidden" name="token" value="<?= tokenSurat() ?>">
                    <?php foreach (['dokumen_wajib'=>'Dokumen wajib','dokumen_opsional'=>'Dokumen opsional'] as $key=>$label): ?>
                        <label class="form-label" for="<?= $key ?>"><?= $label ?></label>
                        <textarea class="form-control mb-3" name="<?= $key ?>" id="<?= $key ?>" rows="3"><?= hSurat($configSurat[$key]) ?></textarea>
                    <?php endforeach; ?>
                    <button class="btn btn-gold">Simpan daftar dokumen</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
