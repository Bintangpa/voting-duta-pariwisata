<?php
// Form & proses bersama untuk tambah/edit. Variabel: $k (data lama atau array kosong), $edit (bool)
$f = ['nomor_peserta', 'nama', 'kategori', 'asal_instansi', 'tempat_tgl_lahir', 'visi', 'misi', 'prestasi', 'deskripsi'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_ok()) throw new Exception('Token tidak valid.');
        $d = [];
        foreach ($f as $x) $d[$x] = trim($_POST[$x] ?? '');
        if ($d['nama'] === '' || $d['nomor_peserta'] === '') throw new Exception('Nomor dan nama wajib diisi.');
        if (!in_array($d['kategori'], ['Kakang', 'Senduk'])) throw new Exception('Kategori tidak valid.');
        $foto = upload_foto($_FILES['foto'] ?? []);
        if ($edit) {
            if ($foto) {
                if ($k['foto']) @unlink(__DIR__ . '/../uploads/' . $k['foto']);
            } else $foto = $k['foto'];
            $s = $db->prepare('UPDATE kontestan SET nomor_peserta=?,nama=?,kategori=?,asal_instansi=?,tempat_tgl_lahir=?,visi=?,misi=?,prestasi=?,deskripsi=?,foto=? WHERE id=?');
            $s->bind_param('ssssssssssi', ...array_merge(array_values($d), [$foto, $k['id']]));
            $msg = 'Data kontestan diperbarui.';
        } else {
            $s = $db->prepare('INSERT INTO kontestan (nomor_peserta,nama,kategori,asal_instansi,tempat_tgl_lahir,visi,misi,prestasi,deskripsi,foto) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $s->bind_param('ssssssssss', ...array_merge(array_values($d), [$foto]));
            $msg = 'Kontestan ditambahkan.';
        }
        $s->execute();
        flash('success', $msg);
        redirect('kontestan.php');
    } catch (Exception $ex) { $err = $ex->getMessage(); $k = array_merge($k, $_POST); }
}
include __DIR__ . '/../includes/header.php';
?>
<h3><?= $edit ? 'Edit' : 'Tambah' ?> Kontestan</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card card-k p-4">
 <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
 <div class="row g-3">
  <div class="col-md-3"><label class="form-label">Nomor Peserta</label><input name="nomor_peserta" class="form-control" value="<?= e($k['nomor_peserta'] ?? '') ?>" required></div>
  <div class="col-md-5"><label class="form-label">Nama</label><input name="nama" class="form-control" value="<?= e($k['nama'] ?? '') ?>" required></div>
  <div class="col-md-4"><label class="form-label">Kategori</label><select name="kategori" class="form-select">
   <?php foreach (['Kakang', 'Senduk'] as $c): ?><option <?= ($k['kategori'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Asal Sekolah/Instansi</label><input name="asal_instansi" class="form-control" value="<?= e($k['asal_instansi'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Tempat, Tanggal Lahir</label><input name="tempat_tgl_lahir" class="form-control" value="<?= e($k['tempat_tgl_lahir'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Visi</label><textarea name="visi" class="form-control" rows="3"><?= e($k['visi'] ?? '') ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Misi</label><textarea name="misi" class="form-control" rows="3"><?= e($k['misi'] ?? '') ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Prestasi</label><textarea name="prestasi" class="form-control" rows="3"><?= e($k['prestasi'] ?? '') ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= e($k['deskripsi'] ?? '') ?></textarea></div>
  <div class="col-12"><label class="form-label">Foto (JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="foto" accept="image/*" class="form-control">
   <?php if ($edit && $k['foto']): ?><img src="<?= foto_url($k['foto']) ?>" height="80" class="mt-2 rounded"><?php endif; ?></div>
 </div>
 <div class="mt-3"><button class="btn btn-ks">Simpan</button> <a href="kontestan.php" class="btn btn-outline-secondary">Batal</a></div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
