<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/duitku.php';
require_login();
$order = $_GET['order'] ?? '';
$uid = (int)$_SESSION['user']['id'];
$s = $db->prepare('SELECT * FROM pembayaran WHERE order_id=? AND user_id=?');
$s->bind_param('si', $order, $uid); $s->execute();
$p = $s->get_result()->fetch_assoc();
if (!$p) { flash('danger', 'Transaksi tidak ditemukan.'); redirect(BASE . '/pages/voting.php'); }

if ($p['status'] !== 'paid') {
    $st = duitku_status($order);
    if (($st['statusCode'] ?? '') === '00') finalisasi_pembayaran($order);
}
$s->execute();
$p = $s->get_result()->fetch_assoc();
if ($p['status'] === 'paid') flash('success', 'Pembayaran berhasil, voting Anda tersimpan. Terima kasih!');
else flash('warning', 'Pembayaran belum selesai. Jika sudah membayar, muat ulang halaman ini beberapa saat lagi.');
redirect(BASE . '/pages/voting.php');
