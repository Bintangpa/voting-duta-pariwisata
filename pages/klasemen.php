<?php
$judul = 'Klasemen';
include __DIR__ . '/../includes/header.php';
$extra_js = '<script>setInterval(()=>fetch("klasemen-data.php").then(r=>r.text()).then(h=>document.getElementById("klasemen").innerHTML=h),10000);</script>';
?>
<h3>Klasemen Sementara</h3>
<p class="text-muted small">Diperbarui otomatis setiap 10 detik.</p>
<div id="klasemen"><?php include __DIR__ . '/klasemen-data.php'; ?></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
