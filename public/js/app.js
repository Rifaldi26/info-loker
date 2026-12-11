document.addEventListener('DOMContentLoaded', () => {
  // 1. Mode gelap / terang (disimpan di localStorage)
  const root = document.documentElement;
  const toggle = document.getElementById('themeToggle');
  const setTheme = (t) => {
    root.setAttribute('data-bs-theme', t);
    localStorage.setItem('theme', t);
    if (toggle) toggle.innerHTML = t === 'dark' ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
  };
  setTheme(localStorage.getItem('theme') || 'light');
  toggle?.addEventListener('click', () => setTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'));

  // 2. Notifikasi flash hilang otomatis
  document.querySelectorAll('.alert[data-autohide]').forEach((el) => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 5000);
  });

  // 3. Pencarian/filter otomatis submit (debounce untuk input teks)
  document.querySelectorAll('[data-autosubmit]').forEach((el) => {
    let timer;
    const submit = () => el.form.submit();
    if (el.tagName === 'SELECT') el.addEventListener('change', submit);
    else el.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(submit, 600); });
  });
  // pertahankan fokus & kursor pada kolom pencarian setelah reload
  const q = document.querySelector('[data-autosubmit][name=q]');
  if (q && new URLSearchParams(location.search).has('q')) { q.focus(); q.setSelectionRange(q.value.length, q.value.length); }

  // 4. Validasi & pratinjau berkas di sisi klien
  document.querySelectorAll('input[type=file][data-max-mb]').forEach((input) => {
    const info = document.querySelector(input.dataset.info);
    input.addEventListener('change', () => {
      const f = input.files[0];
      if (!f) return;
      const tooBig = f.size > input.dataset.maxMb * 1024 * 1024;
      const notPdf = f.type !== 'application/pdf';
      input.classList.toggle('is-invalid', tooBig || notPdf);
      if (info) {
        info.className = 'form-text ' + (tooBig || notPdf ? 'text-danger' : 'text-success');
        info.textContent = notPdf ? 'Berkas harus PDF.'
          : tooBig ? `Ukuran ${(f.size / 1048576).toFixed(1)} MB melebihi batas ${input.dataset.maxMb} MB.`
          : `${f.name} (${(f.size / 1024).toFixed(0)} KB) siap diunggah.`;
      }
      if (tooBig || notPdf) input.value = '';
    });
  });

  // 5. Penghitung karakter textarea
  document.querySelectorAll('textarea[maxlength]').forEach((ta) => {
    const counter = document.createElement('div');
    counter.className = 'form-text text-end';
    ta.after(counter);
    const update = () => (counter.textContent = `${ta.value.length}/${ta.maxLength}`);
    ta.addEventListener('input', update); update();
  });

  // 6. Formulir daftar: tampilkan kolom nama perusahaan hanya untuk role perusahaan
  const roleRadios = document.querySelectorAll('input[name=role][data-role-toggle]');
  const companyBox = document.getElementById('companyBox');
  const syncRole = () => {
    const isCompany = document.querySelector('input[name=role]:checked')?.value === 'company';
    companyBox?.classList.toggle('d-none', !isCompany);
    const inp = companyBox?.querySelector('input');
    if (inp) inp.required = isCompany;
  };
  roleRadios.forEach((r) => r.addEventListener('change', syncRole)); syncRole();

  // 7. Tampilkan/sembunyikan password
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.querySelector(btn.dataset.togglePassword);
      input.type = input.type === 'password' ? 'text' : 'password';
      btn.firstElementChild.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
  });

  // 8. Filter status pelamar (halaman perusahaan)
  const pills = document.querySelectorAll('.filter-pill');
  pills.forEach((pill) => pill.addEventListener('click', () => {
    pills.forEach((p) => p.classList.remove('active')); pill.classList.add('active');
    document.querySelectorAll('[data-status-row]').forEach((row) => {
      row.classList.toggle('d-none', pill.dataset.filter !== 'all' && row.dataset.statusRow !== pill.dataset.filter);
    });
  }));

  // 9. Modal ubah status & modal surat lamaran diisi dari atribut data-*
  document.getElementById('statusModal')?.addEventListener('show.bs.modal', (e) => {
    const b = e.relatedTarget, m = e.currentTarget;
    m.querySelector('form').action = b.dataset.action;
    m.querySelector('[data-name]').textContent = b.dataset.name;
    m.querySelector('select[name=status]').value = b.dataset.status;
    m.querySelector('textarea[name=note]').value = b.dataset.note || '';
  });
  document.getElementById('letterModal')?.addEventListener('show.bs.modal', (e) => {
    const b = e.relatedTarget, m = e.currentTarget;
    m.querySelector('[data-name]').textContent = b.dataset.name;
    m.querySelector('[data-letter]').textContent = b.dataset.letter || '(Pelamar tidak menulis surat lamaran)';
  });
});

// 10. Konfirmasi aksi berbahaya dengan SweetAlert2 (form[data-confirm])
document.addEventListener('submit', (e) => {
  const form = e.target, msg = form.dataset.confirm;
  if (!msg || form.dataset.confirmed) return;
  e.preventDefault();
  Swal.fire({
    title: 'Yakin?', text: msg, icon: 'warning', showCancelButton: true,
    confirmButtonColor: '#d9480f', confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal',
  }).then((r) => { if (r.isConfirmed) { form.dataset.confirmed = '1'; form.submit(); } });
});
