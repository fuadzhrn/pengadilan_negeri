<?php
if (!isset($petugas)) {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__) . '/config/koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$sql = 'SELECT * FROM pengaduan WHERE id_pengaduan = ?';
$params = [$id];
if (!$petugas) {
    $sql .= ' AND id_user = ?';
    $params[] = $_SESSION['id_user'];
}
$laporan = $koneksi->execute_query($sql, $params)->fetch_assoc();
$riwayat = [];
$waktuJawaban = null;
if ($laporan) {
    $perubahan = $koneksi->execute_query(
        'SELECT status_baru, tanggapan_baru, waktu FROM riwayat_pengaduan WHERE id_pengaduan = ? ORDER BY id_riwayat', [$id]
    );
    foreach ($perubahan as $peristiwa) {
        if ($peristiwa['status_baru'] !== null) {
            $riwayat[] = $peristiwa;
        }
        if ($peristiwa['tanggapan_baru'] !== null) {
            $waktuJawaban = $peristiwa['waktu'];
        }
    }
} else {
    http_response_code(404);
}
$page_title = 'Detail Pengaduan';
require __DIR__ . '/header.php';
?>
<div class="dashboard-wrapper">
    <?php require __DIR__ . ($petugas ? '/sidebar-admin.php' : '/sidebar-user.php'); ?>
    <main class="dashboard-content aduan-page">
        <a class="aduan-back" href="pengaduan.php">← <?= $petugas ? 'Kelola Pengaduan' : 'Pengaduan Saya' ?></a>
        <?php if (!$laporan): ?>
            <h1 class="page-title">Laporan tidak ditemukan</h1>
        <?php else: ?>
            <h1 class="page-title text-break"><?= eAduan($laporan['judul_pengaduan']) ?></h1>
            <p class="mb-4"><?= eAduan($laporan['kode_pengaduan']) ?>
                <span class="ms-2 badge <?= badgeStatusProses($laporan['status_pengaduan']) ?>"><?= eAduan($laporan['status_pengaduan']) ?></span>
            </p>
            <?php foreach (['error' => 'danger', 'success' => 'success'] as $pesan => $warna): ?>
                <?php if (isset($_SESSION[$pesan])): ?>
                    <p role="status" class="alert alert-<?= $warna ?>"><?= eAduan($_SESSION[$pesan]) ?></p>
                    <?php unset($_SESSION[$pesan]); ?>
                <?php endif; ?>
            <?php endforeach; ?>
            <div class="row g-4">
                <div class="<?= $petugas ? 'col-lg-7' : 'col-xl-8' ?>">
                    <?php if (!$petugas): ?>
                        <section class="form-card mb-3 aduan-jawaban">
                            <h2 class="h5">Tanggapan petugas</h2>
                            <?php if (trim((string) $laporan['tanggapan_admin']) !== ''): ?>
                                <p class="aduan-teks mb-0"><?= eAduan($laporan['tanggapan_admin']) ?></p>
                                <?php if ($waktuJawaban): ?><small><?= date('d-m-Y H:i', strtotime($waktuJawaban)) ?></small><?php endif; ?>
                            <?php else: ?>
                                <p class="mb-0"><?= $laporan['status_pengaduan'] === 'Menunggu Verifikasi' ? 'Laporan Anda menunggu pemeriksaan petugas.' : 'Belum ada tanggapan tertulis.' ?></p>
                            <?php endif; ?>
                        </section>
                    <?php endif; ?>
                    <section class="form-card mb-3">
                        <h2 class="h5">Isi pengaduan</h2>
                        <?php if ($petugas): ?>
                            <p class="text-muted"><?= eAduan($laporan['nama_pelapor']) ?> · <?= eAduan($laporan['no_hp']) ?></p>
                        <?php endif; ?>
                        <p class="aduan-teks mb-0"><?= eAduan($laporan['isi_pengaduan']) ?></p>
                    </section>
                    <section class="form-card">
                        <h2 class="h5">Riwayat status</h2>
                        <ol class="aduan-timeline">
                            <li><strong>Menunggu Verifikasi</strong><small>Laporan dikirim · <?= date('d-m-Y H:i', strtotime($laporan['tanggal_pengaduan'])) ?></small></li>
                            <?php foreach ($riwayat as $peristiwa): ?>
                                <li><strong><?= eAduan($peristiwa['status_baru']) ?></strong><small><?= date('d-m-Y H:i', strtotime($peristiwa['waktu'])) ?></small></li>
                            <?php endforeach; ?>
                        </ol>
                        <?php if (!$riwayat && $laporan['status_pengaduan'] !== 'Menunggu Verifikasi'): ?>
                            <p class="small text-muted mb-0">Waktu perubahan status lama belum tercatat.</p>
                        <?php endif; ?>
                    </section>
                </div>
                <?php if ($petugas): ?>
                    <div class="col-lg-5">
                        <form class="form-card" method="post" action="<?= BASE_URL ?>/proses/proses-admin-pengaduan.php">
                            <h2 class="h5 mb-3">Tindak lanjut</h2>
                            <input type="hidden" name="token" value="<?= tokenAduan() ?>">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="hidden" name="versi" value="<?= versiAduan($laporan) ?>">
                            <label class="form-label" for="status-aduan">Status</label>
                            <select class="form-select mb-3" name="status" id="status-aduan">
                                <?php $opsiStatus = array_unique([...STATUS_ADUAN, $laporan['status_pengaduan']]); ?>
                                <?php foreach ($opsiStatus as $opsi): ?>
                                    <option <?= $opsi === $laporan['status_pengaduan'] ? 'selected' : '' ?>><?= eAduan($opsi) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label class="form-label" for="jawaban">Tanggapan untuk warga</label>
                            <textarea class="form-control" name="jawaban" id="jawaban" rows="6" aria-describedby="petunjuk-selesai"><?= eAduan($laporan['tanggapan_admin']) ?></textarea>
                            <p class="form-text" id="petunjuk-selesai">Untuk menyelesaikan laporan, tuliskan hasil penanganannya.</p>
                            <button class="btn btn-gold mt-2">Simpan perubahan</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>
<?php require __DIR__ . '/akhir-dashboard.php'; ?>
