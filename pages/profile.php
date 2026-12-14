<?php
require __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $old = $_POST['old'] ?? ''; $new = $_POST['new'] ?? ''; $again = $_POST['again'] ?? '';
    $user = q('SELECT password FROM users WHERE id = ?', [$_SESSION['user']['id']])->fetch();
    if (!$user || !password_verify($old, $user['password'])) $error = 'Password lama salah.';
    elseif (strlen($new) < 8) $error = 'Password baru minimal 8 karakter.';
    elseif ($new !== $again) $error = 'Konfirmasi password tidak sama.';
    else {
        q('UPDATE users SET password = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $_SESSION['user']['id']]);
        flash('Password berhasil diganti.'); redirect('pages/profile.php');
    }
}
$title = 'Akun saya'; $active = 'profile'; $subtitle = 'Ganti password admin';
require __DIR__ . '/../includes/header.php';
?>
<form method="post" class="card card-body" style="max-width:480px" novalidate data-validate>
<?= csrf_field() ?><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php field('old', 'Password lama', '', 'password');
field('new', 'Password baru (minimal 8 karakter)', '', 'password', 'required minlength="8"');
field('again', 'Ulangi password baru', '', 'password', 'required minlength="8" data-match="new"'); ?>
<div><button class="btn btn-primary">Simpan password</button> <a class="btn btn-light" href="dashboard.php">Batal</a></div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
