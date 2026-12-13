<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
$admin_area = true; $judul = 'Dashboard Admin';
include __DIR__ . '/../includes/header.php';
$n = fn($sql) => (int)$db->query($sql)->fetch_row()[0];
$tk = $n('SELECT COUNT(*) FROM kontestan');
$tp = $n("SELECT COUNT(*) FROM users WHERE role='pemilih'");
$sk = $n("SELECT COUNT(*) FROM voting WHERE kategori='Kakang'");
$ss = $n("SELECT COUNT(*) FROM voting WHERE kategori='Senduk'");
$aktif = periode_aktif();
$g = $db->query('SELECT CONCAT(k.kategori," ",k.nomor_peserta," ",k.nama) lbl, COUNT(v.id) t FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id GROUP BY k.id ORDER BY k.kategori,k.nomor_peserta')->fetch_all(MYSQLI_ASSOC);
$cards = [['Total Kontestan', $tk, 'primary'], ['Total Pemilih', $tp, 'success'], ['Suara Kakang', $sk, 'info'], ['Suara Senduk', $ss, 'danger']];
?>
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3 mb-4">
<?php foreach ($cards as [$l, $v, $c]): ?>
 <div class="col-6 col-lg-3"><div class="card card-k p-3 border-start border-4 border-<?= $c ?>"><div class="text-muted small"><?= $l ?></div><div class="fs-2 fw-bold"><?= $v ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="card card-k p-3 mb-4">Status Periode Voting:
 <b class="<?= $aktif ? 'text-success' : 'text-danger' ?>"><?= $aktif ? 'AKTIF — ' . e($aktif['nama_periode']) : 'DITUTUP' ?></b>
 <a href="periode.php" class="small">Kelola</a></div>
<div class="card card-k p-3"><h5>Grafik Hasil Voting</h5><canvas id="grafik" height="100"></canvas></div>
<?php
$extra_js = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script>
new Chart(document.getElementById("grafik"),{type:"bar",data:{labels:' . json_encode(array_column($g, 'lbl')) . ',datasets:[{label:"Suara",backgroundColor:"#b8860b",data:' . json_encode(array_map('intval', array_column($g, 't'))) . '}]},options:{scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>';
include __DIR__ . '/../includes/footer.php'; ?>
