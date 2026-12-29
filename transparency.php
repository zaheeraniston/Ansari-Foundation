<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Transparency & Official Notices';

$pdo = db();
$docCat = trim((string)($_GET['cat'] ?? 'All'));
$docCats = $pdo->query('SELECT DISTINCT category FROM documents WHERE is_public = 1 ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

if ($docCat === '' || $docCat === 'All') {
    $docs = $pdo->query("SELECT * FROM documents WHERE is_public = 1 ORDER BY issue_date DESC, id DESC")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE is_public = 1 AND category = ? ORDER BY issue_date DESC, id DESC");
    $stmt->execute([$docCat]);
    $docs = $stmt->fetchAll();
}
$notices = $pdo->query("SELECT * FROM notices WHERE status = 'issued' ORDER BY issue_date DESC, id DESC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Accountability Portal</span>
    <h1>Transparency, Lists &amp; Official Notices</h1>
    <p>Registered under <?= e(setting('reg_authority')) ?> &middot; Reg. No: <?= e(setting('reg_number')) ?></p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div class="cred-strip">
      <div class="cred-item"><div class="lbl">Registration No</div><strong><?= e(setting('reg_number')) ?></strong></div>
      <div class="cred-item"><div class="lbl">Act / Authority</div><strong><?= e(setting('reg_authority')) ?></strong></div>
      <div class="cred-item"><div class="lbl">Established</div><strong><?= e(setting('est_date', '2025')) ?></strong></div>
      <div class="cred-item"><div class="lbl">Headquarters</div><strong>Bongaigaon, Assam</strong></div>
    </div>

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.35rem;">
      <div>
        <span class="eyebrow">Circulars &amp; Lists</span>
        <h2 style="margin:0;font-size:1.55rem;">Published Documents</h2>
      </div>
      <div class="pill-group">
        <a href="<?= e(url('transparency.php')) ?>" class="pill <?= ($docCat === 'All' || $docCat === '') ? 'active' : '' ?>">All</a>
        <?php foreach ($docCats as $dc): ?>
          <a href="<?= e(url('transparency.php?cat=' . urlencode($dc))) ?>" class="pill <?= $docCat === $dc ? 'active' : '' ?>"><?= e($dc) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Compact 4-Column Desktop / 2-Column Mobile Document Grid -->
    <div class="doc-grid-compact" style="margin-bottom:2.75rem;">
      <?php foreach ($docs as $doc):
        $isImg = preg_match('/\.(jpg|jpeg|png|webp)$/i', (string)$doc['file_path']);
      ?>
        <article class="doc-tile">
          <?php if ($isImg && !empty($doc['file_path'])): ?>
            <a href="<?= e(url($doc['file_path'])) ?>" data-lightbox="<?= e(url($doc['file_path'])) ?>" data-caption="<?= e($doc['title']) ?>" class="doc-tile-media" title="Tap to zoom">
              <img src="<?= e(url($doc['file_path'])) ?>" alt="<?= e($doc['title']) ?>" loading="lazy">
            </a>
          <?php endif; ?>
          <div class="doc-tile-body">
            <span class="card-kicker" style="font-size:.6rem;margin-bottom:.15rem;"><?= e($doc['category']) ?></span>
            <h3><?= e($doc['title']) ?></h3>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:.35rem;margin-top:auto;padding-top:.55rem;border-top:1px solid var(--border);font-size:.7rem;color:var(--muted);">
              <span><?= !empty($doc['issue_date']) ? e(date('d M Y', strtotime($doc['issue_date']))) : '' ?></span>
              <?php if (!empty($doc['file_path'])): ?>
                <a href="<?= e(url($doc['file_path'])) ?>" target="_blank" rel="noopener" style="color:var(--navy);font-weight:700;">Open &rarr;</a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($notices)): ?>
      <div class="section-head" style="margin-bottom:1.1rem;">
        <span class="eyebrow">Official Letterheads</span>
        <h2 style="font-size:1.55rem;">Issued Notices &amp; Letters</h2>
      </div>
      <div class="notice-ledger">
        <div class="notice-ledger-row head">
          <span>Ref. No</span>
          <span>Subject</span>
          <span>Issue Date</span>
          <span>Action</span>
        </div>
        <?php foreach ($notices as $n): ?>
          <div class="notice-ledger-row">
            <span style="font-family:monospace;font-size:.78rem;font-weight:700;color:var(--navy);"><?= e($n['ref_no']) ?></span>
            <div>
              <span class="badge badge-brass" style="margin-bottom:.2rem;"><?= e($n['doc_type']) ?></span>
              <div style="font-weight:700;color:var(--ink);font-size:.92rem;"><?= e($n['subject']) ?></div>
            </div>
            <span style="font-size:.82rem;color:var(--muted);"><?= e(date('d M Y', strtotime($n['issue_date']))) ?></span>
            <a href="<?= e(url('admin/notice-print.php?ref=' . rawurlencode($n['ref_no']))) ?>" target="_blank" class="btn btn-primary btn-sm">View Letter</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
