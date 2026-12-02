/* Sidebar (collapse/drawer/indikator), select bergantung, count-up */
(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const body = document.body;

  /* Sidebar collapse (disimpan) */
  try { if (localStorage.getItem('tc-sb') === '1' && innerWidth > 992) body.classList.add('sb-collapsed'); } catch (_) {}
  const sb = $('#sidebar'), tg = $('#sbToggle');
  if (tg) tg.addEventListener('click', () => {
    body.classList.toggle('sb-collapsed');
    try { localStorage.setItem('tc-sb', body.classList.contains('sb-collapsed') ? '1' : '0'); } catch (_) {}
    moveIndicator();
    setTimeout(moveIndicator, 200);
    setTimeout(moveIndicator, 420);
  });
  if (sb) sb.addEventListener('transitionend', e => { if (e.propertyName === 'width' || e.propertyName === 'transform') moveIndicator(); });
  /* Drawer mobile */
  const op = $('#sbOpen'), ov = $('#sbOverlay');
  if (op) op.addEventListener('click', () => { body.classList.add('sb-open'); moveIndicator(); });
  if (ov) ov.addEventListener('click', () => body.classList.remove('sb-open'));

  /* Indikator menu aktif bergerak halus (termasuk saat berpindah halaman) */
  function moveIndicator(animate = true) {
    const a = $('.nav-link.active'), ind = $('.nav-indicator'); if (!a || !ind) return;
    if (!animate) ind.style.transition = 'none';
    ind.style.height = a.offsetHeight + 'px';
    ind.style.opacity = 1;
    ind.style.transform = 'translateY(' + a.offsetTop + 'px)';
    if (!animate) { ind.offsetHeight; ind.style.transition = ''; }
  }

  function initIndicator() {
    const a = $('.nav-link.active'), ind = $('.nav-indicator'); if (!a || !ind) return;
    let prevTop = null;
    try {
      const raw = sessionStorage.getItem('tc-nav-prev');
      if (raw !== null) { sessionStorage.removeItem('tc-nav-prev'); prevTop = parseFloat(raw); }
    } catch (_) {}
    if (prevTop !== null && !Number.isNaN(prevTop) && Math.abs(prevTop - a.offsetTop) > 1) {
      ind.style.transition = 'none';
      ind.style.height = a.offsetHeight + 'px';
      ind.style.opacity = 1;
      ind.style.transform = 'translateY(' + prevTop + 'px)';
      ind.offsetHeight;
      ind.style.transition = '';
      requestAnimationFrame(() => moveIndicator(true));
    } else {
      moveIndicator(false);
    }
  }

  document.querySelectorAll('.nav-link').forEach(a => a.addEventListener('click', () => {
    const cur = $('.nav-link.active');
    try { if (cur) sessionStorage.setItem('tc-nav-prev', String(cur.offsetTop)); } catch (_) {}
    if (cur && cur !== a) {
      cur.classList.remove('active');
      a.classList.add('active');
      moveIndicator(true);
    }
    body.classList.remove('sb-open');
  }));

  let rRaf = 0;
  window.addEventListener('resize', () => {
    if (rRaf) return;
    rRaf = requestAnimationFrame(() => { rRaf = 0; moveIndicator(false); });
  }, { passive: true });
  if (document.readyState !== 'loading') initIndicator();
  else document.addEventListener('DOMContentLoaded', initIndicator);
  window.addEventListener('pageshow', e => { if (e.persisted) { body.classList.remove('leaving'); moveIndicator(false); } });

  /* Form transaksi: perangkat mengikuti pelanggan */
  const sp = $('#selPelanggan'), sd = $('#selPerangkat');
  if (sp && sd) {
    sp.addEventListener('change', () => {
      let shown = 0; sd.value = '';
      [...sd.options].forEach(o => { if (!o.value) return; const m = o.dataset.pelanggan === sp.value; o.hidden = !m; o.disabled = !m; if (m) shown++; });
      sd.disabled = !sp.value; sd.options[0].textContent = !sp.value ? '— Pilih pelanggan dulu —' : (shown ? '— Pilih perangkat —' : 'Pelanggan belum punya perangkat');
      window.syncCustomSelects && window.syncCustomSelects(sd.form || document);
    });
  }

})();
