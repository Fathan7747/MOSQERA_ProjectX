<?php
require_once __DIR__ . '/../config.php';
$page = $page ?? 'beranda';
$namaMasjid = pengaturan($db, 'nama_masjid', "MASJID BAITURRAHIM");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Beranda') ?> · MOSQERA - <?= e($namaMasjid) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : time() ?>">
</head>
<?php
$isPengurusUser = is_pengurus();
$isReportPage = in_array($page, ['transparansi', 'transaksi_detail'], true);
$restrictReportPrint = (!$isPengurusUser && $isReportPage);
?>
<body class="<?= $restrictReportPrint ? 'no-report-print' : '' ?>">

<header class="site-header no-print">
  <div class="nav-container">
    <a class="brand-logo" href="index.php">
      <span class="brand-title">MOSQERA</span>
      <span class="brand-tagline"><?= e($namaMasjid) ?></span>
    </a>

    <button class="nav-burger" aria-label="Buka Menu Navigasi" onclick="document.querySelector('.site-nav').classList.toggle('open')">
      Menu
    </button>

    <nav class="site-nav">
      <a href="index.php" class="nav-link <?= $page==='beranda' ? 'active' : '' ?>">Beranda</a>
      <a href="transparansi.php" class="nav-link <?= ($page==='transparansi' || $page==='kas') ? 'active' : '' ?>">Transparansi Kas</a>
      <a href="kampanye.php" class="nav-link <?= $page==='kampanye' ? 'active' : '' ?>">Kampanye Kebaikan</a>
      <a href="kegiatan.php" class="nav-link <?= in_array($page, ['kegiatan', 'jadwal']) ? 'active' : '' ?>">Jadwal & Kegiatan</a>

      <?php if (!empty($_SESSION['user'])): ?>
        <?php if ($isPengurusUser): ?>
          <a href="admin.php" class="btn" style="background:#ffffff; color:var(--primary); font-weight:700; padding:8px 16px; font-size:0.88rem; border-radius:var(--radius-sm);">Panel Pengurus</a>
        <?php else: ?>
          <span style="color:rgba(255,255,255,0.92); font-size:0.86rem; font-weight:600; padding:6px 10px; border:1px solid rgba(255,255,255,0.22); border-radius:var(--radius-sm);">Jamaah: <?= e($_SESSION['user']['nama'] ?? 'Jamaah') ?></span>
        <?php endif; ?>
        <a href="logout.php" class="admin-btn-logout" style="margin-left:4px;">Keluar</a>
      <?php else: ?>
        <a href="login.php" class="btn-login-header">Login Pengurus</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<script>window.MOSQERA_IS_PENGURUS = <?= $isPengurusUser ? 'true' : 'false' ?>;</script>
