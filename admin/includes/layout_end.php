    </main>
    <footer class="admin-footer">
      <span><?= e(setting('org_name', 'Ansari Foundation Assam')) ?> Management Portal</span>
      <a href="https://wa.me/918453031680?text=Hello%20Neurox%20Technology%2C%20I%20visited%20your%20project%20and%20would%20like%20to%20connect%20with%20you!" target="_blank" rel="noopener noreferrer" class="powered-by-neurox inline-footer">
        <span>Powered by</span>
        <img src="<?= e(url('uploads/branding/neurox-logo.png')) ?>" alt="Neurox Technology">
        <strong>Neurox Technology</strong>
        <span>&middot; By Zaheer Abbas</span>
      </a>
    </footer>
  </div>
</div>

<!-- Sticky Mobile Bottom App Navigation -->
<?php $curF = basename((string)($_SERVER['PHP_SELF'] ?? 'index.php')); ?>
<nav class="admin-bottom-nav" aria-label="Quick admin navigation">
  <a class="abn-item <?= $curF === 'index.php' ? 'active' : '' ?>" href="<?= e(url('admin/index.php')) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
    <span>Home</span>
  </a>
  <a class="abn-item <?= $curF === 'announcements.php' ? 'active' : '' ?>" href="<?= e(url('admin/announcements.php')) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    <span>Announce</span>
  </a>
  <a class="abn-item <?= $curF === 'campaigns.php' ? 'active' : '' ?>" href="<?= e(url('admin/campaigns.php')) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
    <span>Campaigns</span>
  </a>
  <a class="abn-item <?= $curF === 'gallery.php' ? 'active' : '' ?>" href="<?= e(url('admin/gallery.php')) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
    <span>Gallery</span>
  </a>
  <button type="button" class="abn-item" id="bottomMenuBtn" aria-label="Open all admin modules">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    <span>Menu</span>
  </button>
</nav>

<script>
(function(){
  const sb = document.getElementById('adminSidebar');
  const bd = document.getElementById('sidebarBackdrop');
  const openMenu = () => { if (sb) sb.classList.add('open'); if (bd) bd.classList.add('open'); };
  const closeMenu = () => { if (sb) sb.classList.remove('open'); if (bd) bd.classList.remove('open'); };

  document.getElementById('sidebarToggle')?.addEventListener('click', openMenu);
  document.getElementById('bottomMenuBtn')?.addEventListener('click', openMenu);
  document.getElementById('sidebarClose')?.addEventListener('click', closeMenu);
  bd?.addEventListener('click', closeMenu);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });

  // Auto-label ALL tables inside .table-wrap for clean mobile card view
  document.querySelectorAll('.table-wrap table').forEach(table => {
    const headers = [...table.querySelectorAll('thead th')].map(th => th.textContent.trim());
    table.querySelectorAll('tbody tr').forEach(tr => {
      [...tr.querySelectorAll('td')].forEach((td, i) => {
        if (!td.hasAttribute('data-label') && headers[i]) td.setAttribute('data-label', headers[i]);
      });
    });
  });

  // Register Admin PWA Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('<?= e(url('admin/sw.js')) ?>', { scope: '<?= e(url('admin/')) ?>' }).catch(() => {});
    });
  }

  // Direct One-Tap Install App Button (strictly native install prompt — no text toast, auto-hides when installed)
  const installBtns = document.querySelectorAll('.pwa-install-trigger');
  const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
  let deferredPrompt = window.__afaDeferredPrompt || null;

  const hideInstallButtons = () => installBtns.forEach(b => { b.hidden = true; });
  const showInstallButtons = () => {
    if (isStandalone) return;
    installBtns.forEach(b => { b.hidden = false; });
  };

  if (isStandalone) {
    hideInstallButtons();
  } else {
    // Only show when browser actually exposes the direct native install prompt
    if (deferredPrompt) {
      showInstallButtons();
    } else {
      hideInstallButtons();
    }
    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredPrompt = e;
      window.__afaDeferredPrompt = e;
      showInstallButtons();
    });
    window.addEventListener('appinstalled', () => {
      deferredPrompt = null;
      window.__afaDeferredPrompt = null;
      hideInstallButtons();
    });
    installBtns.forEach(btn => {
      btn.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const choice = await deferredPrompt.userChoice;
        if (choice && choice.outcome === 'accepted') {
          hideInstallButtons();
        }
        deferredPrompt = null;
        window.__afaDeferredPrompt = null;
      });
    });
  }
})();
</script>
</body>
</html>
