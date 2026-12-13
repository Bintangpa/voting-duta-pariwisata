<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$rows = $db->query('SELECT k.kategori,k.nomor_peserta,k.nama,k.asal_instansi,COUNT(v.id) total FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id GROUP BY k.id ORDER BY k.kategori,total DESC')->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export'])) { // Excel (CSV) – bisa dibuka di Excel
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="hasil-voting.csv"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['Kategori', 'No', 'Nama', 'Instansi', 'Suara'], ';');
    foreach ($rows as $r) fputcsv($o, [$r['kategori'], $r['nomor_peserta'], $r['nama'], $r['asal_instansi'], $r['total']], ';');
    exit;
}
$admin_area = true; $judul = 'Hasil Voting';
include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Hasil Voting</h3>
 <div><a href="?export=1" class="btn btn-success btn-sm">Export Excel</a> <button onclick="print()" class="btn btn-outline-secondary btn-sm">Cetak / PDF</button></div></div>
<?php foreach (['Kakang', 'Senduk'] as $kat): $sub = array_values(array_filter($rows, fn($r) => $r['kategori'] === $kat)); $tot = array_sum(array_column($sub, 'total')); ?>
<h5 class="mt-3"><?= $kat ?> <small class="text-muted">(<?= $tot ?> suara)</small></h5>
<div class="table-responsive card card-k"><table class="table mb-0"><thead><tr><th>Rank</th><th>No</th><th>Nama</th><th>Instansi</th><th>Suara</th><th>%</th></tr></thead><tbody>
<?php foreach ($sub as $i => $r): ?><tr><td><?= $i + 1 ?></td><td><?= e($r['nomor_peserta']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['asal_instansi']) ?></td><td><?= $r['total'] ?></td><td><?= $tot ? round($r['total'] / $tot * 100, 1) : 0 ?>%</td></tr><?php endforeach; ?>
</tbody></table></div>
<?php endforeach; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
