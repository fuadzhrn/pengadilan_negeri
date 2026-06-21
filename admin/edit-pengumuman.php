<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$id_pengumuman = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM pengumuman WHERE id_pengumuman = ?");
mysqli_stmt_bind_param($stmt, "i", $id_pengumuman);
mysqli_stmt_execute($stmt);
$pengumuman = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$page_title = "Edit Pengumuman";
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>

    <div class="dashboard-content">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-auto-hide"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <h2 class="page-title">Edit Pengumuman</h2>

        <?php if (!$pengumuman) : ?>
            <div class="alert alert-danger">Data pengumuman tidak ditemukan.</div>
        <?php else : ?>
            <div class="form-card">
                <form action="<?php echo BASE_URL; ?>/proses/proses-pengumuman.php?aksi=edit&id=<?php echo (int) $pengumuman['id_pengumuman']; ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($pengumuman['judul']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi Pengumuman</label>
                        <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo htmlspecialchars($pengumuman['isi']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <?php if (!empty($pengumuman['gambar'])) : ?>
                            <div class="mb-2">
                                <img src="<?php echo BASE_URL; ?>/assets/img/pengumuman/<?php echo htmlspecialchars($pengumuman['gambar']); ?>" alt="" style="max-height:120px;border-radius:6px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar. Format JPG, JPEG, PNG. Maksimal 2MB.</small>
                        <div class="mt-2">
                            <img id="previewGambar" src="" alt="Preview Gambar" style="display:none; max-height:150px; border-radius:6px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="publish" <?php echo $pengumuman['status'] === 'publish' ? 'selected' : ''; ?>>Publish</option>
                            <option value="draft" <?php echo $pengumuman['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="<?php echo BASE_URL; ?>/admin/pengumuman.php" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
