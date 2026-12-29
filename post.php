<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare("SELECT * FROM news_posts WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) {
    redirect('news.php');
}

$pageTitle = (string)$post['title'];
$pageDesc = (string)$post['excerpt'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container" style="max-width:820px;">
    <span class="eyebrow" style="color:var(--brass-light);"><?= e($post['category']) ?> &middot; <?= e(date('d F Y', strtotime($post['published_at']))) ?></span>
    <h1><?= e($post['title']) ?></h1>
    <p>By <?= e($post['author']) ?></p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container" style="max-width:820px;">
    <?php if (!empty($post['image'])): ?>
      <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" style="width:100%;max-height:460px;object-fit:contain;background:var(--stone);border:1px solid var(--border-strong);border-radius:6px;margin-bottom:1.75rem;">
    <?php endif; ?>

    <div style="font-size:1rem;line-height:1.8;color:var(--ink-body);">
      <?php
        $allowedTags = '<p><br><strong><b><em><i><ul><ol><li><h2><h3><h4><a>';
        echo strip_tags((string)$post['content'], $allowedTags);
      ?>
    </div>

    <div style="margin-top:2rem;padding-top:1.25rem;border-top:1px solid var(--border);display:flex;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
      <a href="<?= e(url('news.php')) ?>" class="btn btn-outline btn-sm">&larr; Back to News</a>
      <a href="<?= e(whatsapp_general_url($post['title'] . "\n" . full_url('post.php?slug=' . $post['slug']))) ?>" target="_blank" rel="noopener" class="btn btn-forest btn-sm">Share on WhatsApp</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
