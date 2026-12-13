<?php
$judul = 'Daftar Kontestan';
include __DIR__ . '/../includes/header.php';
$kat = $_GET['kategori'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM kontestan WHERE 1';
$types = ''; $par = [];
if (in_array($kat, ['Kakang', 'Senduk'])) { $sql .= ' AND kategori=?'; $types .= 's'; $par[] = $kat; }
if ($q !== '') { $sql .= ' AND nama LIKE ?'; $types .= 's'; $par[] = "%$q%"; }
$sql .= ' ORDER BY kategori, nomor_peserta';
$st = $db->prepare($sql);
if ($par) $st->bind_param($types, ...$par);
$st->execute();
$rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$aktif = periode_aktif();
?>
<h3 class="mb-3">Daftar Kontestan</h3>
<form class="row g-2 mb-4">
 <div class="col-md-5"><input name="q" class="form-control" placeholder="Cari nama kontestan" value="<?= e($q) ?>"></div>
 <div class="col-md-3"><select name="kategori" class="form-select">
  <option value="">Semua Kategori</option>
  <?php foreach (['Kakang', 'Senduk'] as $c): ?><option <?= $kat === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
 </select></div>
 <div class="col-md-2"><button class="btn btn-ks w-100">Cari</button></div>
</form>
<div class="row g-4">
<?php foreach ($rows as $k): ?>
 <div class="col-sm-6 col-lg-4"><div class="card card-k h-100">
  <?= foto_tag($k) ?>
  <div class="card-body">
   <span class="badge bg-<?= $k['kategori'] === 'Kakang' ? 'primary' : 'danger' ?>"><?= e($k['kategori']) ?> #<?= e($k['nomor_peserta']) ?></span>
   <h5 class="mt-2 mb-0"><?= e($k['nama']) ?></h5>
   <div class="small text-muted mb-2"><?= e($k['asal_instansi']) ?></div>
   <p class="small"><?= e(mb_strimwidth($k['deskripsi'] ?? '', 0, 90, '...')) ?></p>
   <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm flex-fill" href="detail-kontestan.php?id=<?= $k['id'] ?>">Lihat Detail</a>
    <?php if ($aktif): ?><a class="btn btn-ks btn-sm flex-fill" href="voting.php?kategori=<?= $k['kategori'] ?>&pilih=<?= $k['id'] ?>">Vote</a>
    <?php else: ?><button class="btn btn-secondary btn-sm flex-fill" disabled>Voting Ditutup</button><?php endif; ?>
   </div>
  </div>
 </div></div>
<?php endforeach; if (!$rows): ?><p class="text-muted">Kontestan tidak ditemukan.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
