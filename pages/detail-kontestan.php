<?php
$judul = 'Detail Kontestan';
include __DIR__ . '/../includes/header.php';
$st = $db->prepare('SELECT * FROM kontestan WHERE id=?');
$id = (int)($_GET['id'] ?? 0);
$st->bind_param('i', $id);
$st->execute();
$k = $st->get_result()->fetch_assoc();
if (!$k) { echo '<div class="alert alert-warning">Kontestan tidak ditemukan.</div>'; include __DIR__ . '/../includes/footer.php'; exit; }
?>
<div class="row g-4">
 <div class="col-md-4"><div class="card card-k"><?= foto_tag($k) ?></div></div>
 <div class="col-md-8">
  <span class="badge bg-<?= $k['kategori'] === 'Kakang' ? 'primary' : 'danger' ?>"><?= e($k['kategori']) ?> No. <?= e($k['nomor_peserta']) ?></span>
  <h2 class="mt-2"><?= e($k['nama']) ?></h2>
  <table class="table table-sm">
   <tr><th width="35%">Tempat, Tanggal Lahir</th><td><?= e($k['tempat_tgl_lahir'] ?: '-') ?></td></tr>
   <tr><th>Asal Sekolah/Instansi</th><td><?= e($k['asal_instansi']) ?></td></tr>
   <tr><th>Visi</th><td><?= nl2br(e($k['visi'])) ?></td></tr>
   <tr><th>Misi</th><td><?= nl2br(e($k['misi'])) ?></td></tr>
   <tr><th>Prestasi</th><td><?= nl2br(e($k['prestasi'])) ?></td></tr>
   <tr><th>Deskripsi</th><td><?= nl2br(e($k['deskripsi'])) ?></td></tr>
  </table>
  <a href="kontestan.php" class="btn btn-outline-secondary">Kembali</a>
  <a href="voting.php?kategori=<?= $k['kategori'] ?>&pilih=<?= $k['id'] ?>" class="btn btn-ks">Vote</a>
 </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
