<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try { q('DELETE FROM events WHERE id = ?', [(int)post('delete')]); flash('Event dihapus.'); }
    catch (PDOException $ex) { flash('Event tidak bisa dihapus karena sudah punya pesanan.', 'danger'); }
    redirect('pages/events/index.php');
}
$s = trim((string)($_GET['q'] ?? '')); $like = "%$s%";
$rows = q('SELECT * FROM events WHERE name LIKE ? OR category LIKE ? OR location LIKE ? ORDER BY event_date', [$like, $like, $like])->fetchAll();
$title = 'Event'; $active = 'events';
require __DIR__ . '/../../includes/header.php';
?>
<?= search_bar($s, 'Cari nama, kategori, atau lokasi', 'Tambah event') ?>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle mb-0">
<tr><th>Nama</th><th>Kategori</th><th>Lokasi</th><th>Tanggal</th><th></th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['name']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['location']) ?></td><td><?= date('d-m-Y', strtotime($r['event_date'])) ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="form.php?id=<?= (int)$r['id'] ?>">Ubah</a>
<?= delete_button($r['id'], 'Hapus event beserta jenis tiketnya?') ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5">Belum ada event.</td></tr><?php endif; ?>
</table></div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
