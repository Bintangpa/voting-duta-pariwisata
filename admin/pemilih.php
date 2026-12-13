<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Kelola Pemilih';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && isset($_POST['hapus'])) {
    $id = (int)$_POST['hapus'];
    $s = $db->prepare("DELETE FROM users WHERE id=? AND role='pemilih'"); $s->bind_param('i', $id); $s->execute();
    flash('success', 'Akun pemilih dihapus.');
    redirect('pemilih.php');
}
include __DIR__ . '/../includes/header.php';
$rows = $db->query("SELECT u.*, (SELECT COUNT(*) FROM voting v WHERE v.user_id=u.id) AS jml FROM users u WHERE role='pemilih' ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<h3 class="mb-3">Akun Pemilih</h3>
<div class="table-responsive card card-k"><table class="table mb-0">
<thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th>Sudah Vote</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $u): ?>
<tr><td><?= e($u['nama']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['no_hp']) ?></td><td><?= $u['jml'] ?>/2</td>
<td><form method="post" onsubmit="return confirm('Hapus akun ini?')"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<button name="hapus" value="<?= $u['id'] ?>" class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-muted">Belum ada pemilih.</td></tr><?php endif; ?>
</tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
