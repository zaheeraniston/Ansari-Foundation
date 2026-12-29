/* Ansari Foundation Assam — Minimal, Fast Frontend JS */
(function () {
  // Mobile Drawer
  const drawer = document.getElementById('mobileDrawer');
  const openBtn = document.getElementById('openMenuBtn');
  const closeBtn = document.getElementById('closeMenuBtn');
  if (drawer && openBtn) {
    openBtn.addEventListener('click', () => drawer.classList.add('open'));
    if (closeBtn) closeBtn.addEventListener('click', () => drawer.classList.remove('open'));
    drawer.addEventListener('click', (e) => {
      if (e.target === drawer) drawer.classList.remove('open');
    });
  }

  // Gallery Lightbox
  const lightbox = document.getElementById('lightbox');
  const lbImg = document.getElementById('lightboxImg');
  const lbCaption = document.getElementById('lightboxCaption');
  const lbClose = document.getElementById('lightboxClose');
  document.querySelectorAll('[data-lightbox]').forEach((el) => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      if (!lightbox || !lbImg) return;
      lbImg.src = el.getAttribute('data-lightbox') || '';
      if (lbCaption) lbCaption.textContent = el.getAttribute('data-caption') || '';
      lightbox.classList.add('open');
    });
  });
  if (lightbox) {
    const closeLb = () => lightbox.classList.remove('open');
    if (lbClose) lbClose.addEventListener('click', closeLb);
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLb(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLb(); });
  }

  // Tabs
  document.querySelectorAll('[data-tab-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const group = btn.closest('[data-tabs]');
      if (!group) return;
      const target = btn.getAttribute('data-tab-target');
      group.querySelectorAll('[data-tab-target]').forEach((b) => b.classList.remove('active'));
      group.querySelectorAll('[data-tab-panel]').forEach((p) => {
        p.classList.toggle('active', p.getAttribute('data-tab-panel') === target);
      });
      btn.classList.add('active');
    });
  });

  // Copy buttons
  document.querySelectorAll('[data-copy]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const text = btn.getAttribute('data-copy') || '';
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = 'Copied!';
        setTimeout(() => { btn.textContent = orig; }, 1600);
      });
    });
  });

  // Smooth page transition when switching tabs/pages
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!prefersReduced) {
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href]');
      if (!link) return;
      if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
      if (link.hasAttribute('data-lightbox') || link.hasAttribute('download')) return;
      if (link.getAttribute('target') === '_blank') return;
      const rawHref = link.getAttribute('href') || '';
      if (!rawHref || rawHref.startsWith('#') || /^(mailto:|tel:|upi:|javascript:)/i.test(rawHref)) return;
      let dest;
      try { dest = new URL(link.href, window.location.href); } catch { return; }
      if (dest.origin !== window.location.origin) return;
      if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;
      e.preventDefault();
      document.body.classList.add('is-navigating');
      setTimeout(() => { window.location.href = dest.href; }, 140);
    });
    window.addEventListener('pageshow', () => document.body.classList.remove('is-navigating'));
  }

  // PWA Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('sw.js').catch(() => {});
    });
  }
})();
