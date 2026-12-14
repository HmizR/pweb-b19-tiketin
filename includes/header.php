<?php
// Variabel yang harus diisi sebelum include: $title, $active (opsional: $subtitle)
$nav = [
    'dashboard'    => ['Dashboard',   'bi-grid-1x2-fill',      'pages/dashboard.php'],
    'events'       => ['Event',       'bi-calendar-event-fill', 'pages/events/index.php'],
    'ticket_types' => ['Jenis tiket', 'bi-ticket-perforated-fill', 'pages/ticket_types/index.php'],
    'orders'       => ['Pesanan',     'bi-receipt',            'pages/orders/index.php'],
    'reports'      => ['Laporan',     'bi-bar-chart-fill',     'pages/reports/index.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Tiketin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="shell">
  <aside class="rail d-none d-lg-flex">
    <a class="logo" href="<?= BASE_URL ?>/pages/dashboard.php"><span class="logo-mark"><i class="bi bi-ticket-perforated-fill"></i></span>Tiketin</a>
    <nav class="nav flex-column gap-1">
      <?php foreach ($nav as $key => [$label, $icon, $href]): ?>
        <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= BASE_URL . '/' . $href ?>"><i class="bi <?= $icon ?> me-2"></i><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="nav-link mt-auto" href="<?= BASE_URL ?>/logout.php" data-confirm="Keluar dari Tiketin?"><i class="bi bi-box-arrow-left me-2"></i>Keluar</a>
  </aside>
  <div class="content">
    <header class="pagehead">
      <div>
        <h1><?= e($title) ?></h1>
        <?php if (!empty($subtitle)): ?><div class="text-secondary"><?= e($subtitle) ?></div><?php endif; ?>
      </div>
      <div class="userchip"><a class="userlink" href="<?= BASE_URL ?>/pages/profile.php" title="Ganti password"><?= e($_SESSION['user']['name'] ?? '') ?></a>
        <a href="<?= BASE_URL ?>/logout.php" data-confirm="Keluar dari Tiketin?" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></a>
      </div>
    </header>
    <main>
      <?php flash(); ?>
