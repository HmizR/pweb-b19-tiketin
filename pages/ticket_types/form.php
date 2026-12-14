<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? q('SELECT * FROM ticket_types WHERE id = ?', [$id])->fetch() : ['event_id'=>0,'name'=>'','price'=>'','quota'=>'','sold'=>0];
if (!$d) redirect('pages/ticket_types/index.php');
$events = q('SELECT id, name FROM events ORDER BY event_date')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach (['event_id','name','price','quota'] as $k) $d[$k] = post($k);
    if (!in_array((int)$d['event_id'], array_column($events, 'id')) || $d['name'] === '' || !ctype_digit($d['price']) || !ctype_digit($d['quota'])) {
        $error = 'Lengkapi data. Harga dan kuota harus angka bulat, minimal 0.';
    } else {
        $v = [(int)$d['event_id'], $d['name'], $d['price'], (int)$d['quota']];
        // Syarat sold <= ? mencegah kuota di bawah jumlah terjual
        if ($id) $ok = q('SELECT sold FROM ticket_types WHERE id=?', [$id])->fetchColumn() <= $v[3]
                    && q('UPDATE ticket_types SET event_id=?, name=?, price=?, quota=? WHERE id=? AND sold <= ?', [...$v, $id, $v[3]]);
        else $ok = q('INSERT INTO ticket_types (event_id, name, price, quota) VALUES (?,?,?,?)', $v);
        if ($ok) { flash('Jenis tiket disimpan.'); redirect('pages/ticket_types/index.php'); }
        $error = 'Kuota tidak boleh lebih kecil dari tiket yang sudah terjual.';
    }
}
$title = $id ? 'Ubah jenis tiket' : 'Tambah jenis tiket'; $active = 'ticket_types';
require __DIR__ . '/../../includes/header.php';
?>
<form method="post" class="card card-body" style="max-width:560px" novalidate data-validate>
<?= csrf_field() ?><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<label class="form-label" for="event_id">Event</label>
<select class="form-select mb-3" id="event_id" name="event_id" required><option value="">Pilih event</option>
<?php foreach ($events as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= $ev['id'] == $d['event_id'] ? 'selected' : '' ?>><?= e($ev['name']) ?></option><?php endforeach; ?></select>
<?php field('name', 'Nama jenis', $d['name'], 'text', 'required maxlength="50"');
field('price', 'Harga (Rp)', $d['price'], 'number', 'required min="0"');
field('quota', 'Kuota', $d['quota'], 'number', 'required min="' . (int)$d['sold'] . '"'); ?>
<div><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="index.php">Batal</a></div>
</form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
