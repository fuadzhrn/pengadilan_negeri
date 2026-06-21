<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$id_user = (int) ($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';

if ($id_user <= 0 || !in_array($status, ['aktif', 'nonaktif'], true)) {
    $_SESSION['error'] = 'Data tidak valid.';
    header('Location: ' . BASE_URL . '/admin/user.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT role FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$target = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$target || $target['role'] !== 'user') {
    $_SESSION['error'] = 'Akun tidak ditemukan atau tidak dapat diubah pada halaman ini.';
    header('Location: ' . BASE_URL . '/admin/user.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE users SET status = ? WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "si", $status, $id_user);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = 'Status user berhasil diperbarui.';
} else {
    $_SESSION['error'] = 'Gagal memperbarui status user.';
}
mysqli_stmt_close($stmt);

header('Location: ' . BASE_URL . '/admin/user.php');
exit;
