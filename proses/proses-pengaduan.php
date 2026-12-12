<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('user', '/auth/login-user.php');
cekPostAduan();
require_once dirname(__DIR__) . '/config/koneksi.php';

if (!isset($_SESSION['form_aduan']) || $_SESSION['form_aduan'] !== ($_POST['form_id'] ?? null)) {
    tujuanAduan('/user/pengaduan.php');
}
$nama = trim($_POST['nama_pelapor'] ?? '');
$hp = trim($_POST['no_hp'] ?? '');
$judul = trim($_POST['judul_pengaduan'] ?? '');
$isi = trim($_POST['isi_pengaduan'] ?? '');
$_SESSION['isian_aduan'] = ['nama_pelapor' => $nama, 'no_hp' => $hp, 'judul_pengaduan' => $judul, 'isi_pengaduan' => $isi];
if ($nama === '' || $hp === '' || $judul === '' || $isi === '') {
    $_SESSION['error'] = 'Lengkapi nama, nomor HP, judul, dan isi pengaduan.';
    tujuanAduan('/user/buat-pengaduan.php');
}
if (mb_strlen($nama) > 100 || mb_strlen($hp) > 20 || mb_strlen($judul) > 150 || strlen($isi) > 65535) {
    $_SESSION['error'] = 'Isian terlalu panjang. Periksa kembali laporan Anda.';
    tujuanAduan('/user/buat-pengaduan.php');
}

$awalan = 'ADU-' . date('Ymd') . '-';
for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
    try {
        $urutan = $koneksi->execute_query(
            "SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(kode_pengaduan, '-', -1) AS UNSIGNED)), 0) + 1
             FROM pengaduan WHERE kode_pengaduan LIKE ?", [$awalan . '%']
        )->fetch_row()[0];
        $kode = $awalan . str_pad($urutan, 4, '0', STR_PAD_LEFT);
        $koneksi->execute_query(
            "INSERT INTO pengaduan (kode_pengaduan, id_user, nama_pelapor, no_hp, judul_pengaduan, isi_pengaduan, status_pengaduan)
             VALUES (?, ?, ?, ?, ?, ?, 'Menunggu Verifikasi')", [$kode, $_SESSION['id_user'], $nama, $hp, $judul, $isi]
        );
        $_SESSION['bukti_aduan'] = ['id' => $koneksi->insert_id, 'kode' => $kode];
        unset($_SESSION['form_aduan'], $_SESSION['isian_aduan']);
        tujuanAduan('/user/pengaduan.php');
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() !== 1062) {
            error_log('Gagal menyimpan pengaduan: ' . $e->getCode());
            break;
        }
    }
}
$_SESSION['error'] = 'Pengaduan belum tersimpan. Silakan kirim kembali.';
tujuanAduan('/user/buat-pengaduan.php');
