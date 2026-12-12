<?php
if (!isset($layananSurat)) { http_response_code(404); exit; }
require_once __DIR__ . '/surat.php';
$syarat = daftarSyaratSurat($layananSurat);
$page_title = $layananSurat['nama_layanan'];
require __DIR__ . '/header.php';
?>
<div class="dashboard-wrapper">
    <?php require __DIR__ . '/sidebar-user.php'; ?>
    <main class="dashboard-content">
        <a href="ajukan-layanan.php">← Pilih layanan lain</a>
        <h1 class="page-title my-3"><?= hSurat($page_title) ?></h1>
        <?php if (isset($_SESSION['error'])): ?>
            <p class="alert alert-danger" role="alert"><?= hSurat($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <form class="form-card aduan-form" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/proses/kirim-surat.php">
            <input type="hidden" name="id_layanan" value="<?= $pilihan ?>">
            <input type="hidden" name="token" value="<?= tokenSurat() ?>">
            <input type="hidden" name="form_id" value="<?= $_SESSION['form_surat'][$pilihan] ??= bin2hex(random_bytes(16)) ?>">
            <input type="hidden" name="syarat" value="<?= hash('sha256', serialize($syarat)) ?>">
            <label class="form-label" for="nama">Nama pemohon</label>
            <input class="form-control mb-3" id="nama" name="nama_pemohon" maxlength="100" required value="<?= hSurat($user_data['nama']) ?>">
            <label class="form-label" for="identitas">Nomor identitas (opsional)</label>
            <input class="form-control mb-3" id="identitas" name="no_identitas" maxlength="30">
            <label class="form-label" for="hp">Nomor HP</label>
            <input class="form-control mb-3" id="hp" name="no_hp" type="tel" maxlength="20" required value="<?= hSurat($user_data['no_hp']) ?>">
            <label class="form-label" for="alamat">Alamat</label>
            <input class="form-control mb-3" id="alamat" name="alamat" required value="<?= hSurat($user_data['alamat']) ?>">
            <label class="form-label" for="keperluan">Keperluan</label>
            <textarea class="form-control mb-4" id="keperluan" name="keterangan" rows="3" required></textarea>
            <h2 class="h5">Persyaratan dokumen</h2>
            <p><?= nl2br(hSurat($layananSurat['persyaratan'])) ?></p>
            <?php foreach ($syarat as $i => $item): ?>
                <div class="surat-dokumen">
                    <label class="form-label" for="berkas_<?= $i ?>"><?= hSurat($item['label']) ?> (<?= $item['wajib'] ? 'wajib' : 'opsional' ?>)</label>
                    <input class="form-control" type="file" id="berkas_<?= $i ?>" name="berkas_<?= $i ?>" accept=".pdf,.png,.jpg,.jpeg" <?= $item['wajib'] ? 'required' : '' ?>>
                    <small>PDF, JPG, atau PNG · Maksimal 2 MB</small>
                </div>
            <?php endforeach; ?>
            <button class="btn btn-gold mt-3">Kirim permohonan</button>
        </form>
    </main>
</div>
<?php require __DIR__ . '/akhir-dashboard.php'; ?>
