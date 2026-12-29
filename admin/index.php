<?php
declare(strict_types=1);
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/layout_start.php';

$pdo = db();
$verifiedSum = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM donations WHERE payment_status='verified'")->fetchColumn();
$pendingDonCount = (int)$pdo->query("SELECT COUNT(*) FROM donations WHERE payment_status='pending'")->fetchColumn();
$verifiedMembers = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status='verified'")->fetchColumn();
$activeVols = (int)$pdo->query("SELECT COUNT(*) FROM volunteers WHERE status IN ('approved','active')")->fetchColumn();
$certCount = (int)$pdo->query("SELECT COUNT(*) FROM certificates WHERE status='valid'")->fetchColumn();
$annCount = (int)$pdo->query("SELECT COUNT(*) FROM announcements WHERE is_published=1")->fetchColumn();

$monthlyStmt = $pdo->query("SELECT DATE_FORMAT(donated_at, '%b %Y') AS m, SUM(amount) AS total FROM donations WHERE payment_status='verified' GROUP BY YEAR(donated_at), MONTH(donated_at) ORDER BY YEAR(donated_at) DESC, MONTH(donated_at) DESC LIMIT 6");
$monthly = array_reverse($monthlyStmt->fetchAll());
$chartLabels = array_column($monthly, 'm');
$chartData = array_map('floatval', array_column($monthly, 'total'));

$campaigns = $pdo->query("SELECT * FROM campaigns ORDER BY featured DESC, id DESC LIMIT 4")->fetchAll();
$recentDonations = $pdo->query("SELECT d.*, c.title AS campaign_title FROM donations d LEFT JOIN campaigns c ON c.id = d.campaign_id ORDER BY d.donated_at DESC LIMIT 6")->fetchAll();
?>

<!-- Executive Welcome Strip -->
<div class="admin-hero-strip">
  <div>
    <h2>Welcome back, <?= e($admin['name']) ?></h2>
    <p><?= date('l, d F Y') ?> &middot; <?= e(setting('org_name', 'Ansari Foundation Assam')) ?> Control Center</p>
  </div>
  <div class="admin-hero-actions">
    <?php if ($pendingDonations > 0): ?>
      <a href="<?= e(url('admin/donations.php')) ?>" class="ah-pill"><?= $pendingDonations ?> Pending Donation<?= $pendingDonations === 1 ? '' : 's' ?></a>
    <?php endif; ?>
    <?php if ($pendingMembers > 0): ?>
      <a href="<?= e(url('admin/members.php')) ?>" class="ah-pill"><?= $pendingMembers ?> Member Request<?= $pendingMembers === 1 ? '' : 's' ?></a>
    <?php endif; ?>
    <?php if ($newInquiries > 0): ?>
      <a href="<?= e(url('admin/inquiries.php')) ?>" class="ah-pill"><?= $newInquiries ?> New Inquir<?= $newInquiries === 1 ? 'y' : 'ies' ?></a>
    <?php endif; ?>
    <a href="<?= e(url('index.php')) ?>" target="_blank" class="btn btn-brass btn-sm">Open Website</a>
  </div>
</div>

<!-- 1-Tap Quick Actions Hub (Mobile Friendly) -->
<div class="quick-actions-grid">
  <a href="<?= e(url('admin/announcements.php')) ?>" class="qa-tile brass">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></span>
    <span>Announce</span>
  </a>
  <a href="<?= e(url('admin/campaigns.php')) ?>" class="qa-tile">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg></span>
    <span>Campaigns</span>
  </a>
  <a href="<?= e(url('admin/gallery.php')) ?>" class="qa-tile green">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></span>
    <span>Gallery</span>
  </a>
  <a href="<?= e(url('admin/events.php')) ?>" class="qa-tile">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
    <span>Events</span>
  </a>
  <a href="<?= e(url('admin/news.php')) ?>" class="qa-tile green">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg></span>
    <span>News</span>
  </a>
  <a href="<?= e(url('admin/settings.php')) ?>" class="qa-tile brass">
    <span class="qa-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
    <span>Settings</span>
  </a>
</div>

