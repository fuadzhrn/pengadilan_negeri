<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/helpers.php';

function hSurat($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tokenSurat(): string {
    return $_SESSION['csrf_surat'] ??= bin2hex(random_bytes(32));
}

function periksaPostSurat(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals(tokenSurat(), $_POST['token'])) {
        http_response_code(403);
        exit('Muat ulang formulir sebelum mengirim kembali.');
    }
}

function kembaliSurat(string $path): void {
    header('Location: ' . BASE_URL . $path, true, 303);
    exit;
}

function daftarSyaratSurat(array $layanan): array {
    $daftar = [];
    foreach (['dokumen_wajib' => true, 'dokumen_opsional' => false] as $kolom => $wajib) {
        foreach (preg_split('/\R/u', $layanan[$kolom]) as $baris) {
            $label = trim($baris);
            if ($label !== '') {
                $daftar[] = ['label' => $label, 'wajib' => $wajib];
            }
        }
    }
    return $daftar;
}

function bacaUnggahanSurat(string $kolom, bool $wajib, bool $pdf = false): ?array {
    $file = $_FILES[$kolom] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($wajib) {
            throw new DomainException('Lengkapi semua dokumen yang diminta.');
        }
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] < 1 || $file['size'] > 2097152) {
        throw new DomainException('Unggahan gagal. Pilih berkas berukuran maksimal 2 MB.');
    }
    $jenis = ['pdf' => 'application/pdf'];
    if (!$pdf) {
        $jenis += ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
    }
    $nama = basename(str_replace('\\', '/', $file['name']));
    $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($jenis[$ext]) || $jenis[$ext] !== $mime || mb_strlen($nama) > 150) {
        throw new DomainException($pdf ? 'Pilih surat hasil berformat PDF dengan nama maksimal 150 karakter.' : 'Pilih PDF, JPG, atau PNG dengan nama maksimal 150 karakter.');
    }
    $isi = file_get_contents($file['tmp_name']);
    if ($isi === false) {
        throw new RuntimeException('Unggahan tidak dapat dibaca.');
    }
    return ['nama' => $nama, 'mime' => $mime, 'isi' => $isi];
}
