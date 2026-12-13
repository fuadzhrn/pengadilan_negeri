<?php
if (!isset($petugas)) { http_response_code(404); exit; }
require_once __DIR__ . '/../config/koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$sql = 'SELECT p.*,l.nama_layanan,l.deskripsi,s.versi,s.nama_hasil,s.selesai_pada
    FROM pengajuan_layanan p JOIN layanan l USING(id_layanan) LEFT JOIN proses_surat s USING(id_pengajuan)
    WHERE p.id_pengajuan=?';
$params = [$id];
if (!$petugas) { $sql .= ' AND p.id_user=?'; $params[] = $_SESSION['id_user']; }
$p = $koneksi->execute_query($sql,$params)->fetch_assoc();
if (!$p) { http_response_code(404); exit('Pengajuan tidak ditemukan.'); }
$surat = $p['versi'] !== null;
$status = $p['status_pengajuan'];
$terkirim = $status === 'Selesai' && $p['nama_hasil'] !== null;
$penyerahan = $petugas && ($status === 'Diproses' || ($status === 'Selesai' && !$terkirim));
$review = $petugas && in_array($status, ['Menunggu Verifikasi','Diproses'], true);
$berkas = $koneksi->execute_query('SELECT b.id_berkas,b.label,b.nama_file,b.dokumen_lama,b.alasan_perbaikan,
    d.nama_dokumen,g.diganti_pada FROM berkas_surat b LEFT JOIN dokumen_pengajuan d ON d.id_dokumen=b.dokumen_lama
    LEFT JOIN penggantian_berkas g USING(id_berkas) WHERE b.id_pengajuan=? ORDER BY b.id_berkas',[$id])->fetch_all(MYSQLI_ASSOC);
$revisi = array_filter($berkas, static fn($b) => $b['alasan_perbaikan'] !== null);
$unduh = BASE_URL . '/proses/berkas-pengajuan.php';
$aksi = BASE_URL . '/proses/tindak-surat.php';
$page_title = $p['nama_layanan'];
require __DIR__ . '/header.php';
?>
<div class="dashboard-wrapper">
    <?php require __DIR__ . ($petugas ? '/sidebar-admin.php' : '/sidebar-user.php'); ?>
    <main class="dashboard-content">
        <a href="<?= $petugas ? 'pengajuan.php' : 'status-pengajuan.php' ?>">← Daftar pengajuan</a>
        <h1 class="page-title mt-3"><?= hSurat($page_title) ?></h1>
        <p><?= hSurat($p['kode_pengajuan']) ?>
            <?php if (!$terkirim): ?> · <span class="badge <?= badgeStatusProses($status) ?>"><?= hSurat($status) ?></span><?php endif; ?>
        </p>
        <?php foreach (['error'=>'danger','success'=>'success'] as $k=>$warna): if (isset($_SESSION[$k])): ?>
            <p class="alert alert-<?= $warna ?>" role="status"><?= hSurat($_SESSION[$k]) ?></p>
        <?php unset($_SESSION[$k]); endif; endforeach; ?>

        <?php if (!$petugas && $revisi && $status === 'Perlu Perbaikan'): ?>
            <form class="form-card surat-perbaikan mb-4" method="post" action="<?= $aksi ?>" enctype="multipart/form-data">
                <h2 class="h5">✎ Perlu Perbaikan · <?= count($revisi) ?> dokumen</h2>
                <?php require __DIR__ . '/input-versi-surat.php'; ?>
                <?php foreach ($revisi as $b): $bid = (int) $b['id_berkas']; ?>
                    <div class="surat-dokumen">
                        <h3 class="h6"><?= hSurat($b['label']) ?></h3>
                        <p class="aduan-teks"><?= hSurat($b['alasan_perbaikan']) ?></p>
                        <?php if ($b['nama_file'] || $b['dokumen_lama']): ?>
                            <a href="<?= $unduh ?>?jenis=berkas&amp;id=<?= $bid ?>" target="_blank" rel="noopener">Lihat berkas sebelumnya</a>
                        <?php endif; ?>
                        <label class="form-label d-block mt-2" for="ganti_<?= $bid ?>">Pilih berkas pengganti · <?= hSurat($b['label']) ?></label>
                        <input class="form-control" type="file" id="ganti_<?= $bid ?>" name="ganti_<?= $bid ?>" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small>PDF, JPG, atau PNG · Maksimal 2 MB</small>
                    </div>
                <?php endforeach; ?>
                <button class="btn btn-gold mt-3" name="aksi" value="ganti">Kirim perbaikan</button>
            </form>
        <?php endif; ?>
        <?php if ($terkirim && !$petugas) { require __DIR__ . '/kartu-surat-hasil.php'; } ?>

        <div class="row g-4">
            <div class="<?= $petugas ? 'col-lg-7' : 'col-xl-9' ?>">
                <section class="form-card mb-3">
                    <h2 class="h5"><?= $petugas ? 'Pemeriksaan berkas' : 'Dokumen permohonan' ?></h2>
                    <?php if ($review): ?>
                        <form id="pemeriksaan-surat" method="post" action="<?= $aksi ?>">
                        <?php require __DIR__ . '/input-versi-surat.php'; ?>
                    <?php endif; ?>
                    <?php foreach ($berkas as $b): $bid = (int) $b['id_berkas']; ?>
                        <div class="surat-dokumen">
                            <h3 class="h6"><?= hSurat($b['label']) ?></h3>
                            <?php if ($b['nama_file'] || $b['dokumen_lama']): ?>
                                <span><?= hSurat($b['nama_file'] ?? $b['nama_dokumen']) ?></span> ·
                                <a href="<?= $unduh ?>?jenis=berkas&amp;id=<?= $bid ?>" target="_blank" rel="noopener">Lihat berkas ↗</a>
                            <?php else: ?><small>Belum diunggah</small><?php endif; ?>
                            <?php if ($b['diganti_pada']): ?><small class="d-block text-success">Diperbarui warga · <?= hSurat($b['diganti_pada']) ?></small><?php endif; ?>
                            <?php if ($review): ?>
                                <label class="d-block mt-2"><input type="checkbox" data-pilih-berkas name="pilih[]" value="<?= $bid ?>"> Minta pengganti</label>
                                <div class="mt-2">
                                    <label class="form-label" for="alasan-<?= $bid ?>">Alasan untuk warga · <?= hSurat($b['label']) ?></label>
                                    <textarea class="form-control" id="alasan-<?= $bid ?>" name="alasan[<?= $bid ?>]" rows="2" maxlength="2000"></textarea>
                                </div>
                            <?php elseif ($petugas && $b['alasan_perbaikan']): ?>
                                <p class="surat-perbaikan p-2 mt-2"><?= nl2br(hSurat($b['alasan_perbaikan'])) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($review): ?><button class="btn btn-gold mt-3" name="aksi" value="minta">Minta perbaikan</button></form><?php endif; ?>
                    <?php if (!$surat):
                        $lama = $koneksi->execute_query('SELECT id_dokumen,nama_dokumen FROM dokumen_pengajuan WHERE id_pengajuan=?',[$id]);
                        if (!$lama->num_rows): ?><p>Belum ada dokumen.</p><?php endif;
                        foreach ($lama as $d): ?>
                            <a class="d-block" href="<?= $unduh ?>?jenis=lama&amp;id=<?= (int) $d['id_dokumen'] ?>"><?= hSurat($d['nama_dokumen']) ?></a>
                        <?php endforeach; endif; ?>
                </section>
                <section class="form-card">
                    <h2 class="h5">Informasi permohonan</h2>
                    <dl class="mb-0">
                        <?php foreach (['nama_pemohon'=>'Nama pemohon','no_identitas'=>'Nomor identitas','no_hp'=>'Nomor HP','alamat'=>'Alamat','deskripsi'=>'Deskripsi layanan','keterangan'=>'Keperluan','tanggal_pengajuan'=>'Tanggal pengajuan','catatan_admin'=>'Catatan petugas'] as $k=>$label): ?>
                            <dt><?= $label ?></dt><dd><?= nl2br(hSurat($p[$k] ?: '—')) ?></dd>
                        <?php endforeach; ?>
                    </dl>
                </section>
            </div>
            <?php if ($terkirim && $petugas): ?>
                <div class="col-lg-5"><?php require __DIR__ . '/kartu-surat-hasil.php'; ?></div>
            <?php elseif ($review || $penyerahan): ?>
                <div class="col-lg-5">
                    <form class="form-card" method="post" action="<?= $aksi ?>" enctype="multipart/form-data">
                        <h2 class="h5"><?= $penyerahan ? 'Penyerahan surat' : 'Tindak lanjut' ?></h2>
                        <?php if ($penyerahan): ?>
                            <p class="surat-penerima">Pemohon <strong><?= hSurat($p['nama_pemohon']) ?></strong><br><?= hSurat($p['kode_pengajuan']) ?></p>
                        <?php endif; ?>
                        <?php require __DIR__ . '/input-versi-surat.php'; ?>
                        <label class="form-label" for="catatan">Catatan untuk pemohon</label>
                        <textarea class="form-control mb-3" id="catatan" name="catatan" rows="3"><?= hSurat($p['catatan_admin']) ?></textarea>
                        <?php if ($status === 'Menunggu Verifikasi'): ?>
                            <button class="btn btn-gold" name="aksi" value="proses">Proses permohonan</button>
                        <?php else: ?>
                            <div class="surat-pemilih" id="pemilih-surat">
                                <label for="hasil" class="form-label">Surat hasil · PDF, maksimal 2 MB</label>
                                <input class="form-control" id="hasil" name="hasil" type="file" accept=".pdf,application/pdf" aria-describedby="info-pdf" required>
                                <span id="nama-pdf" class="surat-nama-file" hidden></span>
                                <div class="surat-aksi-file" hidden>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="pilih-pdf">Pilih PDF</button>
                                    <a id="pratinjau-pdf" target="_blank" rel="noopener" hidden>Pratinjau PDF <span aria-hidden="true">↗</span></a>
                                </div>
                                <span class="text-danger small" id="info-pdf" aria-live="polite"></span>
                            </div>
                            <p class="small text-muted mt-3">Setelah dikirim, pemohon dapat mengunduh surat melalui akunnya.</p>
                            <button class="btn btn-gold surat-tombol" id="kirim-pdf" name="aksi" value="selesai" disabled>Selesaikan dan kirim ke pemohon</button>
                            <noscript><button class="btn btn-gold surat-tombol" name="aksi" value="selesai">Selesaikan dan kirim ke pemohon</button></noscript>
                        <?php endif; ?>
                        <?php if ($review): ?><button class="btn btn-outline-secondary mt-2" name="aksi" value="tolak" formnovalidate>Tolak permohonan</button><?php endif; ?>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php require __DIR__ . '/akhir-dashboard.php'; ?>
