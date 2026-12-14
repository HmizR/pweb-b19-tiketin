<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
$valid = fn($s) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $s) ? $s : '';
$from = $valid((string)($_GET['from'] ?? '')); $to = $valid((string)($_GET['to'] ?? ''));
$rows = q('SELECT e.name, COUNT(o.id) AS pesanan, SUM(o.qty) AS tiket, SUM(o.total) AS omzet FROM orders o
           JOIN ticket_types t ON t.id = o.ticket_type_id JOIN events e ON e.id = t.event_id
           WHERE o.order_date >= ? AND o.order_date < DATE_ADD(?, INTERVAL 1 DAY)
           GROUP BY e.id, e.name ORDER BY omzet DESC', [$from ?: '2000-01-01', $to ?: '2999-12-31'])->fetchAll();
$title = 'Laporan'; $active = 'reports';
require __DIR__ . '/../../includes/header.php';
?>
<form class="row g-2 mb-3 align-items-end">
<div class="col-auto"><label class="form-label" for="from">Dari</label><input class="form-control" type="date" id="from" name="from" value="<?= e($from) ?>"></div>
<div class="col-auto"><label class="form-label" for="to">Sampai</label><input class="form-control" type="date" id="to" name="to" value="<?= e($to) ?>"></div>
<div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>
<div class="card"><div class="card-body table-responsive"><table class="table mb-0">
<tr><th>Event</th><th class="text-end">Pesanan</th><th class="text-end">Tiket</th><th class="text-end">Pendapatan</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['name']) ?></td><td class="text-end"><?= (int)$r['pesanan'] ?></td><td class="text-end"><?= (int)$r['tiket'] ?></td><td class="text-end"><?= rupiah($r['omzet']) ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="4">Tidak ada pesanan pada periode ini.</td></tr><?php endif; ?>
<tr class="fw-bold"><td>Total</td><td class="text-end"><?= array_sum(array_column($rows, 'pesanan')) ?></td><td class="text-end"><?= array_sum(array_column($rows, 'tiket')) ?></td><td class="text-end"><?= rupiah(array_sum(array_column($rows, 'omzet'))) ?></td></tr>
</table></div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
