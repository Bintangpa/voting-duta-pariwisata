<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Tambah Kontestan';
$edit = false; $k = [];
include __DIR__ . '/_form-kontestan.php';
