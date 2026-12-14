<?php
require __DIR__ . '/../includes/auth.php';
require_login();

$stat = q('SELECT (SELECT COUNT(*) FROM events) AS ev,
                  (SELECT COALESCE(SUM(qty),0) FROM orders) AS tiket,
                  (SELECT COALESCE(SUM(total),0) FROM orders) AS omzet,
                  (SELECT COUNT(*) FROM orders) AS pesanan')->fetch();

$events = q('SELECT e.name, e.event_date, e.location, COALESCE(SUM(t.quota),0) AS quota, COALESCE(SUM(t.sold),0) AS sold
             FROM events e LEFT JOIN ticket_types t ON t.event_id = e.id
             GROUP BY e.id, e.name, e.event_date, e.location ORDER BY e.event_date LIMIT 5')->fetchAll();

$next = q('SELECT e.name, e.event_date, e.location, COALESCE(SUM(t.quota),0) AS quota, COALESCE(SUM(t.sold),0) AS sold
           FROM events e LEFT JOIN ticket_types t ON t.event_id = e.id WHERE e.event_date >= CURDATE()
           GROUP BY e.id, e.name, e.event_date, e.location ORDER BY e.event_date LIMIT 1')->fetch();
if ($next) {
    $days = (new DateTime('today'))->diff(new DateTime($next['event_date']))->days;
    $daysLabel = $days === 0 ? 'Hari ini' : 'H-' . $days;
}

$orders = q('SELECT o.code, o.buyer_name, o.qty, o.total, e.name AS event_name, t.name AS type_name
             FROM orders o JOIN ticket_types t ON t.id = o.ticket_type_id JOIN events e ON e.id = t.event_id
             ORDER BY o.id DESC LIMIT 5')->fetchAll();

$cards = [
    ['Event',         $stat['ev'],            'bi-calendar-event'],
    ['Tiket terjual', $stat['tiket'],         'bi-ticket-perforated'],
    ['Pesanan',       $stat['pesanan'],       'bi-receipt'],
    ['Pendapatan',    rupiah($stat['omzet']), 'bi-cash-coin'],
];
$title = 'Dashboard'; $active = 'dashboard'; $subtitle = 'Ringkasan penjualan dan kuota tiket';
require __DIR__ . '/../includes/header.php';
?>
<section class="ticket mb-4">
  <div class="ticket-main d-flex flex-column justify-content-between gap-4">
    <span class="pill align-self-start"><i class="bi bi-calendar-event me-1"></i>Event terdekat</span>
    <div>
      <h2 class="mb-2"><?= $next ? e($next['name']) : 'Belum ada event mendatang' ?></h2>
      <div class="opacity-75"><?= $next ? e($next['location']) . ', ' . date('d-m-Y', strtotime($next['event_date'])) : 'Tambahkan event supaya penjualan bisa dimulai.' ?></div>
    </div>
    <div><a class="btn btn-light" href="<?= $next ? 'orders/form.php' : 'events/form.php' ?>"><?= $next ? 'Buat pesanan' : 'Tambah event' ?></a></div>
  </div>
  <div class="ticket-stub d-flex flex-column justify-content-between gap-4">
    <div>
      <div class="display days"><?= $next ? $daysLabel : '-' ?></div>
      <div class="mt-2 fw-medium"><?= $next ? 'Sisa ' . (int)($next['quota'] - $next['sold']) . ' dari ' . (int)$next['quota'] . ' tiket' : 'Belum ada tiket' ?></div>
    </div>
    <div class="barcode"></div>
  </div>
</section>

<div class="strip">
  <?php foreach ($cards as [$label, $value, $icon]): ?>
    <div><div class="small text-secondary mb-1"><i class="bi <?= $icon ?> me-1"></i><?= $label ?></div><div class="num"><?= e($value) ?></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card h-100"><div class="card-body">
      <h2 class="h5 mb-3">Sisa kuota per event</h2>
      <?php if (!$events): ?><p class="text-secondary mb-0">Belum ada event. Tambahkan event pertama di menu Event.</p><?php endif; ?>
      <?php foreach ($events as $ev):
        $sisa = $ev['quota'] - $ev['sold'];
        $pct  = $ev['quota'] > 0 ? round($sisa / $ev['quota'] * 100) : 0; ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span class="fw-semibold"><?= e($ev['name']) ?></span>
            <span class="text-secondary">sisa <?= (int)$sisa ?> dari <?= (int)$ev['quota'] ?></span>
          </div>
          <div class="progress"><div class="progress-bar quota-bar" data-pct="<?= $pct ?>"></div></div>
        </div>
      <?php endforeach; ?>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100"><div class="card-body">
      <h2 class="h5 mb-3">Pesanan terbaru</h2>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Kode</th><th>Pembeli</th><th>Event</th><th class="text-end">Jumlah</th><th class="text-end">Total</th></tr></thead>
          <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td class="text-nowrap"><?= code_chip($o['code']) ?></td>
              <td><?= e($o['buyer_name']) ?></td>
              <td><?= e($o['event_name']) ?> <span class="text-secondary small">(<?= e($o['type_name']) ?>)</span></td>
              <td class="text-end"><?= (int)$o['qty'] ?></td>
              <td class="text-end"><?= rupiah($o['total']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$orders): ?><tr><td colspan="5" class="text-secondary">Belum ada pesanan.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div></div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
