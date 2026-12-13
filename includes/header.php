<?php
require_once __DIR__ . '/../config/koneksi.php';
$u = $_SESSION['user'] ?? null;
$admin = !empty($admin_area);
?><!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Kakang Senduk Ponorogo') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= BASE ?>/assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark nav-ks sticky-top">
 <div class="container">
  <a class="navbar-brand fw-bold" href="<?= BASE ?>/pages/index.php">🏛️ Kakang Senduk</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nv">
   <ul class="navbar-nav me-auto">
   <?php if ($admin): ?>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/dashboard.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/kontestan.php">Kontestan</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/pemilih.php">Pemilih</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/periode.php">Periode</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/hasil-voting.php">Hasil</a></li>
   <?php else: ?>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/pages/index.php">Beranda</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/pages/kontestan.php">Kontestan</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/pages/voting.php">Voting</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/pages/klasemen.php">Klasemen</a></li>
   <?php endif; ?>
   </ul>
   <div class="d-flex gap-2 align-items-center text-white">
   <?php if ($u): ?>
     <span class="small">Halo, <?= e($u['nama']) ?></span>
     <?php if ($u['role'] === 'admin' && !$admin): ?><a class="btn btn-sm btn-warning" href="<?= BASE ?>/admin/dashboard.php">Admin</a><?php endif; ?>
     <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>/auth/logout.php">Logout</a>
   <?php else: ?>
     <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>/auth/login.php">Login</a>
     <a class="btn btn-sm btn-warning" href="<?= BASE ?>/auth/register.php">Daftar</a>
   <?php endif; ?>
   </div>
  </div>
 </div>
</nav>
<main class="container py-4">
<?php if (!empty($_SESSION['flash'])): [$t, $m] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
 <div class="alert alert-<?= e($t) ?> alert-dismissible fade show"><?= e($m) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
