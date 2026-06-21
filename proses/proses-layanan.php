<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$aksi = $_GET['aksi'] ?? '';

if ($aksi === 'tambah') {
    $nama_layanan = trim($_POST['nama_layanan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $persyaratan = trim($_POST['persyaratan'] ?? '');
    $biaya = trim($_POST['biaya'] ?? '') ?: 'Gratis';
    $estimasi_waktu = trim($_POST['estimasi_waktu'] ?? '');
    $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';

    if ($nama_layanan === '') {
        $_SESSION['error'] = 'Nama layanan wajib diisi.';
        header('Location: ' . BASE_URL . '/admin/tambah-layanan.php');
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "INSERT INTO layanan (nama_layanan, deskripsi, persyaratan, biaya, estimasi_waktu, status) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $nama_layanan, $deskripsi, $persyaratan, $biaya, $estimasi_waktu, $status);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Layanan berhasil ditambahkan.';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan layanan.';
    }
    mysqli_stmt_close($stmt);
    header('Location: ' . BASE_URL . '/admin/layanan.php');
    exit;
}

if ($aksi === 'edit') {
    $id_layanan = (int) ($_GET['id'] ?? 0);
    $nama_layanan = trim($_POST['nama_layanan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $persyaratan = trim($_POST['persyaratan'] ?? '');
    $biaya = trim($_POST['biaya'] ?? '') ?: 'Gratis';
    $estimasi_waktu = trim($_POST['estimasi_waktu'] ?? '');
    $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';

    if ($id_layanan <= 0) {
        $_SESSION['error'] = 'Data layanan tidak valid.';
        header('Location: ' . BASE_URL . '/admin/layanan.php');
        exit;
    }

    if ($nama_layanan === '') {
        $_SESSION['error'] = 'Nama layanan wajib diisi.';
        header('Location: ' . BASE_URL . '/admin/edit-layanan.php?id=' . $id_layanan);
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE layanan SET nama_layanan = ?, deskripsi = ?, persyaratan = ?, biaya = ?, estimasi_waktu = ?, status = ? WHERE id_layanan = ?");
    mysqli_stmt_bind_param($stmt, "ssssssi", $nama_layanan, $deskripsi, $persyaratan, $biaya, $estimasi_waktu, $status, $id_layanan);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Layanan berhasil diperbarui.';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui layanan.';
    }
    mysqli_stmt_close($stmt);
    header('Location: ' . BASE_URL . '/admin/layanan.php');
    exit;
}

if ($aksi === 'hapus') {
    $id_layanan = (int) ($_GET['id'] ?? 0);

    if ($id_layanan > 0) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM layanan WHERE id_layanan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_layanan);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Layanan berhasil dihapus.';
        } else {
            $_SESSION['error'] = 'Gagal menghapus layanan.';
        }
        mysqli_stmt_close($stmt);
    }
    header('Location: ' . BASE_URL . '/admin/layanan.php');
    exit;
}

header('Location: ' . BASE_URL . '/admin/layanan.php');
exit;
