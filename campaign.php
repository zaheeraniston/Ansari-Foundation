<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare('SELECT * FROM campaigns WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$campaign = $stmt->fetch();
if (!$campaign) {
    redirect('campaigns.php');
}

$pageTitle = (string)$campaign['title'];
$pct = (float)$campaign['target_amount'] > 0 ? min(100, round(((float)$campaign['raised_amount'] / (float)$campaign['target_amount']) * 100)) : 0;
$updates = array_filter(array_map('trim', explode("\n", (string)($campaign['impact_updates'] ?? ''))));
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);"><?= e($campaign['category']) ?> &middot; <?= e($campaign['location']) ?></span>
    <h1><?= e($campaign['title']) ?></h1>
    <p><?= e($campaign['short_desc']) ?></p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div style="display:grid;gap:2rem;grid-template-columns:1fr;" class="campaign-detail-grid">
      <div class="grid" style="grid-template-columns:1.6fr 1fr;gap:2rem;align-items:start;">
        <div>
          <?php if (!empty($campaign['image'])): ?>
            <img src="<?= e(url($campaign['image'])) ?>" alt="<?= e($campaign['title']) ?>" style="width:100%;max-height:520px;object-fit:contain;background:var(--stone);border-radius:6px;border:1px solid var(--border-strong);margin-bottom:1.5rem;">
          <?php endif; ?>

          <h2>About This Campaign</h2>
          <div style="color:var(--ink-body);font-size:.95rem;line-height:1.7;">
            <?= nl2br(e((string)$campaign['description'])) ?>
          </div>

          <?php if (!empty($updates)): ?>
            <h3 style="margin-top:2rem;">Impact Timeline</h3>
            <ul style="list-style:none;padding:0;margin:0;border-left:2px solid var(--forest);padding-left:1.25rem;">
              <?php foreach ($updates as $u): ?>
                <li style="margin-bottom:.85rem;font-size:.92rem;color:var(--ink-body);"><?= e($u) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <aside class="card" style="position:sticky;top:88px;">
          <div class="card-body">
            <span class="badge <?= $campaign['status'] === 'completed' ? 'badge-navy' : 'badge-green' ?>" style="align-self:flex-start;margin-bottom:.75rem;"><?= e($campaign['status']) ?></span>
            <?php if (!empty($campaign['accepts_donations'])): ?>
              <div style="font-family:var(--font-serif);font-size:2rem;font-weight:700;color:var(--navy);"><?= e(money_inr($campaign['raised_amount'])) ?></div>
              <div style="font-size:.82rem;color:var(--muted);">raised of <?= e(money_inr($campaign['target_amount'])) ?> goal</div>
              <div class="progress" style="margin:.85rem 0;"><span style="width:<?= $pct ?>%"></span></div>
              <div style="display:flex;justify-content:space-between;font-size:.8rem;color:var(--muted);margin-bottom:1.25rem;">
                <span><?= $pct ?>% funded</span>
                <span><?= number_format((int)$campaign['beneficiaries']) ?>+ beneficiaries</span>
              </div>
              <a href="<?= e(url('donate.php?campaign=' . (int)$campaign['id'])) ?>" class="btn btn-brass btn-block" style="margin-bottom:.6rem;">Donate to This Cause</a>
            <?php else: ?>
              <div style="font-size:1.15rem;font-weight:700;color:var(--navy);margin-bottom:.35rem;">Funded Initiative</div>
              <p style="font-size:.86rem;color:var(--muted);margin:0 0 1rem;">This program is directly organized by Ansari Foundation Assam without a public fundraising goal listed here.</p>
              <div style="font-size:.84rem;color:var(--navy);font-weight:600;padding:.65rem .8rem;background:var(--stone);border-radius:8px;margin-bottom:1.15rem;">
                <?= number_format((int)$campaign['beneficiaries']) ?>+ beneficiaries reached
              </div>
            <?php endif; ?>
            <a href="<?= e(whatsapp_general_url('Please share more details about: ' . $campaign['title'] . ' — ' . full_url('campaign.php?slug=' . $campaign['slug']))) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-block">Ask / Share on WhatsApp</a>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

<style>
@media (max-width: 860px) {
  .campaign-detail-grid > .grid { grid-template-columns: 1fr !important; }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
