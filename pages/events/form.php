<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? q('SELECT * FROM events WHERE id = ?', [$id])->fetch() : ['name'=>'','category'=>'','location'=>'','event_date'=>'','description'=>''];
if (!$d) redirect('pages/events/index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach (['name','category','location','event_date','description'] as $k) $d[$k] = post($k);
    $date = DateTime::createFromFormat('Y-m-d', $d['event_date']);
    if ($d['name'] === '' || $d['category'] === '' || $d['location'] === '' || !$date || $date->format('Y-m-d') !== $d['event_date']) {
        $error = 'Lengkapi nama, kategori, lokasi, dan tanggal yang valid.';
    } else {
        $v = [$d['name'], $d['category'], $d['location'], $d['event_date'], $d['description']];
        if ($id) q('UPDATE events SET name=?, category=?, location=?, event_date=?, description=? WHERE id=?', [...$v, $id]);
        else q('INSERT INTO events (name, category, location, event_date, description) VALUES (?,?,?,?,?)', $v);
        flash('Event disimpan.'); redirect('pages/events/index.php');
    }
}
$title = $id ? 'Ubah event' : 'Tambah event'; $active = 'events';
require __DIR__ . '/../../includes/header.php';
?>
<form method="post" class="card card-body" style="max-width:560px" novalidate data-validate>
<?= csrf_field() ?><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php field('name', 'Nama', $d['name'], 'text', 'required maxlength="150"');
field('category', 'Kategori', $d['category'], 'text', 'required maxlength="50"');
field('location', 'Lokasi', $d['location'], 'text', 'required maxlength="150"');
field('event_date', 'Tanggal', $d['event_date'], 'date'); ?>
<label class="form-label" for="description">Deskripsi</label>
<textarea class="form-control mb-3" id="description" name="description"><?= e($d['description']) ?></textarea>
<div><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="index.php">Batal</a></div>
</form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
