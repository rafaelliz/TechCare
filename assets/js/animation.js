/* Reveal saat masuk viewport + akhiri skeleton loading tanpa menunda render */
(function () {
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .02, rootMargin: '40px 0px' });
    items.forEach(i => io.observe(i));
  } else items.forEach(i => i.classList.add('in'));

  const done = () => requestAnimationFrame(() => document.body.classList.remove('is-loading'));
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', done);
  else done();
})();
