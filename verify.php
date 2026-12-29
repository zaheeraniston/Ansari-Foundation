<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Verify Portal';

$q = trim((string)($_GET['q'] ?? ''));
$result = null;
$resultType = '';

if ($q !== '') {
    $pdo = db();

    $stmt = $pdo->prepare('SELECT * FROM members WHERE member_code = ? LIMIT 1');
    $stmt->execute([$q]);
    if ($row = $stmt->fetch()) {
        $result = $row;
        $resultType = 'member';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM certificates WHERE cert_code = ? LIMIT 1');
        $stmt->execute([$q]);
        if ($row = $stmt->fetch()) {
            $result = $row;
            $resultType = 'certificate';
        } else {
            $stmt = $pdo->prepare('SELECT d.*, c.title AS campaign_title FROM donations d LEFT JOIN campaigns c ON c.id = d.campaign_id WHERE d.receipt_no = ? LIMIT 1');
            $stmt->execute([$q]);
            if ($row = $stmt->fetch()) {
                $result = $row;
                $resultType = 'donation';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Public Verification Desk</span>
    <h1>Verify Member, Certificate or Receipt</h1>
    <p>Confirm authenticity of any official document issued by Ansari Foundation Assam directly from our live database.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container" style="max-width:780px;">
    <div class="verify-desk">
      <span class="eyebrow" style="margin-bottom:.65rem;">Instant Lookup</span>
      <h2 style="font-size:1.45rem;margin-bottom:.9rem;">Enter Reference Code</h2>
      <form method="get" class="verify-form">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="e.g., AFA-80G-2026-0001" required style="font-family:monospace;">
        <button type="submit" class="btn btn-gold">Verify Now &rarr;</button>
      </form>
      <div class="verify-tips">
        <div class="verify-tip"><strong>AFA-M-...</strong>Member ID verification</div>
        <div class="verify-tip"><strong>AFA-C-...</strong>Certificate validation</div>
        <div class="verify-tip"><strong>AFA-80G-...</strong>Donation receipt lookup</div>
      </div>
    </div>

    <?php if ($q !== '' && !$result): ?>
      <div class="alert alert-err">No official record found matching <strong><?= e($q) ?></strong>. Please double-check the code or contact the foundation office.</div>
    <?php elseif ($resultType === 'member'): ?>
      <div class="card" style="border-top:4px solid var(--forest);">
        <div class="card-body">
          <span class="badge <?= $result['status'] === 'verified' ? 'badge-green' : 'badge-brass' ?>" style="align-self:flex-start;margin-bottom:.6rem;">Member &middot; <?= e($result['status']) ?></span>
          <h2 style="font-size:1.45rem;margin-bottom:.5rem;"><?= e($result['full_name']) ?></h2>
          <p style="font-size:.92rem;color:var(--ink-body);margin:0;line-height:1.8;">
            <strong>Member Code:</strong> <span style="font-family:monospace;"><?= e($result['member_code']) ?></span><br>
            <strong>Type:</strong> <?= e($result['membership_type']) ?> &middot; <strong>Designation:</strong> <?= e($result['designation']) ?><br>
            <strong>Location:</strong> <?= e($result['district']) ?>, <?= e($result['state']) ?>
          </p>
        </div>
      </div>
    <?php elseif ($resultType === 'certificate'): ?>
      <div class="card" style="border-top:4px solid var(--forest);">
        <div class="card-body">
          <span class="badge <?= $result['status'] === 'valid' ? 'badge-green' : 'badge-red' ?>" style="align-self:flex-start;margin-bottom:.6rem;">Certificate &middot; <?= e($result['status']) ?></span>
          <h2 style="font-size:1.45rem;margin-bottom:.5rem;"><?= e($result['recipient_name']) ?></h2>
          <p style="font-size:.92rem;color:var(--ink-body);margin:0;line-height:1.8;">
            <strong>Code:</strong> <span style="font-family:monospace;"><?= e($result['cert_code']) ?></span><br>
            <strong>Type:</strong> <?= e($result['cert_type']) ?><br>
            <strong>Issued On:</strong> <?= e(date('d F Y', strtotime($result['issue_date']))) ?>
          </p>
          <?php if (!empty($result['remarks'])): ?><p class="card-text" style="margin:.75rem 0 0;"><?= e($result['remarks']) ?></p><?php endif; ?>
        </div>
      </div>
    <?php elseif ($resultType === 'donation'): ?>
      <div class="card" style="border-top:4px solid var(--forest);">
        <div class="card-body">
          <span class="badge <?= $result['payment_status'] === 'verified' ? 'badge-green' : 'badge-brass' ?>" style="align-self:flex-start;margin-bottom:.6rem;">Receipt &middot; <?= e($result['payment_status']) ?></span>
          <h2 style="font-size:1.45rem;margin-bottom:.5rem;"><?= e(money_inr($result['amount'])) ?> &mdash; <?= e($result['donor_name']) ?></h2>
          <p style="font-size:.92rem;color:var(--ink-body);margin:0 0 1.15rem;line-height:1.8;">
            <strong>Receipt No:</strong> <span style="font-family:monospace;"><?= e($result['receipt_no']) ?></span><br>
            <strong>Cause:</strong> <?= e($result['campaign_title'] ?: 'General Fund') ?><br>
            <strong>Date:</strong> <?= e(date('d F Y', strtotime($result['donated_at']))) ?>
          </p>
          <a href="<?= e(url('receipt.php?no=' . rawurlencode($result['receipt_no']))) ?>" class="btn btn-primary btn-sm" style="align-self:flex-start;">Open Printable Receipt &rarr;</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
