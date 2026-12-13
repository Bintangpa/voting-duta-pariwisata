<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/duitku.php';
require_login();
$back = BASE . '/pages/voting.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) { flash('danger', 'Permintaan tidak valid.'); redirect($back); }
$uid = (int)$_SESSION['user']['id'];
$kid = (int)($_POST['kontestan_id'] ?? 0);

if (!periode_aktif()) { flash('danger', 'Voting sedang ditutup.'); redirect($back); }

$s = $db->prepare('SELECT id, nama, kategori FROM kontestan WHERE id=?');
$s->bind_param('i', $kid); $s->execute();
$k = $s->get_result()->fetch_assoc();
if (!$k) { flash('danger', 'Kontestan tidak ditemukan.'); redirect($back); }

$s = $db->prepare('SELECT id FROM voting WHERE user_id=? AND kategori=?');
$s->bind_param('is', $uid, $k['kategori']); $s->execute();
if ($s->get_result()->num_rows) { flash('danger', 'Anda sudah memberikan suara untuk kategori ' . $k['kategori'] . '.'); redirect($back); }

$s = $db->prepare('SELECT email FROM users WHERE id=?');
$s->bind_param('i', $uid); $s->execute();
$email = $s->get_result()->fetch_assoc()['email'];

$orderId = 'VT' . $uid . '-' . time() . rand(100, 999);
$jumlah = HARGA_VOTE;
$s = $db->prepare("INSERT INTO pembayaran (order_id,user_id,kontestan_id,kategori,jumlah,status) VALUES (?,?,?,?,?,'pending')");
$s->bind_param('siisi', $orderId, $uid, $kid, $k['kategori'], $jumlah); $s->execute();

$host = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . BASE;
$res = duitku_create_invoice($orderId, $jumlah, 'Vote ' . $k['kategori'] . ' - ' . $k['nama'], $email, $_SESSION['user']['nama'],
    $host . '/proses/duitku-callback.php', $host . '/proses/duitku-return.php?order=' . urlencode($orderId));

if (empty($res['paymentUrl'])) {
    $s = $db->prepare("UPDATE pembayaran SET status='failed' WHERE order_id=?");
    $s->bind_param('s', $orderId); $s->execute();
    flash('danger', 'Gagal membuat pembayaran: ' . ($res['Message'] ?? $res['message'] ?? 'tidak ada respon dari Duitku'));
    redirect($back);
}
$ref = $res['reference'] ?? '';
$s = $db->prepare('UPDATE pembayaran SET reference=? WHERE order_id=?');
$s->bind_param('ss', $ref, $orderId); $s->execute();
redirect($res['paymentUrl']);
