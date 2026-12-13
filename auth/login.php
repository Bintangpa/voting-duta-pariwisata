<?php
require_once __DIR__ . '/../config/koneksi.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $db->prepare('SELECT * FROM users WHERE email=?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        redirect(BASE . ($u['role'] === 'admin' ? '/admin/dashboard.php' : '/pages/index.php'));
    }
    $err = 'Email atau password salah.';
}
$judul = 'Login';
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5">
<div class="card card-k p-4">
 <h4 class="mb-3">Login</h4>
 <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
 <form method="post">
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-ks w-100">Masuk</button>
 </form>
 <p class="mt-3 mb-0 small">Belum punya akun? <a href="register.php">Daftar</a></p>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
