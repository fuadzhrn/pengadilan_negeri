<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('admin', '/auth/login-admin.php');
cekPostAduan();
require_once dirname(__DIR__) . '/config/koneksi.php';

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$jawaban = trim($_POST['jawaban'] ?? '');
$detail = '/admin/detail-pengaduan.php?id=' . $id;
if ($status === 'Selesai' && $jawaban === '') {
    $_SESSION['error'] = 'Tuliskan hasil penanganan sebelum menyelesaikan laporan.';
    tujuanAduan($detail);
}
if (strlen($jawaban) > 65535) {
    $_SESSION['error'] = 'Tanggapan terlalu panjang.';
    tujuanAduan($detail);
}

$koneksi->begin_transaction();
try {
    $lama = $koneksi->execute_query('SELECT status_pengaduan, tanggapan_admin FROM pengaduan WHERE id_pengaduan = ? FOR UPDATE', [$id])->fetch_assoc();
    if (!$lama) {
        throw new DomainException('Laporan tidak ditemukan.');
    }
    if (!hash_equals(versiAduan($lama), $_POST['versi'] ?? '')) {
        throw new DomainException('Laporan sudah diperbarui. Periksa data terbaru sebelum menyimpan kembali.');
    }
    if (!in_array($status, STATUS_ADUAN, true) && $status !== $lama['status_pengaduan']) {
        throw new DomainException('Status laporan tidak valid.');
    }
    $statusBaru = $status !== $lama['status_pengaduan'] ? $status : null;
    $jawabanBaru = $jawaban !== (string) $lama['tanggapan_admin'] ? $jawaban : null;
    if ($statusBaru !== null || $jawabanBaru !== null) {
        $koneksi->execute_query('UPDATE pengaduan SET status_pengaduan = ?, tanggapan_admin = ? WHERE id_pengaduan = ?', [$status, $jawaban, $id]);
        $koneksi->execute_query('INSERT INTO riwayat_pengaduan (id_pengaduan, status_baru, tanggapan_baru) VALUES (?, ?, ?)', [$id, $statusBaru, $jawabanBaru]);
    }
    $koneksi->commit();
    $_SESSION['success'] = 'Tindak lanjut tersimpan.';
} catch (DomainException $e) {
    $koneksi->rollback();
    $_SESSION['error'] = $e->getMessage();
} catch (mysqli_sql_exception $e) {
    $koneksi->rollback();
    error_log('Gagal menyimpan tindak lanjut: ' . $e->getCode());
    $_SESSION['error'] = 'Tindak lanjut belum tersimpan. Silakan coba kembali.';
}
tujuanAduan($detail);
