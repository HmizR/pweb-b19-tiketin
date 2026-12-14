<?php
// Escape output (cegah XSS)
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }

function redirect($path) { header('Location: ' . BASE_URL . '/' . $path); exit; }

// Semua query WAJIB lewat q() supaya selalu prepared statement.
// Contoh: q('SELECT * FROM events WHERE id = ?', [$id])->fetch();
function q($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// flash('Berhasil disimpan') untuk mengisi, flash() di halaman untuk menampilkan
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($t) . ' alert-dismissible fade show">' . e($m)
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Token CSRF untuk semua form POST
function csrf_field() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) exit('Sesi form tidak valid. Muat ulang halaman.');
}
function post($k) { return trim((string)($_POST[$k] ?? '')); }

function field($name, $label, $val, $type = 'text', $attr = 'required') {
    echo '<div class="mb-3"><label class="form-label" for="' . $name . '">' . $label . '</label>'
       . '<input class="form-control" type="' . $type . '" id="' . $name . '" name="' . $name . '" value="' . e($val) . '" ' . $attr . '>'
       . '<div class="invalid-feedback">' . $label . ' belum diisi dengan benar.</div></div>';
}
function delete_button($id, $confirm, $label = 'Hapus') {
    return '<form method="post" class="d-inline">' . csrf_field() . '<input type="hidden" name="delete" value="' . (int)$id . '">'
         . '<button class="btn btn-sm btn-outline-danger" data-confirm="' . e($confirm) . '">' . $label . '</button></form>';
}

// Kotak pencarian (GET ?q=) + tombol tambah. Pakai di halaman daftar.
function search_bar($value, $placeholder, $addLabel = '', $addHref = 'form.php') {
    return '<form class="d-flex flex-wrap gap-2 mb-3" method="get">'
         . '<input class="form-control" style="max-width:340px" type="search" name="q" value="' . e($value) . '" placeholder="' . e($placeholder) . '" aria-label="Cari">'
         . '<button class="btn btn-outline-secondary"><i class="bi bi-search me-1"></i>Cari</button>'
         . ($value !== '' ? '<a class="btn btn-light" href="?">Reset</a>' : '')
         . ($addLabel ? '<a class="btn btn-primary ms-lg-auto" href="' . e($addHref) . '">' . e($addLabel) . '</a>' : '')
         . '</form>';
}

// Kode pesanan tampil sebagai potongan karcis: [TKN] 20261209-0009
function code_chip($code) {
    $p = explode('-', (string)$code, 2);
    if (count($p) < 2) return '<span class="code"><span>' . e($code) . '</span></span>';
    return '<span class="code"><b>' . e($p[0]) . '</b><span>' . e($p[1]) . '</span></span>';
}
