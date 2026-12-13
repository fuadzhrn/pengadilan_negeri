<?php
require_once dirname(__DIR__) . '/config/auth.php';
requireLogin();
require_once dirname(__DIR__) . '/config/koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$jenis = $_GET['jenis'] ?? '';
switch ($jenis) {
    case 'berkas':
        $sql = 'SELECT b.isi, b.mime, COALESCE(b.nama_file,d.nama_dokumen) AS nama, d.file_dokumen AS lokasi
            FROM berkas_surat b JOIN pengajuan_layanan p ON p.id_pengajuan=b.id_pengajuan
            LEFT JOIN dokumen_pengajuan d ON d.id_dokumen=b.dokumen_lama WHERE b.id_berkas=?';
        break;
    case 'hasil':
        $sql = "SELECT s.pdf_hasil AS isi,'application/pdf' AS mime,s.nama_hasil AS nama,NULL AS lokasi
            FROM proses_surat s JOIN pengajuan_layanan p USING(id_pengajuan) WHERE s.id_pengajuan=? AND p.status_pengajuan='Selesai'";
        break;
    case 'lama':
        $sql = 'SELECT NULL AS isi,NULL AS mime,d.nama_dokumen AS nama,d.file_dokumen AS lokasi FROM dokumen_pengajuan d
            JOIN pengajuan_layanan p USING(id_pengajuan) WHERE d.id_dokumen=?';
        break;
    default:
        http_response_code(404); exit;
}
$params = [$id];
if (getUserRole() !== 'admin') {
    $sql .= ' AND p.id_user=?';
    $params[] = $_SESSION['id_user'];
}
$b = $koneksi->execute_query($sql,$params)->fetch_assoc();
if (!$b || ($b['isi'] === null && empty($b['lokasi']))) { http_response_code(404); exit; }
session_write_close();
if ($b['isi'] === null) {
    $path = dirname(__DIR__) . '/uploads/dokumen/' . basename($b['lokasi']);
    if (!is_file($path)) { http_response_code(404); exit; }
    $b['mime'] = mime_content_type($path);
}
if (!in_array($b['mime'], ['application/pdf','image/png','image/jpeg'], true)) { http_response_code(404); exit; }
header('Content-Type: ' . $b['mime']);
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
$bukaPetugas = getUserRole() === 'admin' && ($_GET['mode'] ?? '') === 'buka';
$disposisi = $jenis === 'hasil' && !$bukaPetugas ? 'attachment' : 'inline';
header("Content-Disposition: " . $disposisi . "; filename*=UTF-8''" . rawurlencode($b['nama'] ?? 'dokumen'));
if ($b['isi'] !== null) { echo $b['isi']; } else { readfile($path); }
