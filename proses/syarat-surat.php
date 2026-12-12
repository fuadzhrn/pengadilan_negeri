<?php
require_once dirname(__DIR__) . '/includes/surat.php';
requireRole('admin', '/auth/login-admin.php');
periksaPostSurat();
require_once dirname(__DIR__) . '/config/koneksi.php';
$id = (int) ($_POST['id_layanan'] ?? 0);
$config = ['dokumen_wajib'=>trim($_POST['dokumen_wajib'] ?? ''),'dokumen_opsional'=>trim($_POST['dokumen_opsional'] ?? '')];
$labels = array_column(daftarSyaratSurat($config), 'label');
if (!$labels || count($labels)>min(10,(int) ini_get('max_file_uploads')) || count(array_unique($labels))!==count($labels) || max(array_map('mb_strlen',$labels))>150) {
    $_SESSION['error'] = 'Isi 1–10 nama dokumen berbeda, maksimal 150 karakter per nama.';
} else {
    $koneksi->execute_query('UPDATE layanan_surat SET dokumen_wajib=?,dokumen_opsional=? WHERE id_layanan=?',
        [$config['dokumen_wajib'],$config['dokumen_opsional'],$id]);
    $_SESSION['success'] = 'Daftar dokumen tersimpan.';
}
kembaliSurat('/admin/edit-layanan.php?id=' . $id);
