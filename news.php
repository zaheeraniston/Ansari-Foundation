<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'News & Press Releases';
$posts = db()->query("SELECT * FROM news_posts WHERE status='published' ORDER BY published_at DESC, id DESC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Pressroom &amp; Media</span>
    <h1>News &amp; Press Releases</h1>
    <p>Official press briefings, field reports, and public announcements from Ansari Foundation Assam.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container" style="max-width:1020px;">
    <?php if (!empty($posts)):
      $lead = $posts[0];
      $others = array_slice($posts, 1);
    ?>
      <!-- Featured Lead Press Story -->
      <article class="news-lead-card">
        <?php if (!empty($lead['image'])): ?>
          <div class="news-lead-media">
            <img src="<?= e(url($lead['image'])) ?>" alt="<?= e($lead['title']) ?>" loading="lazy">
          </div>
        <?php endif; ?>
        <div class="card-body" style="padding:1.5rem;justify-content:center;">
          <span class="card-kicker">Featured &middot; <?= e($lead['category']) ?> &middot; <?= e(date('d M Y', strtotime($lead['published_at']))) ?></span>
          <h2 class="card-title" style="font-size:1.45rem;margin-bottom:.5rem;"><a href="<?= e(url('post.php?slug=' . urlencode($lead['slug']))) ?>"><?= e($lead['title']) ?></a></h2>
          <p class="card-text" style="font-size:.9rem;margin-bottom:1.1rem;"><?= e($lead['excerpt']) ?></p>
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
            <span style="font-size:.78rem;color:var(--muted);">By <?= e($lead['author']) ?></span>
            <a href="<?= e(url('post.php?slug=' . urlencode($lead['slug']))) ?>" class="btn btn-gold btn-sm">Read Story &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Compact 2-Column Press Grid -->
      <?php if (!empty($others)): ?>
        <div class="news-grid-2">
          <?php foreach ($others as $i => $p): ?>
            <article class="news-compact-card">
              <?php if (!empty($p['image'])): ?>
                <div class="news-compact-media">
                  <img src="<?= e(url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                </div>
              <?php endif; ?>
              <div class="card-body" style="padding:1.15rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.3rem;">
                  <span class="card-kicker" style="margin:0;font-size:.64rem;"><?= e($p['category']) ?> &middot; <?= e(date('d M Y', strtotime($p['published_at']))) ?></span>
                  <span style="font-family:var(--font-serif);font-weight:700;color:var(--brass);"><?= sprintf('%02d', $i + 2) ?></span>
                </div>
                <h3 class="card-title" style="font-size:1.08rem;margin-bottom:.4rem;"><a href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>"><?= e($p['title']) ?></a></h3>
                <p class="card-text" style="font-size:.84rem;margin-bottom:.85rem;"><?= e($p['excerpt']) ?></p>
                <div class="card-footer" style="padding-top:.75rem;">
                  <span style="font-size:.76rem;color:var(--muted);"><?= e($p['author']) ?></span>
                  <a href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-outline btn-sm">Read &rarr;</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="alert alert-info">No news posts published yet.</div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
