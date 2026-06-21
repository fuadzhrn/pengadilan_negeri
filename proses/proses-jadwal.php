<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$aksi = $_GET['aksi'] ?? '';
$status_options = ['Terjadwal', 'Selesai', 'Ditunda'];

if ($aksi === 'tambah' || $aksi === 'edit') {
    $id_jadwal = (int) ($_GET['id'] ?? 0);
    $nomor_perkara = trim($_POST['nomor_perkara'] ?? '');
    $pihak_terkait = trim($_POST['pihak_terkait'] ?? '');
    $agenda_sidang = trim($_POST['agenda_sidang'] ?? '');
    $ruang_sidang = trim($_POST['ruang_sidang'] ?? '');
    $tanggal_sidang = trim($_POST['tanggal_sidang'] ?? '');
    $jam_sidang = trim($_POST['jam_sidang'] ?? '');
    $majelis_hakim = trim($_POST['majelis_hakim'] ?? '');
    $panitera = trim($_POST['panitera'] ?? '');
    $status_sidang = $_POST['status_sidang'] ?? 'Terjadwal';
    if (!in_array($status_sidang, $status_options, true)) {
        $status_sidang = 'Terjadwal';
    }

    $redirect_form = $aksi === 'tambah'
        ? BASE_URL . '/admin/tambah-jadwal.php'
        : BASE_URL . '/admin/edit-jadwal.php?id=' . $id_jadwal;

    if ($nomor_perkara === '' || $agenda_sidang === '' || $tanggal_sidang === '' || $jam_sidang === '') {
        $_SESSION['error'] = 'Nomor perkara, agenda, tanggal, dan jam sidang wajib diisi.';
        header('Location: ' . $redirect_form);
        exit;
    }

    if ($aksi === 'tambah') {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO jadwal_sidang
            (nomor_perkara, pihak_terkait, agenda_sidang, ruang_sidang, tanggal_sidang, jam_sidang, majelis_hakim, panitera, status_sidang)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssssss", $nomor_perkara, $pihak_terkait, $agenda_sidang, $ruang_sidang, $tanggal_sidang, $jam_sidang, $majelis_hakim, $panitera, $status_sidang);
        $pesan_sukses = 'Jadwal sidang berhasil ditambahkan.';
    } else {
        if ($id_jadwal <= 0) {
            $_SESSION['error'] = 'Data jadwal sidang tidak valid.';
            header('Location: ' . BASE_URL . '/admin/jadwal-sidang.php');
            exit;
        }
        $stmt = mysqli_prepare($koneksi, "UPDATE jadwal_sidang SET
            nomor_perkara = ?, pihak_terkait = ?, agenda_sidang = ?, ruang_sidang = ?, tanggal_sidang = ?, jam_sidang = ?, majelis_hakim = ?, panitera = ?, status_sidang = ?
            WHERE id_jadwal = ?");
        mysqli_stmt_bind_param($stmt, "sssssssssi", $nomor_perkara, $pihak_terkait, $agenda_sidang, $ruang_sidang, $tanggal_sidang, $jam_sidang, $majelis_hakim, $panitera, $status_sidang, $id_jadwal);
        $pesan_sukses = 'Jadwal sidang berhasil diperbarui.';
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = $pesan_sukses;
    } else {
        $_SESSION['error'] = 'Gagal menyimpan jadwal sidang.';
    }
    mysqli_stmt_close($stmt);
    header('Location: ' . BASE_URL . '/admin/jadwal-sidang.php');
    exit;
}

if ($aksi === 'hapus') {
    $id_jadwal = (int) ($_GET['id'] ?? 0);

    if ($id_jadwal > 0) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM jadwal_sidang WHERE id_jadwal = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_jadwal);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Jadwal sidang berhasil dihapus.';
        } else {
            $_SESSION['error'] = 'Gagal menghapus jadwal sidang.';
        }
        mysqli_stmt_close($stmt);
    }
    header('Location: ' . BASE_URL . '/admin/jadwal-sidang.php');
    exit;
}

header('Location: ' . BASE_URL . '/admin/jadwal-sidang.php');
exit;
