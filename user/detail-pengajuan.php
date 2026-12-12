<?php
require_once dirname(__DIR__) . '/includes/surat.php';
requireRole('user', '/auth/login-user.php');
$petugas = false;
require dirname(__DIR__) . '/includes/detail-surat.php';
