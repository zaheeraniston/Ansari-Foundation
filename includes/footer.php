  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-row">
            <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>" class="footer-logo">
            <div>
              <div class="footer-brand-name"><?= e(setting('org_name')) ?></div>
              <div class="footer-brand-sub">Est. <?= e(setting('est_date', '2025')) ?> &middot; Assam, India</div>
            </div>
          </div>
          <p style="font-size:.86rem;line-height:1.6;margin:0 0 .85rem;"><?= e(setting('meta_description')) ?></p>
          <p style="font-size:.76rem;color:rgba(255,255,255,.65);margin:0;">Reg. No: <?= e(setting('reg_number')) ?></p>
        </div>

        <div>
          <h4>Quick Links</h4>
          <ul>
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li><a href="<?= e(url('markaz-academy.php')) ?>" style="color:var(--brass-light);font-weight:600;">Markaz Ideal Academy</a></li>
            <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
            <li><a href="<?= e(url('campaigns.php')) ?>">Campaigns &amp; Drives</a></li>
            <li><a href="<?= e(url('events.php')) ?>">Events</a></li>
            <li><a href="<?= e(url('gallery.php')) ?>">Photo &amp; Video Gallery</a></li>
            <li><a href="<?= e(url('news.php')) ?>">News &amp; Press Releases</a></li>
          </ul>
        </div>

        <div>
          <h4>Get Involved</h4>
          <ul>
            <li><a href="<?= e(url('donate.php')) ?>">Donate Online (UPI / Bank)</a></li>
            <li><a href="<?= e(url('join.php')) ?>">Become a Member</a></li>
            <li><a href="<?= e(url('join.php?tab=volunteer')) ?>">Join as Volunteer</a></li>
            <li><a href="<?= e(url('verify.php')) ?>">Verify Receipt / Certificate</a></li>
            <li><a href="<?= e(url('transparency.php')) ?>">Official Notices &amp; Lists</a></li>
            <li><a href="<?= e(url('admin/login.php')) ?>">Admin Portal</a></li>
          </ul>
        </div>

        <div>
          <h4>Registered Office</h4>
          <p style="font-size:.86rem;line-height:1.6;margin:0 0 .65rem;"><?= e(setting('address')) ?></p>
          <p style="font-size:.86rem;margin:0 0 .35rem;"><a href="tel:<?= e(setting('phone')) ?>"><?= e(setting('phone')) ?></a></p>
          <p style="font-size:.84rem;margin:0;word-break:break-word;"><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
        </div>
      </div>

      <div class="footer-bar" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:.5rem;">
        <span>&copy; <?= date('Y') ?> <?= e(setting('org_name')) ?>. All rights reserved.</span>
        <span>Registered under <?= e(setting('reg_authority')) ?></span>
      </div>

      <div class="dev-signature-wrapper">
        <div class="dev-signature-card">
          <div class="dev-badge-left">
            <div class="dev-tech-icon" aria-hidden="true">
              <img src="<?= e(url('uploads/branding/neurox-logo.png')) ?>" alt="Neurox Technology">
            </div>
            <div class="dev-text-group">
              <div class="dev-crafted-label">
                <span>Designed &amp; Developed By</span>
                <a href="https://neuroxtechnology.com" target="_blank" rel="noopener noreferrer" class="dev-company-name">Neurox Technology</a>
              </div>
              <div class="dev-author-tag">
                <span>By -</span>
                <strong>Zaheer Abbas</strong>
              </div>
            </div>
          </div>

          <div class="dev-actions-right">
            <span class="dev-connect-prompt">Connect Directly:</span>
            <div class="dev-social-buttons">
              <a href="https://wa.me/918453031680?text=Hello%20Neurox%20Technology%2C%20I%20visited%20your%20project%20and%20would%20like%20to%20connect%20with%20you!" target="_blank" rel="noopener noreferrer" class="dev-btn dev-btn-whatsapp">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.33-1.66a11.87 11.87 0 0 0 5.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.88 9.88 0 0 1-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.82 9.82 0 0 1 2.9 7c0 5.46-4.44 9.89-9.89 9.89z"/></svg>
                <span>WhatsApp</span>
              </a>
              <a href="https://www.instagram.com/neuroxtechnology/" target="_blank" rel="noopener noreferrer" class="dev-btn dev-btn-insta">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                <span>Instagram</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Clean WhatsApp Floating Link -->
  <a href="<?= e(whatsapp_general_url('Hello Ansari Foundation Assam, I would like to inquire about your programs.')) ?>" target="_blank" rel="noopener" class="wa-float" aria-label="Chat on WhatsApp">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.33-1.66a11.87 11.87 0 0 0 5.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.88 9.88 0 0 1-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.82 9.82 0 0 1 2.9 7c0 5.46-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.88 1.21 3.08.15.2 2.09 3.19 5.06 4.47.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
    <span>WhatsApp</span>
  </a>

  <!-- Global Gallery Lightbox -->
  <div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer">
    <div class="lightbox-inner">
      <img id="lightboxImg" src="" alt="Preview">
      <div class="lightbox-cap">
        <span id="lightboxCaption"></span>
        <button type="button" id="lightboxClose" class="btn btn-outline btn-sm">Close</button>
      </div>
    </div>
  </div>

  <?php
  // Global Website Pop-up Announcement (triggered once per session when Admin turns Pop-up ON)
  $popupAnn = null;
  try {
      $popupAnn = db()->query("SELECT * FROM announcements WHERE is_published = 1 AND show_popup = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) ORDER BY is_pinned DESC, FIELD(priority,'urgent','important','normal'), publish_date DESC, id DESC LIMIT 1")->fetch() ?: null;
  } catch (Throwable $e) {
      $popupAnn = null;
  }
  if ($popupAnn):
      $popUrl = trim((string)($popupAnn['action_url'] ?? ''));
      $popExt = preg_match('/^https?:\/\//i', $popUrl);
      $popHref = $popUrl !== '' ? ($popExt ? $popUrl : url($popUrl)) : '';
      $popKey = 'afa_ann_popup_seen_' . (int)$popupAnn['id'] . '_' . (string)strtotime($popupAnn['updated_at'] ?? 'now');
  ?>
  <div id="annPopupModal" class="ann-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="annPopupTitle">
    <div class="ann-modal-card">
      <div class="ann-modal-top">
        <span class="ann-modal-kicker">
          <span class="ann-live-dot" aria-hidden="true"></span>
          <?= $popupAnn['priority'] === 'urgent' ? 'Urgent Announcement' : ($popupAnn['priority'] === 'important' ? 'Official Announcement' : 'Latest Update') ?>
        </span>
        <button type="button" id="annPopupClose" class="ann-modal-close" aria-label="Close announcement">&times;</button>
      </div>
      <?php if (!empty($popupAnn['attachment_path'])): ?>
        <div class="ann-modal-media">
          <img src="<?= e(url($popupAnn['attachment_path'])) ?>" alt="<?= e($popupAnn['title']) ?>">
        </div>
      <?php endif; ?>
      <div class="ann-modal-body">
        <div class="ann-modal-date"><?= e(date('d F Y', strtotime($popupAnn['publish_date']))) ?></div>
        <h3 id="annPopupTitle"><?= e($popupAnn['title']) ?></h3>
        <p><?= nl2br(e($popupAnn['message'])) ?></p>
        <div class="ann-modal-actions">
          <?php if ($popHref !== ''): ?>
            <a href="<?= e($popHref) ?>" <?= $popExt ? 'target="_blank" rel="noopener"' : '' ?> class="btn <?= $popupAnn['priority'] === 'urgent' ? 'btn-gold' : 'btn-primary' ?>" id="annPopupCta"><?= e($popupAnn['action_label'] ?: 'View Details') ?> &rarr;</a>
          <?php endif; ?>
          <button type="button" id="annPopupDismiss" class="btn btn-outline">Close</button>
        </div>
      </div>
    </div>
  </div>
  <script>
  (function () {
    const modal = document.getElementById('annPopupModal');
    if (!modal) return;
    const key = <?= json_encode($popKey) ?>;
    if (sessionStorage.getItem(key) === '1') return;
    const closePopup = () => {
      modal.classList.remove('open');
      sessionStorage.setItem(key, '1');
    };
    setTimeout(() => modal.classList.add('open'), 450);
    document.getElementById('annPopupClose')?.addEventListener('click', closePopup);
    document.getElementById('annPopupDismiss')?.addEventListener('click', closePopup);
    document.getElementById('annPopupCta')?.addEventListener('click', () => sessionStorage.setItem(key, '1'));
    modal.addEventListener('click', (e) => { if (e.target === modal) closePopup(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('open')) closePopup(); });
  })();
  </script>
  <?php endif; ?>

  <script src="<?= e(url('assets/js/app.js')) ?>?v=<?= (int)@filemtime(dirname(__DIR__) . '/assets/js/app.js') ?>"></script>
</body>
</html>
