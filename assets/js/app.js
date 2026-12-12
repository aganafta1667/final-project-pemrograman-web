(() => {
  'use strict';
  const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

  // Validasi form
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', e => {
      const pw = form.querySelector('[name=password]');
      const pc = form.querySelector('[name=konfirmasi]');
      if (pw && pc) pc.setCustomValidity(pw.value !== pc.value ? 'Tidak cocok' : '');

      const a = form.querySelector('[name=jam_mulai]');
      const b = form.querySelector('[name=jam_selesai]');
      if (a && b) b.setCustomValidity(a.value && b.value && b.value <= a.value ? 'Jam selesai harus lebih besar' : '');

      const jd = form.querySelector('select[name=jadwal_id]');
      const tg = form.querySelector('input[name=tanggal]');
      if (jd && tg) {
        let msg = '';
        if (jd.value && tg.value) {
          const hari = jd.selectedOptions[0].dataset.hari;
          const dipilih = NAMA_HARI[new Date(tg.value + 'T00:00:00').getDay()];
          if (hari && hari !== dipilih) msg = 'Tanggal harus jatuh pada hari ' + hari;
        }
        tg.setCustomValidity(msg);
        const fb = tg.parentElement.querySelector('.invalid-feedback');
        if (fb) fb.textContent = msg || 'Tanggal wajib diisi.';
      }

      if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
      form.classList.add('was-validated');
    });
  });

  // Konfirmasi sebelum hapus / batal
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  // Select yang langsung submit saat berubah
  document.querySelectorAll('select[data-autosubmit]').forEach(s =>
    s.addEventListener('change', () => s.form.submit()));
})();
