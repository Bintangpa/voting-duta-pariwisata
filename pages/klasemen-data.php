<?php
// Fragmen HTML klasemen (dipakai halaman klasemen & auto-refresh)
require_once __DIR__ . '/../config/koneksi.php';
foreach (['Kakang', 'Senduk'] as $kat):
    $st = $db->prepare("SELECT k.id,k.nomor_peserta,k.nama,k.foto,COUNT(v.id) AS total_suara
        FROM kontestan k LEFT JOIN voting v ON k.id=v.kontestan_id
        WHERE k.kategori=? GROUP BY k.id,k.nomor_peserta,k.nama,k.foto
        ORDER BY total_suara DESC, k.nomor_peserta");
    $st->bind_param('s', $kat); $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $total = array_sum(array_column($rows, 'total_suara'));
?>
<h4 class="mt-4">Klasemen <?= $kat ?> <small class="text-muted fs-6">Total suara masuk: <b><?= $total ?></b></small></h4>
<?php if (count($rows) >= 3): ?>
<div class="podium">
 <?php foreach ([1, 0, 2] as $i): $r = $rows[$i]; ?>
  <div class="p p<?= $i + 1 ?>">
   <div class="fs-3"><?= ['🥇', '🥈', '🥉'][$i] ?></div>
   <?= foto_tag($r, 'thumb mx-auto') ?>
   <div class="fw-bold mt-2"><?= e($r['nama']) ?></div>
   <div class="small">No. <?= e($r['nomor_peserta']) ?></div>
   <div><?= $r['total_suara'] ?> suara</div>
  </div>
 <?php endforeach; ?>
</div>
<?php endif; ?>
<div class="table-responsive card card-k"><table class="table align-middle mb-0">
 <thead><tr><th>Rank</th><th>Kontestan</th><th>Suara</th><th style="width:30%">Persentase</th></tr></thead><tbody>
 <?php foreach ($rows as $i => $r): $pct = $total ? round($r['total_suara'] / $total * 100, 1) : 0; ?>
  <tr>
   <td><b><?= $i + 1 ?></b></td>
   <td><div class="d-flex align-items-center gap-2"><?= foto_tag($r, 'thumb') ?><div><?= e($r['nama']) ?><div class="small text-muted"><?= $kat ?> <?= e($r['nomor_peserta']) ?></div></div></div></td>
   <td><?= $r['total_suara'] ?></td>
   <td><div class="progress"><div class="progress-bar bg-warning text-dark" style="width:<?= $pct ?>%"><?= $pct ?>%</div></div></td>
  </tr>
 <?php endforeach; ?>
 </tbody></table></div>
<?php endforeach; ?>
<p class="text-muted small mt-3">Diperbarui: <?= date('d M Y H:i:s') ?> WIB</p>
