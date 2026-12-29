<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$no = trim((string)($_GET['no'] ?? ''));
$stmt = db()->prepare('SELECT d.*, c.title AS campaign_title FROM donations d LEFT JOIN campaigns c ON c.id = d.campaign_id WHERE d.receipt_no = ? LIMIT 1');
$stmt->execute([$no]);
$d = $stmt->fetch();

if (!$d) {
    http_response_code(404);
    die('Receipt not found. Please check your receipt number.');
}

$verifyUrl = full_url('verify.php?q=' . rawurlencode((string)$d['receipt_no']));
$waUrl = whatsapp_receipt_url($d);
$autoPrint = isset($_GET['print']) && $_GET['print'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Donation Receipt — <?= e($d['receipt_no']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <style>
    body { margin: 0; padding: 1.5rem; background: #f2efe9; font-family: 'Inter', sans-serif; color: #1b242c; }
    .toolbar { max-width: 780px; margin: 0 auto 1rem; display: flex; flex-wrap: wrap; gap: .5rem; justify-content: space-between; align-items: center; }
    .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem 1rem; border-radius: 5px; font-size: .84rem; font-weight: 600; text-decoration: none; border: 1px solid #d6d0c6; background: #fff; color: #123458; cursor: pointer; }
    .btn-primary { background: #123458; color: #fff; border-color: #123458; }
    .btn-forest { background: #1b5e3c; color: #fff; border-color: #1b5e3c; }
    .sheet { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #d6d0c6; border-top: 6px solid #123458; padding: 2rem; }
    .head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px solid #e3dfd7; padding-bottom: 1.25rem; margin-bottom: 1.5rem; align-items: center; }
    .head img { width: 64px; height: 64px; object-fit: contain; }
    h1 { font-family: 'Lora', Georgia, serif; font-size: 1.45rem; color: #123458; margin: 0; }
    .status { display: inline-block; padding: .2rem .65rem; border-radius: 3px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
    .verified { background: #e6f2eb; color: #1b5e3c; }
    .pending { background: #f8eed9; color: #7d5410; }
    .failed { background: #fbeaea; color: #9b2c2c; }
    table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: .9rem; }
    th, td { text-align: left; padding: .6rem .75rem; border: 1px solid #e3dfd7; }
    th { background: #faf9f6; width: 32%; color: #52606d; font-weight: 600; font-size: .82rem; }
    .foot { display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid #e3dfd7; }
    .sig { text-align: right; font-size: .84rem; }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .sheet { border: 0; border-top: 4px solid #123458; padding: 1.5rem; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="<?= e(url('index.php')) ?>" class="btn">&larr; Back to Website</a>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
      <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-forest">Share on WhatsApp</a>
      <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>
  </div>

  <?php if (isset($_GET['new']) && $_GET['new'] === '1'): ?>
    <div style="max-width:780px;margin:0 auto 1rem;padding:.85rem 1.1rem;background:#eff7f2;border:1px solid #b7dcc6;color:#13442b;border-radius:4px;font-size:.88rem;">
      Thank you! Your donation record <strong><?= e($d['receipt_no']) ?></strong> has been generated. Status will update to <strong>Verified</strong> once confirmed by the foundation team.
    </div>
  <?php endif; ?>

  <div class="sheet">
    <div class="head">
      <div style="display:flex;gap:1rem;align-items:center;">
        <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
        <div>
          <h1><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
          <div style="font-size:.76rem;color:#52606d;margin-top:.2rem;"><?= e(setting('address')) ?></div>
          <div style="font-size:.74rem;color:#52606d;">Reg. No: <?= e(setting('reg_number')) ?> &middot; <?= e(setting('phone')) ?></div>
        </div>
      </div>
      <div style="text-align:right;flex-shrink:0;">
        <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#52606d;font-weight:700;">Donation Receipt</div>
        <div style="font-family:monospace;font-weight:700;font-size:.95rem;color:#123458;margin:.2rem 0;"><?= e($d['receipt_no']) ?></div>
        <span class="status <?= e($d['payment_status']) ?>"><?= e($d['payment_status']) ?></span>
      </div>
    </div>

    <table>
      <tr><th>Received From</th><td><strong><?= e($d['donor_name']) ?></strong></td></tr>
      <tr><th>Contact Phone</th><td><?= e($d['donor_phone']) ?></td></tr>
      <?php if (!empty($d['donor_email'])): ?><tr><th>Email</th><td><?= e($d['donor_email']) ?></td></tr><?php endif; ?>
      <?php if (!empty($d['donor_pan'])): ?><tr><th>PAN Number</th><td style="font-family:monospace;"><?= e($d['donor_pan']) ?></td></tr><?php endif; ?>
      <?php if (!empty($d['donor_address'])): ?><tr><th>Address</th><td><?= e($d['donor_address']) ?></td></tr><?php endif; ?>
      <tr><th>Amount Received</th><td><strong style="font-size:1.15rem;color:#123458;"><?= e(money_inr($d['amount'])) ?></strong></td></tr>
      <tr><th>Amount in Words</th><td><?= e(amount_in_words_inr((float)$d['amount'])) ?></td></tr>
      <tr><th>Towards Fund / Cause</th><td><?= e($d['campaign_title'] ?: 'General Welfare Fund') ?></td></tr>
      <tr><th>Payment Mode &amp; Ref</th><td><?= e($d['payment_method']) ?> &middot; <span style="font-family:monospace;"><?= e($d['payment_ref'] ?: '—') ?></span></td></tr>
      <tr><th>Date of Receipt</th><td><?= e(date('d F Y, h:i A', strtotime($d['donated_at']))) ?></td></tr>
    </table>

    <?php if ((int)$d['is_80g'] === 1): ?>
      <p style="font-size:.78rem;color:#52606d;margin-top:1rem;">
        <strong>Note:</strong> <?= e(setting('footer_note', 'This is a computer-generated acknowledgment receipt issued by Ansari Foundation Assam. Verify authenticity anytime using the QR code below.')) ?>
      </p>
    <?php endif; ?>

    <div class="foot">
      <div style="display:flex;align-items:center;gap:.85rem;">
        <div id="qr"></div>
        <div style="font-size:.72rem;color:#52606d;max-width:220px;">
          Scan QR to verify this receipt online:<br>
          <span style="word-break:break-all;font-family:monospace;"><?= e($verifyUrl) ?></span>
        </div>
      </div>
      <div class="sig">
        <div style="height:36px;"></div>
        <div style="border-top:1px solid #123458;padding-top:.35rem;font-weight:600;color:#123458;">Authorized Signatory</div>
        <div style="font-size:.74rem;color:#52606d;"><?= e(setting('org_name')) ?></div>
      </div>
    </div>
  </div>

  <script>
    new QRCode(document.getElementById('qr'), {
      text: <?= json_encode($verifyUrl) ?>,
      width: 82,
      height: 82
    });
    <?php if ($autoPrint): ?>window.addEventListener('load', () => setTimeout(() => window.print(), 350));<?php endif; ?>
  </script>
</body>
</html>
