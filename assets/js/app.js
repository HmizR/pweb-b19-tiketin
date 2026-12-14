// Bar kuota: lebar sesuai persen sisa, warna hijau/kuning/merah
document.querySelectorAll('.quota-bar').forEach(function (bar) {
  var pct = Number(bar.dataset.pct);
  bar.style.width = pct + '%';
  bar.classList.add(pct > 50 ? 'bg-success' : pct >= 20 ? 'bg-warning' : 'bg-danger');
});

// Validasi form sisi klien: tambahkan data-validate pada <form novalidate>
document.querySelectorAll('form[data-validate]').forEach(function (form) {
  form.addEventListener('submit', function (ev) {
    if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
    form.classList.add('was-validated');
  });
});

// Konfirmasi sebelum aksi berbahaya: tambahkan data-confirm="Pesan..." pada link/tombol
document.querySelectorAll('[data-confirm]').forEach(function (el) {
  el.addEventListener('click', function (ev) {
    if (!confirm(el.dataset.confirm)) ev.preventDefault();
  });
});

// Total bayar otomatis di form pesanan (harga x jumlah)
(function () {
  var type = document.getElementById('ticket_type_id'), qty = document.getElementById('qty'), total = document.getElementById('total');
  if (!type || !qty || !total) return;
  function hitung() {
    var opt = type.options[type.selectedIndex];
    var harga = Number(opt && opt.dataset.price || 0), jumlah = Math.max(Number(qty.value) || 0, 0);
    total.textContent = 'Rp ' + (harga * jumlah).toLocaleString('id-ID');
  }
  type.addEventListener('change', hitung); qty.addEventListener('input', hitung); hitung();
})();

// Konfirmasi password harus sama: <input data-match="id-input-lain">
document.querySelectorAll('[data-match]').forEach(function (inp) {
  var other = document.getElementById(inp.dataset.match);
  function cek() { inp.setCustomValidity(inp.value === other.value ? '' : 'Tidak sama'); }
  inp.addEventListener('input', cek); other.addEventListener('input', cek);
});
