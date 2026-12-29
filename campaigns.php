<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Campaigns & Drives';

$status = $_GET['status'] ?? 'all';
if (!in_array($status, ['all', 'ongoing', 'completed'], true)) {
    $status = 'all';
}

$pdo = db();
if ($status === 'all') {
    $campaigns = $pdo->query('SELECT * FROM campaigns ORDER BY featured DESC, id DESC')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM campaigns WHERE status = ? ORDER BY featured DESC, id DESC');
    $stmt->execute([$status]);
    $campaigns = $stmt->fetchAll();
}

$totals = $pdo->query('SELECT COALESCE(SUM(IF(accepts_donations=1,raised_amount,0)),0) AS raised, COALESCE(SUM(beneficiaries),0) AS ben, COUNT(*) AS cnt, COALESCE(SUM(accepts_donations),0) AS don_cnt FROM campaigns')->fetch();
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Programs &amp; Drives</span>
    <h1>Campaigns &amp; Active Causes</h1>
    <p>Transparently tracked relief drives, school kits, and scholarship initiatives serving families across Assam.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div class="camp-kpi-bar">
      <?php if ((int)$totals['don_cnt'] > 0): ?>
        <div class="camp-kpi-item">
          <strong><?= e(money_inr($totals['raised'])) ?></strong>
          <span>Total Raised</span>
        </div>
      <?php else: ?>
        <div class="camp-kpi-item">
          <strong>Assam</strong>
          <span>Community Initiatives</span>
        </div>
      <?php endif; ?>
      <div class="camp-kpi-item">
        <strong><?= number_format((int)$totals['ben']) ?>+</strong>
        <span>Lives Reached</span>
      </div>
      <div class="camp-kpi-item">
        <strong><?= (int)$totals['cnt'] ?></strong>
        <span>Active &amp; Past Drives</span>
      </div>
    </div>

    <div class="pill-group" style="margin-bottom:1.5rem;">
      <?php foreach (['all' => 'All Campaigns', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $k => $label): ?>
        <a href="<?= e(url('campaigns.php?status=' . $k)) ?>" class="pill <?= $status === $k ? 'active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="camp-grid-compact" style="margin-bottom:2.5rem;">
      <?php foreach ($campaigns as $c):
        $pct = (float)$c['target_amount'] > 0 ? min(100, round(((float)$c['raised_amount'] / (float)$c['target_amount']) * 100)) : 0;
      ?>
        <article class="camp-compact-card">
          <?php if (!empty($c['image'])): ?>
            <div class="camp-compact-media"><img src="<?= e(url($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="card-body" style="padding:1.1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:.4rem;margin-bottom:.35rem;">
              <span class="card-kicker" style="margin:0;font-size:.64rem;"><?= e($c['category']) ?></span>
              <span class="badge <?= $c['status'] === 'completed' ? 'badge-navy' : 'badge-green' ?>"><?= e($c['status']) ?></span>
            </div>
            <h2 class="card-title" style="font-size:1.08rem;margin-bottom:.35rem;"><?= e($c['title']) ?></h2>
            <p class="card-text" style="font-size:.83rem;margin-bottom:.65rem;"><?= e($c['short_desc']) ?></p>
            <?php if (!empty($c['accepts_donations'])): ?>
              <div class="progress"><span style="width:<?= $pct ?>%"></span></div>
              <div class="progress-meta" style="font-size:.76rem;margin-bottom:.85rem;">
                <span><strong><?= e(money_inr($c['raised_amount'])) ?></strong></span>
                <span>of <?= e(money_inr($c['target_amount'])) ?> (<?= $pct ?>%)</span>
              </div>
              <div style="display:flex;gap:.5rem;margin-top:auto;">
                <a href="<?= e(url('campaign.php?slug=' . urlencode($c['slug']))) ?>" class="btn btn-outline btn-sm" style="flex:1;">Details</a>
                <a href="<?= e(url('donate.php?campaign=' . (int)$c['id'])) ?>" class="btn btn-gold btn-sm" style="flex:1;">Donate</a>
              </div>
            <?php else: ?>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-top:auto;padding-top:.7rem;border-top:1px solid var(--border);">
                <span class="badge badge-navy">Funded</span>
                <a href="<?= e(url('campaign.php?slug=' . urlencode($c['slug']))) ?>" class="btn btn-outline btn-sm">Details &rarr;</a>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-strip-navy">
      <div>
        <h3>100% Accountable &amp; Verifiable</h3>
        <p>Every donation receipt can be verified instantly on our public portal.</p>
      </div>
      <div style="display:flex;gap:.65rem;flex-wrap:wrap;">
        <a href="<?= e(url('verify.php')) ?>" class="btn btn-gold">Verify Receipt</a>
        <a href="<?= e(url('transparency.php')) ?>" class="btn btn-outline-light">Official Records</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
