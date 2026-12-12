<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('admin', '/auth/login-admin.php');
$petugas = true;
require dirname(__DIR__) . '/includes/detail-pengaduan.php';
