<?php
require_once dirname(__DIR__) . '/includes/pengaduan.php';
requireRole('user', '/auth/login-user.php');
$petugas = false;
require dirname(__DIR__) . '/includes/detail-pengaduan.php';
