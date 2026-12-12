<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
if (!isLoggedIn()) {
    unset($_SESSION['lanjut_layanan']);
    $_SESSION['lanjut_pengaduan'] = true;
    tujuanAduan('/auth/login-user.php');
}
if (getUserRole() === 'admin') {
    tujuanAduan('/admin/pengaduan.php');
}
requireRole('user', '/auth/login-user.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$profil = $koneksi->execute_query('SELECT nama, no_hp FROM users WHERE id_user = ?', [$_SESSION['id_user']])->fetch_assoc();
$isian = $_SESSION['isian_aduan'] ?? [];
unset($_SESSION['isian_aduan']);
$form_id = $_SESSION['form_aduan'] ??= bin2hex(random_bytes(16));
$page_title = 'Buat Pengaduan';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-user.php'; ?>
    <main class="dashboard-content aduan-page">
        <a class="aduan-back" href="<?= BASE_URL ?>/user/pengaduan.php">← Pengaduan Saya</a>
        <h1 class="page-title mb-4">Buat Pengaduan</h1>
        <?php if (isset($_SESSION['error'])): ?>
            <p role="alert" class="alert alert-danger"><?= eAduan($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <form class="form-card aduan-form" action="<?= BASE_URL ?>/proses/proses-pengaduan.php" method="post">
            <input type="hidden" name="token" value="<?= tokenAduan() ?>">
            <input type="hidden" name="form_id" value="<?= $form_id ?>">
            <label for="nama" class="form-label">Nama pelapor</label>
            <input class="form-control mb-3" id="nama" name="nama_pelapor" maxlength="100" required value="<?= eAduan($isian['nama_pelapor'] ?? $profil['nama']) ?>">
            <label for="hp" class="form-label">Nomor HP</label>
            <input class="form-control mb-3" id="hp" type="tel" autocomplete="tel" name="no_hp" maxlength="20" required value="<?= eAduan($isian['no_hp'] ?? $profil['no_hp']) ?>">
            <label for="judul" class="form-label">Judul pengaduan</label>
            <input class="form-control mb-3" id="judul" name="judul_pengaduan" maxlength="150" required value="<?= eAduan($isian['judul_pengaduan'] ?? '') ?>">
            <label for="isi" class="form-label">Isi pengaduan</label>
            <textarea class="form-control mb-4" id="isi" name="isi_pengaduan" rows="6" required><?= eAduan($isian['isi_pengaduan'] ?? '') ?></textarea>
            <button class="btn btn-gold" type="submit">Kirim Pengaduan</button>
        </form>
    </main>
</div>
<?php require dirname(__DIR__) . '/includes/akhir-dashboard.php'; ?>
