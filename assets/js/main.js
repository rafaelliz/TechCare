/* Interaksi umum: password toggle, validasi, loading button, ripple, modal, toast, dropdown */
(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const base = document.body.dataset.base || '';

  /* Tampilkan/sembunyikan password */
  const tp = $('#togglePw');
  if (tp) tp.addEventListener('click', () => {
    const i = $('#password'); const show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    tp.innerHTML = '<i data-lucide="' + (show ? 'eye-off' : 'eye') + '"></i>';
    window.lucide && lucide.createIcons();
  });

  /* Validasi form (HTML5 + pesan) & loading button */
  $$('form[data-validate], #loginForm').forEach(f => f.setAttribute('novalidate', ''));
  $$('form').forEach(f => f.addEventListener('submit', e => {
    if (f.id === 'loginForm') {
      let ok = true;
      ['username', 'password'].forEach(n => {
        const i = f.elements[n], m = $('[data-err="' + n + '"]', f);
        const bad = !i.value.trim();
        i.classList.toggle('invalid', bad); if (m) m.textContent = bad ? (n === 'username' ? 'Username wajib diisi' : 'Password wajib diisi') : '';
        if (bad) ok = false;
      });
      if (!ok) { e.preventDefault(); return; }
    } else if (f.hasAttribute('data-validate')) {
      let ok = true;
      $$('input,select,textarea', f).forEach(i => {
        if (i.disabled || i.type === 'hidden') return;
        const bad = !i.checkValidity() || (i.required && !i.value.trim());
        i.classList.toggle('invalid', bad); if (bad) ok = false;
      });
      if (!ok) { e.preventDefault(); const b = $('.invalid', f); if (b) { const t = b.closest('.tc-select')?.querySelector('.tc-select-trigger'); (t || b).focus(); } window.syncCustomSelects && window.syncCustomSelects(f); toast('Periksa kembali isian formulir.', 'error'); return; }
    }
    if (f.hasAttribute('data-loading')) {
      const b = $('button[type=submit]', f); if (b) { b.classList.add('loading'); setTimeout(() => b.disabled = true, 0); }
    }
  }));
  document.addEventListener('input', e => e.target.classList && e.target.classList.remove('invalid'));

  /* Ripple pada tombol */
  document.addEventListener('click', e => {
    const b = e.target.closest('.btn'); if (!b) return;
    const r = b.getBoundingClientRect(), d = Math.max(r.width, r.height);
    const s = document.createElement('span'); s.className = 'ripple-dot';
    s.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX - r.left - d / 2}px;top:${e.clientY - r.top - d / 2}px`;
    b.appendChild(s); setTimeout(() => s.remove(), 600);
  });

  /* Modal */
  $$('.modal').forEach(m => { if (m.parentElement !== document.body) document.body.appendChild(m); });
  function openModal(id, btn) {
    const m = document.getElementById(id); if (!m) return;
    if (m.parentElement !== document.body) document.body.appendChild(m);
    const f = $('form', m);
    if (btn && f) {
      f.reset(); $$('.invalid', f).forEach(x => x.classList.remove('invalid'));
      if (btn.dataset.action && f.elements.action) f.elements.action.value = btn.dataset.action;
      if (btn.dataset.fill) {
        const d = JSON.parse(btn.dataset.fill);
        Object.keys(d).forEach(k => { if (f.elements[k]) f.elements[k].value = d[k] ?? ''; });
      } else if (f.elements.id) f.elements.id.value = '';
      const pw = $('[data-pw-hint]', m);
      if (pw) pw.textContent = btn.dataset.action === 'ubah' ? '(kosongkan jika tidak diubah)' : '(wajib, min. 6 karakter)';
      const pwi = f.elements.password; if (pwi && btn.dataset.action) pwi.required = btn.dataset.action === 'tambah';
      window.syncCustomSelects && window.syncCustomSelects(f);
    }
    if (btn && btn.dataset.title) { const t = $('[data-modal-title]', m); if (t) t.textContent = btn.dataset.title; }
    if (btn && btn.dataset.text) { const t = $('[data-modal-text]', m); if (t) t.textContent = btn.dataset.text; }
    m.classList.add('open'); document.body.style.overflow = 'hidden';
    const first = $('input:not([type=hidden]):not([disabled]),select,textarea', m);
    if (first) setTimeout(() => { const t = first.closest('.tc-select')?.querySelector('.tc-select-trigger'); (t || first).focus(); }, 250);
  }
  function closeModals() { $$('.modal.open').forEach(m => m.classList.remove('open')); document.body.style.overflow = ''; }
  document.addEventListener('click', e => {
    const o = e.target.closest('[data-modal-open]'); if (o) { openModal(o.dataset.modalOpen, o); return; }
    if (e.target.closest('[data-modal-close]') || e.target.classList.contains('modal')) closeModals();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModals(); $$('.dropdown.open,.tc-select.open').forEach(d => d.classList.remove('open')); } });

  /* Custom Select Dropdown */
  const arrowSvg = '<svg class="tc-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
  const checkSvg = '<svg class="tc-select-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';

  function buildCustomSelect(sel) {
    if (sel.dataset.tcInit) return;
    sel.dataset.tcInit = '1';
    const wrap = document.createElement('div');
    wrap.className = 'tc-select';
    sel.parentNode.insertBefore(wrap, sel);
    wrap.appendChild(sel);
    sel.classList.add('tc-select-native');
    sel.tabIndex = -1;

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'tc-select-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.innerHTML = '<span class="tc-select-value"></span>' + arrowSvg;

    const menu = document.createElement('div');
    menu.className = 'tc-select-menu';
    menu.setAttribute('role', 'listbox');

    wrap.appendChild(trigger);
    wrap.appendChild(menu);

    function sync() {
      wrap.classList.toggle('disabled', sel.disabled);
      wrap.classList.toggle('invalid', sel.classList.contains('invalid'));
      trigger.disabled = sel.disabled;

      const selectedOpt = sel.options[sel.selectedIndex] || sel.options[0];
      const valSpan = trigger.querySelector('.tc-select-value');
      valSpan.textContent = selectedOpt ? selectedOpt.textContent : '';
      valSpan.classList.toggle('is-placeholder', !sel.value);

      const frag = document.createDocumentFragment();
      [...sel.options].forEach(o => {
        if (o.hidden) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'tc-select-opt';
        btn.setAttribute('role', 'option');
        btn.dataset.value = o.value;
        const isSel = o.value === sel.value && o.selected;
        if (isSel) { btn.classList.add('selected'); btn.setAttribute('aria-selected', 'true'); }
        if (o.disabled) { btn.classList.add('is-disabled'); btn.disabled = true; }
        const lbl = document.createElement('span');
        lbl.textContent = o.textContent;
        btn.appendChild(lbl);
        btn.insertAdjacentHTML('beforeend', checkSvg);
        frag.appendChild(btn);
      });
      menu.innerHTML = '';
      menu.appendChild(frag);
    }

    function open() {
      if (sel.disabled) return;
      $$('.tc-select.open,.dropdown.open').forEach(x => { if (x !== wrap) { x.classList.remove('open'); const tr = x.querySelector('.tc-select-trigger'); tr && tr.setAttribute('aria-expanded', 'false'); } });
      const rect = trigger.getBoundingClientRect();
      const spaceBelow = window.innerHeight - rect.bottom;
      wrap.classList.toggle('drop-up', spaceBelow < 220 && rect.top > spaceBelow);
      wrap.classList.add('open');
      trigger.setAttribute('aria-expanded', 'true');
      const cur = menu.querySelector('.tc-select-opt.selected');
      cur && cur.scrollIntoView({ block: 'nearest' });
    }

    function close() {
      wrap.classList.remove('open');
      trigger.setAttribute('aria-expanded', 'false');
    }

    trigger.addEventListener('click', e => {
      e.stopPropagation();
      wrap.classList.contains('open') ? close() : open();
    });

    menu.addEventListener('click', e => {
      const opt = e.target.closest('.tc-select-opt');
      if (!opt || opt.disabled) return;
      sel.value = opt.dataset.value;
      sel.classList.remove('invalid');
      sel.dispatchEvent(new Event('change', { bubbles: true }));
      sel.dispatchEvent(new Event('input', { bubbles: true }));
      sync();
      close();
      trigger.focus();
    });

    trigger.addEventListener('keydown', e => {
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === ' ' || e.key === 'Enter') {
        if (!wrap.classList.contains('open')) { e.preventDefault(); open(); }
      }
    });

    menu.addEventListener('keydown', e => {
      const opts = [...menu.querySelectorAll('.tc-select-opt:not(:disabled)')];
      const idx = opts.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') { e.preventDefault(); (opts[idx + 1] || opts[0])?.focus(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); (opts[idx - 1] || opts[opts.length - 1])?.focus(); }
      else if (e.key === 'Escape') { close(); trigger.focus(); }
    });

    sel.addEventListener('change', sync);
    if (sel.form) sel.form.addEventListener('reset', () => setTimeout(sync, 0));
    let syncRaf = 0;
    new MutationObserver(() => {
      if (syncRaf) return;
      syncRaf = requestAnimationFrame(() => { syncRaf = 0; sync(); });
    }).observe(sel, { attributes: true, childList: true, subtree: true });
    sel._tcSync = sync;
    sync();
  }

  window.syncCustomSelects = function (root = document) {
    $$('select', root).forEach(s => { if (s._tcSync) s._tcSync(); else buildCustomSelect(s); });
  };
  $$('select').forEach(buildCustomSelect);
  document.addEventListener('click', e => {
    if (!e.target.closest('.tc-select')) $$('.tc-select.open').forEach(w => { w.classList.remove('open'); w.querySelector('.tc-select-trigger')?.setAttribute('aria-expanded', 'false'); });
  });

  /* Dropdown notifikasi */
  document.addEventListener('click', e => {
    const t = e.target.closest('[data-dropdown]');
    $$('.dropdown.open').forEach(d => { if (!t || d !== t.closest('.dropdown')) d.classList.remove('open'); });
    if (t) t.closest('.dropdown').classList.toggle('open');
  });

  /* Timeline riwayat (AJAX) */
  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-timeline]'); if (!b) return;
    $('#tlKode').textContent = b.dataset.kode; $('#tlBody').innerHTML = '<p class="muted">Memuat…</p>';
    openModal('modal-timeline');
    try {
      const r = await fetch(base + '/includes/ajax-timeline.php?id=' + encodeURIComponent(b.dataset.timeline), { credentials: 'same-origin' });
      $('#tlBody').innerHTML = await r.text();
    } catch (_) { $('#tlBody').innerHTML = '<p class="muted">Gagal memuat riwayat.</p>'; }
  });

  /* Toast */
  window.toast = function (msg, type = 'success') {
    const s = $('#toasts'); if (!s) return;
    const t = document.createElement('div'); t.className = 'toast toast-' + type;
    t.innerHTML = '<i data-lucide="' + (type === 'success' ? 'check-circle' : 'alert-circle') + '"></i><span></span>';
    $('span', t).textContent = msg; s.appendChild(t); window.lucide && lucide.createIcons(); dismiss(t);
  };
  function dismiss(t) { setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 400); }, 4500); }
  $$('#toasts .toast').forEach(dismiss);

  window.lucide && lucide.createIcons();
})();
