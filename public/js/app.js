// TOSX: bantuan kecil di form. Tidak perlu build (tanpa Vite).
(function () {
  // Cek check digit nomor kontainer ISO 6346 saat mengetik.
  function checkDigit(s) {
    if (!/^[A-Z]{3}[UJZ][0-9]{6}$/.test(s)) return null;
    var sum = 0;
    for (var i = 0; i < 10; i++) {
      var ch = s[i], v;
      if (/[0-9]/.test(ch)) v = +ch;
      else { v = 10; for (var c = 65; c < ch.charCodeAt(0); c++) { v++; if (v % 11 === 0) v++; } }
      sum += v * Math.pow(2, i);
    }
    return (sum % 11) % 10;
  }
  document.querySelectorAll('input.cno[data-check]').forEach(function (el) {
    var out = document.getElementById(el.dataset.check);
    el.addEventListener('input', function () {
      var n = el.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
      if (!out) return;
      if (n.length < 11) { out.textContent = ''; return; }
      var d = checkDigit(n.slice(0, 10));
      if (d === null) { out.textContent = 'Format: 4 huruf + 7 angka'; out.className = 'err'; }
      else if (d === +n[10]) { out.textContent = '✓ Check digit benar'; out.className = 'hint'; }
      else { out.textContent = 'Check digit salah, seharusnya ' + d; out.className = 'err'; }
    });
  });

  // Tombol "Saran slot": isi bay/row/tier dengan slot kosong pertama di block terpilih.
  document.querySelectorAll('[data-suggest]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var form = btn.closest('form');
      var sel = form.querySelector('[name=yard_block_id]');
      if (!sel.value) { sel.focus(); return; }
      fetch(btn.dataset.suggest.replace('__ID__', sel.value), { headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (!j.slot) { btn.textContent = 'Block penuh'; return; }
          ['bay', 'row', 'tier'].forEach(function (k) { form.querySelector('[name=' + k + ']').value = j.slot[k]; });
        });
    });
  });
})();
