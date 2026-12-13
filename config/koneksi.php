<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
define('BASE', '/voting_kakang_senduk');
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
function csrf_ok() { return hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? ''); }

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'db_voting_kakang_senduk');
$db->set_charset('utf8mb4');
// Buat tabel pembayaran otomatis jika belum ada
$db->query("CREATE TABLE IF NOT EXISTS pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(50) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  kontestan_id INT NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  jumlah INT NOT NULL,
  reference VARCHAR(100) DEFAULT NULL,
  status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE CASCADE
)");

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($u) { header('Location: ' . $u); exit; }
function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }

function require_login() {
    if (empty($_SESSION['user'])) { flash('warning', 'Silakan login terlebih dahulu.'); redirect(BASE . '/auth/login.php'); }
}
function require_admin() {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') redirect(BASE . '/auth/login.php');
}
function periode_aktif() {
    global $db;
    return $db->query("SELECT * FROM periode_voting WHERE status='Aktif' AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai ORDER BY id DESC LIMIT 1")->fetch_assoc();
}
function foto_url($f) { return $f ? BASE . '/uploads/' . e($f) : ''; }
function foto_tag($k, $cls = '') {
    if ($k['foto']) return '<img src="' . foto_url($k['foto']) . '" class="' . $cls . '" alt="' . e($k['nama']) . '">';
    return '<div class="foto-ph ' . $cls . '">' . e($k['nomor_peserta']) . '</div>';
}
// Upload foto, return nama file atau null; throw Exception jika invalid
function upload_foto($file) {
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Upload gagal.');
    if ($file['size'] > 2 * 1024 * 1024) throw new Exception('Ukuran foto maksimal 2 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new Exception('Format foto harus JPG/PNG/WEBP.');
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name);
    return $name;
}
