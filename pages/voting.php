<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login();
$judul = 'Voting';
$uid = (int)$_SESSION['user']['id'];
include __DIR__ . '/../includes/header.php';

$aktif = periode_aktif();
$sudah = [];
$r = $db->query("SELECT v.kategori, k.nama, k.nomor_peserta FROM voting v JOIN kontestan k ON k.id=v.kontestan_id WHERE v.user_id=$uid");
while ($x = $r->fetch_assoc()) $sudah[$x['kategori']] = $x;
?>
<h3 class="mb-3">Voting</h3>
<?php if (!$aktif): ?><div class="alert alert-secondary">Voting saat ini ditutup.</div><?php endif; ?>
<?php foreach (['Kakang', 'Senduk'] as $kat): ?>
 <h4 class="mt-4"><?= $kat ?></h4>
 <?php if (isset($sudah[$kat])): ?>
  <div class="alert alert-success">Anda sudah memilih <b><?= e($sudah[$kat]['nama']) ?></b> (No. <?= e($sudah[$kat]['nomor_peserta']) ?>). Suara tidak dapat diubah.</div>
 <?php else:
  $st = $db->prepare('SELECT * FROM kontestan WHERE kategori=? ORDER BY nomor_peserta');
  $st->bind_param('s', $kat); $st->execute();
  $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC); ?>
  <div class="row g-3">
  <?php foreach ($rows as $k): ?>
   <div class="col-6 col-md-4 col-lg-3"><div class="card card-k h-100">
    <?= foto_tag($k) ?>
    <div class="card-body text-center">
     <div class="small text-muted">No. <?= e($k['nomor_peserta']) ?></div>
     <div class="fw-bold mb-2"><?= e($k['nama']) ?></div>
     <button class="btn btn-ks btn-sm w-100 btn-pilih" <?= $aktif ? '' : 'disabled' ?>
        data-id="<?= $k['id'] ?>" data-nama="<?= e($k['nama']) ?>" data-kat="<?= $kat ?>">Pilih</button>
    </div>
   </div></div>
  <?php endforeach; ?>
  </div>
 <?php endif; ?>
<?php endforeach; ?>

<div class="modal fade" id="konfirm" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?= BASE ?>/proses/simpan-voting.php">
 <div class="modal-header"><h5 class="modal-title">Konfirmasi Vote</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
 <div class="modal-body">
  Anda yakin memilih <b id="m-nama"></b> sebagai <b id="m-kat"></b>?<br>
  <span class="text-danger small">Suara tidak dapat diubah atau dihapus setelah disimpan.</span><br>
  <span class="small">Biaya vote: <b>Rp <?= number_format(5000, 0, ',', '.') ?></b> (dibayar via Duitku).</span>
  <input type="hidden" name="kontestan_id" id="m-id">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
 </div>
 <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-ks">Ya, Vote</button></div>
</form></div></div>
<?php
$pilih = (int)($_GET['pilih'] ?? 0);
$extra_js = '<script>
const modal = new bootstrap.Modal(document.getElementById("konfirm"));
function buka(b){document.getElementById("m-id").value=b.dataset.id;document.getElementById("m-nama").textContent=b.dataset.nama;document.getElementById("m-kat").textContent=b.dataset.kat;modal.show();}
document.querySelectorAll(".btn-pilih").forEach(b=>b.addEventListener("click",()=>buka(b)));
const auto=document.querySelector(\'.btn-pilih[data-id="' . $pilih . '"]\'); if(auto && !auto.disabled) buka(auto);
</script>';
include __DIR__ . '/../includes/footer.php'; ?>
