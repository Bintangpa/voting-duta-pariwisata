<?php
// Dipanggil server Duitku (butuh URL publik; di localhost gunakan duitku-return.php)
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/duitku.php';
$order = $_POST['merchantOrderId'] ?? '';
$amount = $_POST['amount'] ?? '';
$sign = $_POST['signature'] ?? '';
if ($order === '' || !hash_equals(md5(DUITKU_MERCHANT . $amount . $order . DUITKU_API_KEY), $sign)) { http_response_code(400); exit('Bad signature'); }
if (($_POST['resultCode'] ?? '') === '00') {
    $s = $db->prepare('SELECT jumlah FROM pembayaran WHERE order_id=?');
    $s->bind_param('s', $order); $s->execute();
    $p = $s->get_result()->fetch_assoc();
    if ($p && (int)$p['jumlah'] === (int)$amount) finalisasi_pembayaran($order);
}
echo 'OK';
