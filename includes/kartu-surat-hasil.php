<?php
if (empty($terkirim)) { http_response_code(404); exit; }
?>
<section class="form-card surat-hasil mb-4">
    <span class="badge bg-success mb-2"><span aria-hidden="true">✓</span> Selesai</span>
    <h2 class="h5"><?= $petugas ? 'Surat telah diserahkan' : 'Surat keterangan Anda sudah siap' ?></h2>
    <?php if ($p['selesai_pada']):
        $waktu = new DateTimeImmutable($p['selesai_pada']);
        $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    ?>
        <p class="text-muted"><?= $petugas ? 'Diserahkan' : 'Diselesaikan' ?> pada
            <time datetime="<?= $waktu->format('Y-m-d\TH:i:s') ?>"><?= $waktu->format('j') ?> <?= $bulan[(int) $waktu->format('n') - 1] ?> <?= $waktu->format('Y') ?>, pukul <?= $waktu->format('H.i') ?></time>
        </p>
    <?php endif; ?>
    <p class="surat-nama-file"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> <?= hSurat($p['nama_hasil']) ?></p>
    <?php if ($petugas): ?>
        <a class="btn btn-outline-secondary surat-tombol" href="<?= $unduh ?>?jenis=hasil&amp;id=<?= $id ?>&amp;mode=buka" target="_blank" rel="noopener">Buka PDF terkirim <span aria-hidden="true">↗</span></a>
    <?php else: ?>
        <a class="btn btn-gold surat-tombol" href="<?= $unduh ?>?jenis=hasil&amp;id=<?= $id ?>">Unduh surat hasil · PDF</a>
    <?php endif; ?>
</section>
