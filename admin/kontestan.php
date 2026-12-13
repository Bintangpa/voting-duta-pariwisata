<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Kelola Kontestan';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && isset($_POST['hapus'])) {
    $id = (int)$_POST['hapus'];
    $s = $db->prepare('SELECT foto FROM kontestan WHERE id=?'); $s->bind_param('i', $id); $s->execute();
    if ($r = $s->get_result()->fetch_assoc()) {
        if ($r['foto']) @unlink(__DIR__ . '/../uploads/' . $r['foto']);
        $s = $db->prepare('DELETE FROM kontestan WHERE id=?'); $s->bind_param('i', $id); $s->execute();
        flash('success', 'Kontestan dihapus (beserta suaranya).');
    }
    redirect('kontestan.php');
}
include __DIR__ . '/../includes/header.php';
$rows = $db->query('SELECT * FROM kontestan ORDER BY kategori, nomor_peserta')->fetch_all(MYSQLI_ASSOC);
?>
<div class="d-flex justify-content-between mb-3"><h3>Data Kontestan</h3><a href="tambah-kontestan.php" class="btn btn-ks">+ Tambah</a></div>
<div class="table-responsive card card-k"><table class="table align-middle mb-0">
<thead><tr><th>Foto</th><th>No</th><th>Nama</th><th>Kategori</th><th>Instansi</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $k): ?>
<tr><td><?= foto_tag($k, 'thumb') ?></td><td><?= e($k['nomor_peserta']) ?></td><td><?= e($k['nama']) ?></td><td><?= e($k['kategori']) ?></td><td><?= e($k['asal_instansi']) ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-warning" href="edit-kontestan.php?id=<?= $k['id'] ?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus kontestan ini? Suaranya ikut terhapus.')">
 <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><button name="hapus" value="<?= $k['id'] ?>" class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
