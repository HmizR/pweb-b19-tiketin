<?php
require __DIR__ . '/../../includes/auth.php';
require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $type = (int)post('ticket_type_id'); $qty = (int)post('qty');
    $name = post('buyer_name'); $email = post('buyer_email');
    if (!$type || $qty < 1 || $name === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
        $error = 'Lengkapi tiket, nama, jumlah minimal 1, dan email yang valid.';
    } else {
        // Kunci baris tiket supaya dua pesanan bersamaan tidak melebihi kuota
        $pdo->beginTransaction();
        $t = q('SELECT price, quota, sold FROM ticket_types WHERE id = ? FOR UPDATE', [$type])->fetch();
        if (!$t || $qty > $t['quota'] - $t['sold']) {
            $pdo->rollBack(); $error = 'Sisa kuota tidak cukup.';
        } else {
            q('INSERT INTO orders (code, ticket_type_id, buyer_name, buyer_email, qty, total, created_by) VALUES (?,?,?,?,?,?,?)',
              [bin2hex(random_bytes(8)), $type, $name, $email ?: null, $qty, $qty * $t['price'], $_SESSION['user']['id']]);
            q("UPDATE orders SET code = CONCAT('TKN-', DATE_FORMAT(order_date, '%Y%m%d'), '-', LPAD(id, GREATEST(4, LENGTH(id)), '0')) WHERE id = ?", [$pdo->lastInsertId()]);
            q('UPDATE ticket_types SET sold = sold + ? WHERE id = ?', [$qty, $type]);
            $pdo->commit();
            flash('Pesanan dibuat.'); redirect('pages/orders/index.php');
        }
    }
}
$types = q('SELECT t.id, t.name, t.price, t.quota - t.sold AS sisa, e.name AS event_name FROM ticket_types t
            JOIN events e ON e.id = t.event_id WHERE t.quota > t.sold ORDER BY e.event_date, t.price')->fetchAll();
$title = 'Buat pesanan'; $active = 'orders';
require __DIR__ . '/../../includes/header.php';
?>
<form method="post" class="card card-body" style="max-width:560px" novalidate data-validate>
<?= csrf_field() ?><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<label class="form-label" for="ticket_type_id">Tiket</label>
<select class="form-select mb-3" id="ticket_type_id" name="ticket_type_id" required><option value="">Pilih tiket</option>
<?php foreach ($types as $t): ?><option value="<?= (int)$t['id'] ?>" data-price="<?= (int)$t['price'] ?>" <?= post('ticket_type_id') == $t['id'] ? 'selected' : '' ?>><?= e($t['event_name'] . ', ' . $t['name'] . ', ' . rupiah($t['price']) . ' (sisa ' . $t['sisa'] . ')') ?></option><?php endforeach; ?></select>
<?php field('buyer_name', 'Nama pembeli', post('buyer_name'), 'text', 'required maxlength="100"');
field('buyer_email', 'Email (opsional)', post('buyer_email'), 'email', 'maxlength="100"');
field('qty', 'Jumlah', post('qty') ?: 1, 'number', 'required min="1"'); ?>
<div class="mb-3 p-3 rounded-3 d-flex justify-content-between" style="background:var(--mist)"><span class="text-secondary">Total bayar</span><strong id="total">Rp 0</strong></div>
<div><button class="btn btn-primary">Simpan pesanan</button> <a class="btn btn-light" href="index.php">Batal</a></div>
</form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
