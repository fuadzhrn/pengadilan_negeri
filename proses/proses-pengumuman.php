<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireRole('admin', '/auth/login-admin.php');
require_once dirname(__DIR__) . '/config/koneksi.php';

$aksi = $_GET['aksi'] ?? '';

function simpanGambarPengumuman() {
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'nama_file' => null];
    }

    if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'pesan' => 'Gagal mengunggah gambar. Silakan coba lagi.'];
    }

    if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'pesan' => 'Ukuran gambar maksimal 2MB.'];
    }

    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $allowed_mime = ['image/jpeg', 'image/png'];
    $mime = mime_content_type($_FILES['gambar']['tmp_name']);

    if (!in_array($ext, $allowed_ext, true) || !in_array($mime, $allowed_mime, true)) {
        return ['ok' => false, 'pesan' => 'Format gambar tidak diizinkan. Gunakan JPG, JPEG, atau PNG.'];
    }

    $nama_file = 'PNG-' . date('Ymd') . '-' . uniqid() . '.' . $ext;
    $upload_path = dirname(__DIR__) . '/assets/img/pengumuman/' . $nama_file;

    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
        return ['ok' => false, 'pesan' => 'Gagal menyimpan gambar. Silakan coba lagi.'];
    }

    return ['ok' => true, 'nama_file' => $nama_file];
}

if ($aksi === 'tambah') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $status = ($_POST['status'] ?? 'publish') === 'draft' ? 'draft' : 'publish';

    if ($judul === '' || $isi === '') {
        $_SESSION['error'] = 'Judul dan isi pengumuman wajib diisi.';
        header('Location: ' . BASE_URL . '/admin/tambah-pengumuman.php');
        exit;
    }

    $upload = simpanGambarPengumuman();
    if (!$upload['ok']) {
        $_SESSION['error'] = $upload['pesan'];
        header('Location: ' . BASE_URL . '/admin/tambah-pengumuman.php');
        exit;
    }
    $gambar = $upload['nama_file'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO pengumuman (judul, isi, gambar, status) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $judul, $isi, $gambar, $status);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Pengumuman berhasil ditambahkan.';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan pengumuman.';
    }
    mysqli_stmt_close($stmt);
    header('Location: ' . BASE_URL . '/admin/pengumuman.php');
    exit;
}

if ($aksi === 'edit') {
    $id_pengumuman = (int) ($_GET['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $status = ($_POST['status'] ?? 'publish') === 'draft' ? 'draft' : 'publish';

    if ($id_pengumuman <= 0) {
        $_SESSION['error'] = 'Data pengumuman tidak valid.';
        header('Location: ' . BASE_URL . '/admin/pengumuman.php');
        exit;
    }

    if ($judul === '' || $isi === '') {
        $_SESSION['error'] = 'Judul dan isi pengumuman wajib diisi.';
        header('Location: ' . BASE_URL . '/admin/edit-pengumuman.php?id=' . $id_pengumuman);
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "SELECT gambar FROM pengumuman WHERE id_pengumuman = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_pengumuman);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    $upload = simpanGambarPengumuman();
    if (!$upload['ok']) {
        $_SESSION['error'] = $upload['pesan'];
        header('Location: ' . BASE_URL . '/admin/edit-pengumuman.php?id=' . $id_pengumuman);
        exit;
    }

    $gambar = $existing['gambar'] ?? null;
    if ($upload['nama_file'] !== null) {
        if (!empty($existing['gambar'])) {
            $old_path = dirname(__DIR__) . '/assets/img/pengumuman/' . $existing['gambar'];
            if (is_file($old_path)) {
                unlink($old_path);
            }
        }
        $gambar = $upload['nama_file'];
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE pengumuman SET judul = ?, isi = ?, gambar = ?, status = ? WHERE id_pengumuman = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $judul, $isi, $gambar, $status, $id_pengumuman);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Pengumuman berhasil diperbarui.';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui pengumuman.';
    }
    mysqli_stmt_close($stmt);
    header('Location: ' . BASE_URL . '/admin/pengumuman.php');
    exit;
}

if ($aksi === 'hapus') {
    $id_pengumuman = (int) ($_GET['id'] ?? 0);

    if ($id_pengumuman > 0) {
        $stmt = mysqli_prepare($koneksi, "SELECT gambar FROM pengumuman WHERE id_pengumuman = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_pengumuman);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($koneksi, "DELETE FROM pengumuman WHERE id_pengumuman = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_pengumuman);
        if (mysqli_stmt_execute($stmt)) {
            if (!empty($existing['gambar'])) {
                $old_path = dirname(__DIR__) . '/assets/img/pengumuman/' . $existing['gambar'];
                if (is_file($old_path)) {
                    unlink($old_path);
                }
            }
            $_SESSION['success'] = 'Pengumuman berhasil dihapus.';
        } else {
            $_SESSION['error'] = 'Gagal menghapus pengumuman.';
        }
        mysqli_stmt_close($stmt);
    }
    header('Location: ' . BASE_URL . '/admin/pengumuman.php');
    exit;
}

header('Location: ' . BASE_URL . '/admin/pengumuman.php');
exit;
