<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Edit Kontestan';
$s = $db->prepare('SELECT * FROM kontestan WHERE id=?');
$id = (int)($_GET['id'] ?? 0);
$s->bind_param('i', $id); $s->execute();
$k = $s->get_result()->fetch_assoc();
if (!$k) { flash('danger', 'Data tidak ditemukan.'); redirect('kontestan.php'); }
$edit = true;
include __DIR__ . '/_form-kontestan.php';
