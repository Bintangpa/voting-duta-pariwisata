<?php
$judul = 'Beranda';
include __DIR__ . '/../includes/header.php';
$p = $db->query("SELECT * FROM periode_voting ORDER BY (status='Aktif') DESC, id DESC LIMIT 1")->fetch_assoc();
$aktif = periode_aktif();
?>
<div class="hero text-center mb-4">
 <div style="font-size:3rem">🏛️</div>
 <h1 class="fw-bold">Pemilihan Kakang Senduk Ponorogo</h1>
 <p class="lead">Duta Wisata Kabupaten Ponorogo. Kenali kontestan, berikan suaramu, dan pantau klasemen sementara.</p>
 <div class="d-flex gap-2 justify-content-center flex-wrap">
  <a href="kontestan.php" class="btn btn-light btn-lg">Lihat Kontestan</a>
  <a href="voting.php" class="btn btn-warning btn-lg">Voting Sekarang</a>
  <a href="klasemen.php" class="btn btn-outline-light btn-lg">Klasemen</a>
 </div>
</div>
<div class="card card-k p-4">
 <h5>Jadwal Voting</h5>
 <?php if ($p): ?>
  <p class="mb-1"><b><?= e($p['nama_periode']) ?></b></p>
  <p class="mb-1"><?= date('d M Y H:i', strtotime($p['tanggal_mulai'])) ?> s/d <?= date('d M Y H:i', strtotime($p['tanggal_selesai'])) ?></p>
  <span class="badge bg-<?= $aktif ? 'success' : 'secondary' ?>"><?= $aktif ? 'Voting Dibuka' : 'Voting Ditutup' ?></span>
 <?php else: ?><p class="text-muted mb-0">Jadwal belum tersedia.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
