<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('user', '/auth/login-user.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$daftar = $koneksi->execute_query(
    'SELECT id_pengaduan, kode_pengaduan, judul_pengaduan, status_pengaduan, tanggal_pengaduan
     FROM pengaduan WHERE id_user = ? ORDER BY tanggal_pengaduan DESC, id_pengaduan DESC', [$_SESSION['id_user']]
);
$bukti = $_SESSION['bukti_aduan'] ?? null;
unset($_SESSION['bukti_aduan']);
$page_title = 'Pengaduan Saya';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-user.php'; ?>
    <main class="dashboard-content aduan-page">
        <div class="aduan-heading">
            <h1 class="page-title">Pengaduan Saya</h1>
            <a href="<?= BASE_URL ?>/user/buat-pengaduan.php" class="btn btn-gold">+ Buat Pengaduan</a>
        </div>
        <?php if ($bukti): ?>
            <div class="alert alert-success" role="status">
                <strong>Pengaduan berhasil dikirim.</strong> Kode laporan Anda <strong><?= eAduan($bukti['kode']) ?></strong>.
                <a class="alert-link" href="detail-pengaduan.php?id=<?= (int) $bukti['id'] ?>">Lihat laporan saya</a>
            </div>
        <?php endif; ?>
        <section class="form-card aduan-form">
            <h2 class="h5 mb-3">Riwayat Pengaduan</h2>
            <?php if (!$daftar->num_rows): ?>
                <p class="text-muted mb-0">Belum ada pengaduan. Pilih Buat Pengaduan untuk menyampaikan laporan pertama Anda.</p>
            <?php endif; ?>
            <?php foreach ($daftar as $item): ?>
                <a class="aduan-item" href="detail-pengaduan.php?id=<?= (int) $item['id_pengaduan'] ?>">
                    <span>
                        <strong class="d-block"><?= eAduan($item['judul_pengaduan']) ?></strong>
                        <small class="text-muted"><?= eAduan($item['kode_pengaduan']) ?> · <?= date('d-m-Y', strtotime($item['tanggal_pengaduan'])) ?></small>
                    </span>
                    <span class="badge <?= badgeStatusProses($item['status_pengaduan']) ?>"><?= eAduan($item['status_pengaduan']) ?></span>
                </a>
            <?php endforeach; ?>
        </section>
    </main>
</div>
<?php require dirname(__DIR__) . '/includes/akhir-dashboard.php'; ?>
