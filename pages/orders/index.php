<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $pdo->beginTransaction();
    $o = q('SELECT id, ticket_type_id, qty FROM orders WHERE id = ? FOR UPDATE', [(int)post('delete')])->fetch();
    if ($o) {
        q('UPDATE ticket_types SET sold = sold - ? WHERE id = ?', [$o['qty'], $o['ticket_type_id']]);
        q('DELETE FROM orders WHERE id = ?', [$o['id']]);
    }
    $pdo->commit();
    flash('Pesanan dibatalkan, kuota dikembalikan.'); redirect('pages/orders/index.php');
}
$s = trim((string)($_GET['q'] ?? '')); $like = "%$s%";
$rows = q('SELECT o.*, e.name AS event_name, t.name AS type_name FROM orders o
           JOIN ticket_types t ON t.id = o.ticket_type_id JOIN events e ON e.id = t.event_id
           WHERE o.code LIKE ? OR o.buyer_name LIKE ? OR e.name LIKE ? ORDER BY o.id DESC', [$like, $like, $like])->fetchAll();
$title = 'Pesanan'; $active = 'orders';
require __DIR__ . '/../../includes/header.php';
?>
<?= search_bar($s, 'Cari kode, pembeli, atau event', 'Buat pesanan') ?>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle mb-0">
<tr><th>Kode</th><th>Pembeli</th><th>Event</th><th>Jumlah</th><th>Total</th><th>Tanggal</th><th></th></tr>
<?php foreach ($rows as $r): ?>
<tr><td class="text-nowrap"><?= code_chip($r['code']) ?></td><td><?= e($r['buyer_name']) ?></td><td><?= e($r['event_name']) ?> (<?= e($r['type_name']) ?>)</td>
<td><?= (int)$r['qty'] ?></td><td class="text-nowrap"><?= rupiah($r['total']) ?></td><td class="text-nowrap"><?= date('d-m-Y H:i', strtotime($r['order_date'])) ?></td>
<td><?= delete_button($r['id'], 'Batalkan pesanan ini?', 'Batalkan') ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7">Belum ada pesanan.</td></tr><?php endif; ?>
</table></div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
