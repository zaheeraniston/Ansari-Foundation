<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Photo & Video Gallery';

$cat = trim((string)($_GET['cat'] ?? 'All'));
$pdo = db();
$cats = $pdo->query('SELECT DISTINCT category FROM gallery_items ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$totalCount = (int)$pdo->query('SELECT COUNT(*) FROM gallery_items')->fetchColumn();

if ($cat === '' || $cat === 'All') {
    $items = $pdo->query('SELECT * FROM gallery_items ORDER BY featured DESC, id DESC')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM gallery_items WHERE category = ? ORDER BY featured DESC, id DESC');
    $stmt->execute([$cat]);
    $items = $stmt->fetchAll();
}

$photos = array_values(array_filter($items, fn($g) => $g['media_type'] !== 'video'));
$videos = array_values(array_filter($items, fn($g) => $g['media_type'] === 'video' && !empty($g['video_url'])));
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Media Archive &middot; <?= $totalCount ?> Items</span>
    <h1>Photo &amp; Video Gallery</h1>
    <p>Compact photo archive — tap any thumbnail to zoom full screen in high clarity.</p>
  </div>
</section>

<section class="section section-ivory" style="padding:2.5rem 0 3.5rem;">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
      <div class="pill-group">
        <a href="<?= e(url('gallery.php')) ?>" class="pill <?= ($cat === 'All' || $cat === '') ? 'active' : '' ?>">All (<?= $totalCount ?>)</a>
        <?php foreach ($cats as $c): ?>
          <a href="<?= e(url('gallery.php?cat=' . urlencode($c))) ?>" class="pill <?= $cat === $c ? 'active' : '' ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
      </div>
      <span style="font-size:0.8rem;color:var(--muted);font-weight:600;">Showing <?= count($photos) ?> photo<?= count($photos) === 1 ? '' : 's' ?> &middot; Tap to zoom</span>
    </div>

    <!-- Dense Compact Square Thumbnail Grid (5-col desktop, 4-col tablet, 3-col mobile) -->
    <?php if (!empty($photos)): ?>
      <div class="gal-grid-dense">
        <?php foreach ($photos as $g): ?>
          <a href="<?= e(url((string)$g['file_path'])) ?>"
             data-lightbox="<?= e(url((string)$g['file_path'])) ?>"
             data-caption="<?= e($g['title']) ?> — <?= e($g['district']) ?><?= !empty($g['caption']) ? ' · ' . e($g['caption']) : '' ?>"
             class="gal-tile"
             title="<?= e($g['title']) ?>">
            <img src="<?= e(url((string)$g['file_path'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
            <span class="gal-tile-zoom" aria-hidden="true">&#x26F6;</span>
            <span class="gal-tile-cap"><?= e($g['title']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No photos found in this category yet.</div>
    <?php endif; ?>

    <!-- Featured Event Video Compact Strip -->
    <div style="margin-top:2.75rem;padding-top:2rem;border-top:1px solid var(--border);">
      <div class="section-head" style="margin-bottom:1.25rem;">
        <span class="eyebrow">Video Record</span>
        <h2 style="font-size:1.55rem;">Featured Field Video</h2>
      </div>
      <div class="card" style="overflow:hidden;border-top:3px solid var(--brass);">
        <div class="cinema-grid" style="gap:0;">
          <div style="background:#000;">
            <video src="<?= e(url('uploads/videos/foundation-event-video.mp4')) ?>" poster="<?= e(url('uploads/videos/video-thumb.jpg')) ?>" controls preload="metadata" playsinline style="width:100%;max-height:300px;object-fit:contain;"></video>
          </div>
          <div class="card-body" style="justify-content:center;">
            <span class="card-kicker">Gossaidubi (Sournagar), Assam &middot; 1:56 Min</span>
            <h3 class="card-title">Smart Academy Educational Award Programme</h3>
            <p class="card-text" style="margin-bottom:1rem;">Ansari Foundation Assam leadership honoring meritorious students with Assamese Gamosa and distributing official certificates.</p>
            <a href="<?= e(url('transparency.php')) ?>" class="btn btn-primary btn-sm" style="align-self:flex-start;">Scholarship Lists &rarr;</a>
          </div>
        </div>
      </div>

      <?php if (!empty($videos)): ?>
        <div class="gal-video-grid">
          <?php foreach ($videos as $v): ?>
            <article class="card">
              <div class="card-body">
                <span class="card-kicker">Video &middot; <?= e($v['category']) ?></span>
                <h3 class="card-title" style="font-size:1rem;"><?= e($v['title']) ?></h3>
                <p class="card-text" style="font-size:.82rem;"><?= e($v['caption']) ?></p>
                <a href="<?= e($v['video_url']) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm" style="align-self:flex-start;">Watch Video &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