<!-- Compact 2-col Mobile / 3-col Desktop KPIs -->
<div class="kpi-grid">
  <div class="kpi green">
    <div class="kpi-label">Verified Donations</div>
    <div class="kpi-val"><?= e(money_inr($verifiedSum)) ?></div>
  </div>
  <div class="kpi brass">
    <div class="kpi-label">Pending Donations</div>
    <div class="kpi-val"><?= $pendingDonCount ?></div>
  </div>
  <div class="kpi">
    <div class="kpi-label">Verified Members</div>
    <div class="kpi-val"><?= $verifiedMembers ?></div>
  </div>
  <div class="kpi green">
    <div class="kpi-label">Active Volunteers</div>
    <div class="kpi-val"><?= $activeVols ?></div>
  </div>
  <div class="kpi">
    <div class="kpi-label">Certificates Issued</div>
    <div class="kpi-val"><?= $certCount ?></div>
  </div>
  <div class="kpi brass">
    <div class="kpi-label">Live Announcements</div>
    <div class="kpi-val"><?= $annCount ?></div>
  </div>
</div>

<div class="form-grid form-grid-2">
  <div class="panel">
    <div class="panel-head">
      <h2>Monthly Verified Donations</h2>
      <a href="<?= e(url('admin/reports.php?export=donations')) ?>" class="btn btn-outline btn-sm">Export CSV</a>
    </div>
    <?php if (empty($chartLabels)): ?>
      <p style="font-size:.86rem;color:var(--muted);margin:0;">No verified donations recorded yet. Add or verify donations to see monthly trends.</p>
    <?php else: ?>
      <canvas id="donationsChart" height="190"></canvas>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Campaigns Overview</h2>
      <a href="<?= e(url('admin/campaigns.php')) ?>" class="btn btn-outline btn-sm">Manage</a>
    </div>
    <?php foreach ($campaigns as $c):
      $pct = (float)$c['target_amount'] > 0 ? min(100, round(((float)$c['raised_amount'] / (float)$c['target_amount']) * 100)) : 0;
    ?>
      <div style="margin-bottom:.9rem;padding-bottom:.8rem;border-bottom:1px solid #f1f5f9;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;font-size:.84rem;">
          <strong><?= e($c['title']) ?></strong>
          <?php if (!empty($c['accepts_donations'])): ?>
            <span class="badge badge-green"><?= $pct ?>%</span>
          <?php else: ?>
            <span class="badge badge-navy">Funded</span>
          <?php endif; ?>
        </div>
        <?php if (!empty($c['accepts_donations'])): ?>
          <div style="height:6px;background:#e2e8f0;border-radius:99px;margin:.35rem 0;overflow:hidden;">
            <span style="display:block;height:100%;width:<?= $pct ?>%;background:var(--forest);"></span>
          </div>
          <div style="font-size:.74rem;color:var(--muted);"><?= e(money_inr($c['raised_amount'])) ?> of <?= e(money_inr($c['target_amount'])) ?></div>
        <?php else: ?>
          <div style="font-size:.74rem;color:var(--muted);margin-top:.2rem;"><?= e($c['category']) ?> &middot; <?= e($c['location']) ?></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Recent Donations</h2>
    <a href="<?= e(url('admin/donations.php')) ?>" class="btn btn-primary btn-sm">All Donations</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Receipt</th><th>Donor</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($recentDonations)): ?>
          <tr><td colspan="5" style="color:var(--muted);text-align:center;">No donations yet.</td></tr>
        <?php else: foreach ($recentDonations as $d): ?>
          <tr>
            <td><code><?= e($d['receipt_no']) ?></code></td>
            <td><?= e($d['donor_name']) ?><br><small style="color:var(--muted);"><?= e($d['donor_phone']) ?></small></td>
            <td><strong><?= e(money_inr($d['amount'])) ?></strong></td>
            <td><span class="badge <?= $d['payment_status'] === 'verified' ? 'badge-green' : ($d['payment_status'] === 'failed' ? 'badge-red' : 'badge-brass') ?>"><?= e($d['payment_status']) ?></span></td>
            <td class="actions">
              <a class="btn btn-outline btn-sm" href="<?= e(url('receipt.php?no=' . rawurlencode($d['receipt_no']))) ?>" target="_blank">80G</a>
              <a class="btn btn-forest btn-sm" href="<?= e(url('admin/donations.php?send_wa=' . (int)$d['id'])) ?>" target="_blank">WA</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (!empty($chartLabels)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('donationsChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($chartLabels) ?>,
    datasets: [{ label: 'INR', data: <?= json_encode($chartData) ?>, backgroundColor: '#0f2744', borderRadius: 6 }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
