/* Fauzan Academic Web — interaksi ringan (Vanilla JS) */
(function () {
  'use strict';

  // Navbar berbayang saat digulir
  const nav = document.querySelector('.site-nav');
  if (nav) {
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Animasi muncul + bar keahlian
  const io = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
    });
  }, { threshold: 0.12 }) : null;
  document.querySelectorAll('.reveal, .skill').forEach((el) => io ? io.observe(el) : el.classList.add('visible'));

  // Lazy loading gambar untuk browser lama
  document.querySelectorAll('img:not([loading])').forEach((img) => img.setAttribute('loading', 'lazy'));

  // Progres baca artikel
  const bar = document.querySelector('.reading-progress');
  const article = document.querySelector('.article-body');
  if (bar && article) {
    const update = () => {
      const r = article.getBoundingClientRect();
      const total = article.offsetHeight - window.innerHeight;
      const p = Math.min(100, Math.max(0, (-r.top / Math.max(total, 1)) * 100));
      bar.style.width = p + '%';
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
  }

  // Konfirmasi aksi berbahaya: <form data-confirm="...">
  document.querySelectorAll('form[data-confirm]').forEach((f) => {
    f.addEventListener('submit', (ev) => { if (!window.confirm(f.dataset.confirm)) ev.preventDefault(); });
  });

  // Tombol favorit (AJAX, fallback ke form biasa)
  document.querySelectorAll('form[data-favorite]').forEach((f) => {
    f.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const btn = f.querySelector('button');
      btn.disabled = true;
      try {
        const res = await fetch(f.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': f.querySelector('[name=_token]').value, 'Accept': 'application/json' } });
        if (!res.ok) throw new Error();
        const data = await res.json();
        btn.querySelector('.bi').className = 'bi ' + (data.favorite ? 'bi-heart-fill text-danger' : 'bi-heart');
        btn.querySelector('.lbl').textContent = data.favorite ? (f.dataset.on || 'Favorit') : (f.dataset.off || 'Tambah ke Favorit');
      } catch (e) { f.submit(); }
      btn.disabled = false;
    });
  });

  // Tutup notifikasi otomatis
  document.querySelectorAll('.toast-stack .alert').forEach((a) => setTimeout(() => {
    a.classList.remove('show'); setTimeout(() => a.remove(), 300);
  }, 6000));
})();
