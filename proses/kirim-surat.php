<?php
require_once dirname(__DIR__) . '/includes/surat.php';
requireRole('user', '/auth/login-user.php');
periksaPostSurat();
require_once dirname(__DIR__) . '/config/koneksi.php';
$id = (int) ($_POST['id_layanan'] ?? 0);
if (!isset($_SESSION['form_surat'][$id]) || $_SESSION['form_surat'][$id] !== ($_POST['form_id'] ?? null)) {
    kembaliSurat('/user/status-pengajuan.php');
}
$prefix = 'PNG-' . date('Ymd') . '-';
for ($coba = 1; $coba <= 5; $coba++) {
    $koneksi->begin_transaction();
    try {
        $config = $koneksi->execute_query("SELECT s.* FROM layanan_surat s JOIN layanan l USING(id_layanan)
            WHERE id_layanan=? AND l.status='aktif' FOR SHARE", [$id])->fetch_assoc();
        if (!$config) { throw new DomainException('Layanan surat tidak tersedia.'); }
        $syarat = daftarSyaratSurat($config);
        if (hash('sha256', serialize($syarat)) !== ($_POST['syarat'] ?? '')) {
            throw new DomainException('Persyaratan berubah. Periksa daftar dokumen terbaru.');
        }
        $nama = trim($_POST['nama_pemohon'] ?? '');
        $ktp = trim($_POST['no_identitas'] ?? '');
        $hp = trim($_POST['no_hp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $keperluan = trim($_POST['keterangan'] ?? '');
        if ($nama === '' || $hp === '' || $alamat === '' || $keperluan === '' || mb_strlen($nama)>100 || mb_strlen($ktp)>30 || mb_strlen($hp)>20) {
            throw new DomainException('Periksa kembali data pemohon dan keperluan.');
        }
        $urutan = $koneksi->execute_query("SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(kode_pengajuan,'-',-1) AS UNSIGNED)),0)+1
            FROM pengajuan_layanan WHERE kode_pengajuan LIKE ?", [$prefix . '%'])->fetch_row()[0];
        $kode = $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
        $koneksi->execute_query('INSERT INTO pengajuan_layanan (kode_pengajuan,id_user,id_layanan,nama_pemohon,no_identitas,no_hp,alamat,keterangan) VALUES (?,?,?,?,?,?,?,?)',
            [$kode, $_SESSION['id_user'], $id, $nama, $ktp, $hp, $alamat, $keperluan]);
        $pengajuan = $koneksi->insert_id;
        $koneksi->execute_query('INSERT INTO proses_surat(id_pengajuan) VALUES (?)', [$pengajuan]);
        foreach ($syarat as $i => $item) {
            $file = bacaUnggahanSurat('berkas_' . $i, $item['wajib']);
            $koneksi->execute_query('INSERT INTO berkas_surat(id_pengajuan,label,wajib,nama_file,mime,isi) VALUES(?,?,?,?,?,?)',
                [$pengajuan,$item['label'],(int) $item['wajib'],$file['nama'] ?? null,$file['mime'] ?? null,$file['isi'] ?? null]);
        }
        $koneksi->commit();
        unset($_SESSION['form_surat'][$id]);
        $_SESSION['success'] = 'Permohonan berhasil dikirim.';
        kembaliSurat('/user/detail-pengajuan.php?id=' . $pengajuan);
    } catch (Throwable $e) {
        $koneksi->rollback();
        if ($e instanceof mysqli_sql_exception && in_array($e->getCode(), [1062,1213], true) && $coba < 5) { continue; }
        $_SESSION['error'] = $e instanceof DomainException ? $e->getMessage() : 'Permohonan belum tersimpan. Silakan coba lagi.';
        kembaliSurat('/user/ajukan-layanan.php?id_layanan=' . $id);
    }
}
