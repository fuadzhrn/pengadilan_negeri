<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/helpers.php';

const STATUS_ADUAN = ['Menunggu Verifikasi', 'Diproses', 'Selesai'];

function eAduan($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tokenAduan(): string {
    return $_SESSION['csrf_aduan'] ??= bin2hex(random_bytes(32));
}

function cekPostAduan(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals(tokenAduan(), $_POST['token'])) {
        http_response_code(403);
        exit('Sesi formulir telah berakhir. Muat ulang halaman dan coba lagi.');
    }
}

function tujuanAduan(string $path): void {
    header('Location: ' . BASE_URL . $path, true, 303);
    exit;
}

function versiAduan(array $laporan): string {
    return hash('sha256', $laporan['status_pengaduan'] . "\0" . $laporan['tanggapan_admin']);
}
