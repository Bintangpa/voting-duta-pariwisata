<?php
require_once __DIR__ . '/../config/koneksi.php';
$err = [];
$v = ['nama' => '', 'email' => '', 'no_hp' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($v['nama'] === '') $err[] = 'Nama wajib diisi.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Email tidak valid.';
    if (!preg_match('/^[0-9+]{8,20}$/', $v['no_hp'])) $err[] = 'Nomor HP tidak valid (8-20 angka).';
    if (strlen($pass) < 6) $err[] = 'Password minimal 6 karakter.';
    if (!$err) {
        $s = $db->prepare('SELECT id FROM users WHERE email=?');
        $s->bind_param('s', $v['email']);
        $s->execute();
        if ($s->get_result()->num_rows) $err[] = 'Email sudah terdaftar.';
    }
    if (!$err) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $s = $db->prepare("INSERT INTO users (nama,email,no_hp,password,role) VALUES (?,?,?,?,'pemilih')");
        $s->bind_param('ssss', $v['nama'], $v['email'], $v['no_hp'], $hash);
        $s->execute();
        flash('success', 'Registrasi berhasil, silakan login.');
        redirect('login.php');
    }
}
$judul = 'Registrasi';
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6">
<div class="card card-k p-4">
 <h4 class="mb-3">Registrasi Pemilih</h4>
 <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
 <form method="post">
  <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="nama" class="form-control" value="<?= e($v['nama']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($v['email']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Nomor HP</label><input name="no_hp" class="form-control" value="<?= e($v['no_hp']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-ks w-100">Daftar</button>
 </form>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
