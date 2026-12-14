<?php
require __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['user'])) redirect('pages/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Isi username dan password.';
    } else {
        $user = q('SELECT id, name, password FROM users WHERE username = ?', [$username])->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name']];
            redirect('pages/dashboard.php');
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | Tiketin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-body">
<div class="ticket" style="width:min(940px,100%)">
  <div class="ticket-main d-flex flex-column justify-content-between gap-5" style="min-height:380px">
    <div class="logo"><span class="logo-mark"><i class="bi bi-ticket-perforated-fill"></i></span>Tiketin</div>
    <div>
      <h1 class="mb-3">Satu pintu untuk semua acara.</h1>
      <p class="opacity-75 mb-0">Kelola event, jenis tiket, dan penjualan dari satu dasbor.</p>
    </div>
  </div>
  <form method="post" class="ticket-stub plain d-flex flex-column justify-content-center" novalidate data-validate>
    <h2 class="h3 mb-1">Masuk</h2>
    <p class="text-secondary mb-4">Gunakan akun admin penyelenggara.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <div class="mb-3">
      <label class="form-label" for="username">Username</label>
      <input class="form-control" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
      <div class="invalid-feedback">Username wajib diisi.</div>
    </div>
    <div class="mb-4">
      <label class="form-label" for="password">Password</label>
      <input class="form-control" type="password" id="password" name="password" required>
      <div class="invalid-feedback">Password wajib diisi.</div>
    </div>
    <button class="btn btn-primary w-100" type="submit">Masuk</button>
  </form>
</div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
