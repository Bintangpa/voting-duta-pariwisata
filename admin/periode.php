<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Periode Voting';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $a = $_POST['aksi'] ?? '';
    if ($a === 'simpan') {
        $n = trim($_POST['nama_periode']); $m = str_replace('T', ' ', $_POST['tanggal_mulai']); $sl = str_replace('T', ' ', $_POST['tanggal_selesai']);
        if ($n === '' || !$m || !$sl || $sl <= $m) flash('danger', 'Data periode tidak valid (selesai harus setelah mulai).');
        else {
            $s = $db->prepare("INSERT INTO periode_voting (nama_periode,tanggal_mulai,tanggal_selesai,status) VALUES (?,?,?,'Nonaktif')");
            $s->bind_param('sss', $n, $m, $sl); $s->execute();
            flash('success', 'Periode ditambahkan.');
        }
    } elseif ($a === 'aktif' || $a === 'tutup') {
        $id = (int)$_POST['id'];
        if ($a === 'aktif') $db->query("UPDATE periode_voting SET status='Nonaktif'"); // hanya satu periode aktif
        $st = $a === 'aktif' ? 'Aktif' : 'Nonaktif';
        $s = $db->prepare('UPDATE periode_voting SET status=? WHERE id=?'); $s->bind_param('si', $st, $id); $s->execute();
        flash('success', $a === 'aktif' ? 'Voting diaktifkan.' : 'Voting ditutup.');
    } elseif ($a === 'hapus') {
        $id = (int)$_POST['id'];
        $s = $db->prepare('DELETE FROM periode_voting WHERE id=?'); $s->bind_param('i', $id); $s->execute();
        flash('success', 'Periode dihapus.');
    }
    redirect('periode.php');
}
include __DIR__ . '/../includes/header.php';
$rows = $db->query('SELECT * FROM periode_voting ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$csrf = '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
?>
<h3 class="mb-3">Periode Voting</h3>
<form method="post" class="card card-k p-3 mb-4"><?= $csrf ?><input type="hidden" name="aksi" value="simpan">
 <div class="row g-2">
  <div class="col-md-4"><input name="nama_periode" class="form-control" placeholder="Nama periode" required></div>
  <div class="col-md-3"><input type="datetime-local" name="tanggal_mulai" class="form-control" required></div>
  <div class="col-md-3"><input type="datetime-local" name="tanggal_selesai" class="form-control" required></div>
  <div class="col-md-2"><button class="btn btn-ks w-100">Tambah</button></div>
 </div>
</form>
<div class="table-responsive card card-k"><table class="table align-middle mb-0">
<thead><tr><th>Nama</th><th>Mulai</th><th>Selesai</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): ?>
<tr><td><?= e($p['nama_periode']) ?></td><td><?= e($p['tanggal_mulai']) ?></td><td><?= e($p['tanggal_selesai']) ?></td>
<td><span class="badge bg-<?= $p['status'] === 'Aktif' ? 'success' : 'secondary' ?>"><?= $p['status'] ?></span></td>
<td><form method="post" class="d-flex gap-1"><?= $csrf ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
 <?php if ($p['status'] === 'Aktif'): ?><button name="aksi" value="tutup" class="btn btn-sm btn-warning">Tutup</button>
 <?php else: ?><button name="aksi" value="aktif" class="btn btn-sm btn-success">Aktifkan</button><?php endif; ?>
 <button name="aksi" value="hapus" class="btn btn-sm btn-danger" onclick="return confirm('Hapus periode?')">Hapus</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<p class="small text-muted mt-2">Voting dapat dilakukan bila status Aktif dan waktu sekarang berada dalam rentang mulai–selesai.</p>
<?php include __DIR__ . '/../includes/footer.php'; ?>
