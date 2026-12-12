<?php
require_once dirname(__DIR__) . '/includes/surat.php';
requireLogin();
periksaPostSurat();
require_once dirname(__DIR__) . '/config/koneksi.php';

$aksi = $_POST['aksi'] ?? '';
$petugas = getUserRole() === 'admin';
if ($petugas ? !in_array($aksi, ['minta','proses','selesai','tolak'], true) : ($aksi !== 'ganti' || getUserRole() !== 'user')) {
    http_response_code(403);
    exit;
}
$id = (int) ($_POST['id'] ?? 0);
$kembali = ($petugas ? '/admin' : '/user') . '/detail-pengajuan.php?id=' . $id;
$koneksi->begin_transaction();
try {
    $sql = 'SELECT p.status_pengajuan,s.versi,s.nama_hasil FROM pengajuan_layanan p JOIN proses_surat s USING(id_pengajuan) WHERE id_pengajuan=?';
    $params = [$id];
    if (!$petugas) {
        $sql .= ' AND p.id_user=?';
        $params[] = $_SESSION['id_user'];
    }
    $p = $koneksi->execute_query($sql . ' FOR UPDATE', $params)->fetch_assoc();
    if (!$p) {
        $koneksi->rollback();
        http_response_code(404);
        exit('Pengajuan tidak ditemukan.');
    }
    if ((string) $p['versi'] !== ($_POST['versi'] ?? null)) {
        throw new DomainException('Pengajuan telah diperbarui. Periksa data terbaru sebelum melanjutkan.');
    }
    $status = $p['status_pengajuan'];
    $dapatDiperiksa = in_array($status,['Menunggu Verifikasi','Diproses'],true);
    $catatan = null;
    $pesan = 'Status pengajuan diperbarui.';
    switch ($aksi) {
        case 'minta':
            $dipilih = $_POST['pilih'] ?? [];
            if (!$dapatDiperiksa || !is_array($dipilih) || !$dipilih) {
                throw new DomainException('Pilih dokumen yang perlu diperbaiki.');
            }
            $dokumen = $koneksi->execute_query('SELECT id_berkas FROM berkas_surat WHERE id_pengajuan=?', [$id])->fetch_all(MYSQLI_ASSOC);
            $milik = array_column($dokumen, 'id_berkas');
            foreach ($dipilih as $bid) {
                if (!is_string($bid) || !ctype_digit($bid) || !in_array((int) $bid, array_map('intval',$milik), true)) {
                    throw new DomainException('Pilihan dokumen tidak valid.');
                }
                $alasan = trim($_POST['alasan'][$bid] ?? '');
                if ($alasan === '' || mb_strlen($alasan)>2000) {
                    throw new DomainException('Isi alasan untuk setiap dokumen terpilih, maksimal 2.000 karakter.');
                }
                $koneksi->execute_query('UPDATE berkas_surat SET alasan_perbaikan=? WHERE id_pengajuan=? AND id_berkas=?', [$alasan,$id,$bid]);
            }
            $status = 'Perlu Perbaikan';
            $pesan = 'Permintaan perbaikan dikirim ke pemohon.';
            break;
        case 'ganti':
            $diminta = $koneksi->execute_query('SELECT id_berkas FROM berkas_surat WHERE id_pengajuan=? AND alasan_perbaikan IS NOT NULL', [$id]);
            if ($status !== 'Perlu Perbaikan' || !$diminta->num_rows) {
                throw new DomainException('Pengajuan ini sedang tidak menunggu penggantian berkas.');
            }
            foreach ($diminta as $item) {
                $bid = $item['id_berkas'];
                $file = bacaUnggahanSurat('ganti_' . $bid, true);
                $koneksi->execute_query('UPDATE berkas_surat SET nama_file=?,mime=?,isi=?,dokumen_lama=NULL,alasan_perbaikan=NULL WHERE id_pengajuan=? AND id_berkas=?',
                    [$file['nama'],$file['mime'],$file['isi'],$id,$bid]);
                $koneksi->execute_query('INSERT INTO penggantian_berkas(id_berkas,diganti_pada) VALUES(?,NOW()) ON DUPLICATE KEY UPDATE diganti_pada=NOW()', [$bid]);
            }
            $status = 'Menunggu Verifikasi';
            $pesan = 'Perbaikan terkirim. Berkas Anda menunggu verifikasi petugas.';
            break;
        case 'proses':
            if ($status !== 'Menunggu Verifikasi') { throw new DomainException('Status permohonan telah berubah.'); }
            $status = 'Diproses';
            break;
        case 'tolak':
            if (!$dapatDiperiksa) { throw new DomainException('Status permohonan telah berubah.'); }
            $status = 'Ditolak';
            break;
        case 'selesai':
            if ($status !== 'Diproses' && !($status === 'Selesai' && !$p['nama_hasil'])) {
                throw new DomainException('Proses permohonan terlebih dahulu.');
            }
            $file = bacaUnggahanSurat('hasil', true, true);
            $koneksi->execute_query('UPDATE proses_surat SET nama_hasil=?,pdf_hasil=?,selesai_pada=NOW() WHERE id_pengajuan=?', [$file['nama'],$file['isi'],$id]);
            $status = 'Selesai';
            $pesan = 'Surat hasil sudah tersedia untuk pemohon.';
            break;
    }
    if ($petugas && isset($_POST['catatan'])) { $catatan = trim($_POST['catatan']); }
    $koneksi->execute_query('UPDATE pengajuan_layanan SET status_pengajuan=?,catatan_admin=COALESCE(?,catatan_admin) WHERE id_pengajuan=?', [$status,$catatan,$id]);
    $koneksi->execute_query('UPDATE proses_surat SET versi=versi+1 WHERE id_pengajuan=?', [$id]);
    $koneksi->commit();
    $_SESSION['success'] = $pesan;
} catch (Throwable $e) {
    $koneksi->rollback();
    $_SESSION['error'] = $e instanceof DomainException ? $e->getMessage() : 'Perubahan belum tersimpan. Silakan coba lagi.';
}
kembaliSurat($kembali);
