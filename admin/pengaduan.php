<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$pilihan = [...STATUS_ADUAN, 'Semua'];
$status = $_GET['status'] ?? STATUS_ADUAN[0];
if (!in_array($status, $pilihan, true)) {
    $status = STATUS_ADUAN[0];
}
$kode = trim($_GET['kode'] ?? '');
$sql = 'SELECT id_pengaduan, kode_pengaduan, judul_pengaduan, nama_pelapor, tanggal_pengaduan, status_pengaduan FROM pengaduan';
$syarat = [];
$nilai = [];
if ($status !== 'Semua') {
    $syarat[] = 'status_pengaduan = ?';
    $nilai[] = $status;
}
if ($kode !== '') {
    $syarat[] = 'LOCATE(?, kode_pengaduan) > 0';
    $nilai[] = $kode;
}
if ($syarat) {
    $sql .= ' WHERE ' . implode(' AND ', $syarat);
}
$daftar = $koneksi->execute_query($sql . ' ORDER BY tanggal_pengaduan DESC, id_pengaduan DESC', $nilai);
$page_title = 'Kelola Pengaduan';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="dashboard-wrapper">
    <?php require dirname(__DIR__) . '/includes/sidebar-admin.php'; ?>
    <main class="dashboard-content aduan-page">
        <h1 class="page-title mb-4">Kelola Pengaduan</h1>
        <form class="form-card mb-4" method="get">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="kode">Cari kode pengaduan</label>
                    <input class="form-control" id="kode" name="kode" type="search" value="<?= eAduan($kode) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="status">Status laporan</label>
                    <select class="form-select" id="status" name="status">
                        <?php foreach ($pilihan as $opsi): ?>
                            <option <?= $opsi === $status ? 'selected' : '' ?>><?= eAduan($opsi) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-auto"><button class="btn btn-gold">Terapkan</button></div>
            </div>
        </form>
        <div class="form-card">
            <?php if (!$daftar->num_rows): ?>
                <p class="mb-0">Tidak ada laporan yang sesuai dengan pencarian ini.</p>
            <?php else: ?>
                <div class="table-responsive"><table class="table table-pn align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Judul</th><th>Pelapor</th><th>Tanggal masuk</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($daftar as $item): ?>
                        <tr>
                            <td><?= eAduan($item['kode_pengaduan']) ?></td>
                            <td><?= eAduan($item['judul_pengaduan']) ?></td>
                            <td><?= eAduan($item['nama_pelapor']) ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($item['tanggal_pengaduan'])) ?></td>
                            <td><span class="badge <?= badgeStatusProses($item['status_pengaduan']) ?>"><?= eAduan($item['status_pengaduan']) ?></span></td>
                            <td><a class="btn btn-sm btn-gold" href="detail-pengaduan.php?id=<?= (int) $item['id_pengaduan'] ?>">Buka</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php require dirname(__DIR__) . '/includes/akhir-dashboard.php'; ?>
