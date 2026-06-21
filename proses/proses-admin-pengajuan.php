<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$id_pengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
$status_pengajuan = $_POST['status_pengajuan'] ?? '';
$catatan_admin = trim($_POST['catatan_admin'] ?? '');
$status_options = ['Menunggu Verifikasi', 'Diproses', 'Selesai', 'Ditolak'];

if ($id_pengajuan <= 0 || !in_array($status_pengajuan, $status_options, true)) {
    $_SESSION['error'] = 'Data tidak valid.';
    header('Location: ' . BASE_URL . '/admin/pengajuan.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE pengajuan_layanan SET status_pengajuan = ?, catatan_admin = ? WHERE id_pengajuan = ?");
mysqli_stmt_bind_param($stmt, "ssi", $status_pengajuan, $catatan_admin, $id_pengajuan);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = 'Status pengajuan berhasil diperbarui.';
} else {
    $_SESSION['error'] = 'Gagal memperbarui status pengajuan.';
}
mysqli_stmt_close($stmt);

header('Location: ' . BASE_URL . '/admin/detail-pengajuan.php?id=' . $id_pengajuan);
exit;
