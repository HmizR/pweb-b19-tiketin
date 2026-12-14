<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try { q('DELETE FROM ticket_types WHERE id = ?', [(int)post('delete')]); flash('Jenis tiket dihapus.'); }
    catch (PDOException $ex) { flash('Jenis tiket tidak bisa dihapus karena sudah punya pesanan.', 'danger'); }
    redirect('pages/ticket_types/index.php');
}
$s = trim((string)($_GET['q'] ?? '')); $like = "%$s%";
$rows = q('SELECT t.*, e.name AS event_name FROM ticket_types t JOIN events e ON e.id = t.event_id WHERE e.name LIKE ? OR t.name LIKE ? ORDER BY e.event_date, t.price', [$like, $like])->fetchAll();
$title = 'Jenis tiket'; $active = 'ticket_types';
require __DIR__ . '/../../includes/header.php';
?>
<?= search_bar($s, 'Cari event atau jenis tiket', 'Tambah jenis tiket') ?>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle mb-0">
<tr><th>Event</th><th>Jenis</th><th>Harga</th><th>Terjual</th><th>Sisa</th><th></th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['event_name']) ?></td><td><?= e($r['name']) ?></td><td><?= rupiah($r['price']) ?></td><td><?= (int)$r['sold'] ?></td><td><?= $r['quota'] - $r['sold'] ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="form.php?id=<?= (int)$r['id'] ?>">Ubah</a>
<?= delete_button($r['id'], 'Hapus jenis tiket ini?') ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6">Belum ada jenis tiket.</td></tr><?php endif; ?>
</table></div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
