<?php
// Konfigurasi Duitku. DS... = akun sandbox. Untuk produksi: ubah DUITKU_SANDBOX ke false dan pakai kode/API key produksi.
const DUITKU_MERCHANT = 'DS39596';
const DUITKU_API_KEY  = '6c0caea8fe7a069e6d8b0e63bdd8cbf4';
const DUITKU_SANDBOX  = true;
const HARGA_VOTE      = 5000; // Rp per suara

function duitku_host() { return DUITKU_SANDBOX ? 'https://api-sandbox.duitku.com' : 'https://api-prod.duitku.com'; }

function duitku_post($path, array $body, array $extraHeaders = []) {
    $ch = curl_init(duitku_host() . $path);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $extraHeaders),
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res ? json_decode($res, true) : null;
}

// Buat invoice (Duitku POP) -> array berisi paymentUrl & reference
function duitku_create_invoice($orderId, $amount, $produk, $email, $nama, $callbackUrl, $returnUrl) {
    $ts = (string)round(microtime(true) * 1000);
    return duitku_post('/api/merchant/createInvoice', [
        'paymentAmount' => $amount,
        'merchantOrderId' => $orderId,
        'productDetails' => $produk,
        'email' => $email,
        'customerVaName' => $nama,
        'callbackUrl' => $callbackUrl,
        'returnUrl' => $returnUrl,
        'expiryPeriod' => 60,
    ], [
        'x-duitku-signature: ' . hash('sha256', DUITKU_MERCHANT . $ts . DUITKU_API_KEY),
        'x-duitku-timestamp: ' . $ts,
        'x-duitku-merchantcode: ' . DUITKU_MERCHANT,
    ]);
}

// Cek status transaksi ke Duitku. statusCode '00' = sukses
function duitku_status($orderId) {
    return duitku_post('/webapi/api/merchant/transactionStatus', [
        'merchantCode' => DUITKU_MERCHANT,
        'merchantOrderId' => $orderId,
        'signature' => md5(DUITKU_MERCHANT . $orderId . DUITKU_API_KEY),
    ]);
}

// Tandai pembayaran lunas & catat suara (idempotent, aman dipanggil berulang)
function finalisasi_pembayaran($orderId) {
    global $db;
    $db->begin_transaction();
    try {
        $s = $db->prepare('SELECT * FROM pembayaran WHERE order_id=? FOR UPDATE');
        $s->bind_param('s', $orderId); $s->execute();
        $p = $s->get_result()->fetch_assoc();
        if (!$p || $p['status'] === 'paid') { $db->commit(); return; }
        $s = $db->prepare('INSERT IGNORE INTO voting (user_id,kontestan_id,kategori) VALUES (?,?,?)');
        $s->bind_param('iis', $p['user_id'], $p['kontestan_id'], $p['kategori']); $s->execute();
        $s = $db->prepare("UPDATE pembayaran SET status='paid' WHERE order_id=?");
        $s->bind_param('s', $orderId); $s->execute();
        $db->commit();
    } catch (Throwable $e) { $db->rollback(); throw $e; }
}
