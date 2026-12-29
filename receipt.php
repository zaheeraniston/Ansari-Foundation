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
  <title>80G Donation Receipt — <?= e($d['receipt_no']) ?></title>
  <link rel="icon" type="image/png" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <style>
    @page { size: A4 portrait; margin: 10mm; }
    * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body {
      margin: 0; padding: 1.5rem;
      background: #ece7dc;
      font-family: 'Inter', system-ui, sans-serif;
      color: #162230;
      -webkit-font-smoothing: antialiased;
    }
    .toolbar {
      max-width: 800px; margin: 0 auto 1rem;
      display: flex; flex-wrap: wrap; gap: 0.55rem; justify-content: space-between; align-items: center;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 0.4rem;
      padding: 0.56rem 1.05rem; border-radius: 7px; font-size: 0.83rem; font-weight: 600;
      text-decoration: none; border: 1px solid #cfc8b8; background: #fff; color: #0f2744; cursor: pointer;
    }
    .btn-primary { background: #0f2744; color: #fff; border-color: #0f2744; }
    .btn-forest { background: #16533b; color: #fff; border-color: #16533b; }

    .new-banner {
      max-width: 800px; margin: 0 auto 1rem; padding: 0.85rem 1.15rem;
      background: #eaf5ef; border: 1px solid #b4dcc6; color: #0f4c32;
      border-radius: 8px; font-size: 0.87rem;
    }

    .sheet {
      max-width: 800px; margin: 0 auto; background: #ffffff;
      border: 1px solid #cfc8b8; border-radius: 8px; overflow: hidden;
      box-shadow: 0 20px 50px rgba(15, 39, 68, 0.14);
      position: relative;
    }
    .watermark {
      position: absolute; top: 55%; left: 50%; transform: translate(-50%, -50%);
      width: 280px; height: 280px; object-fit: contain;
      opacity: 0.038; pointer-events: none;
    }

    /* Executive Navy Header Banner */
    .r-banner {
      background: linear-gradient(135deg, #0b1f38 0%, #14365f 100%);
      color: #fff; padding: 1.65rem 2rem;
      border-bottom: 4px solid #a67c2e;
      display: flex; justify-content: space-between; align-items: center; gap: 1.25rem;
    }
    .r-brand { display: flex; align-items: center; gap: 1rem; }
    .r-logo {
      width: 68px; height: 68px; background: #fff; padding: 5px;
      border-radius: 12px; border: 1.5px solid #e4c57e; flex-shrink: 0;
    }
    .r-logo img { width: 100%; height: 100%; object-fit: contain; }
    .r-brand h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.48rem; color: #fff; margin: 0; line-height: 1.18;
    }
    .r-brand-sub { font-size: 0.74rem; color: rgba(255,255,255,0.78); margin-top: 0.25rem; line-height: 1.45; }
    .r-tag-col { text-align: right; flex-shrink: 0; }
    .r-pill {
      display: inline-block; background: rgba(228, 197, 126, 0.18);
      border: 1px solid #e4c57e; color: #f3d997;
      font-size: 0.66rem; font-weight: 700; letter-spacing: 0.12em;
      text-transform: uppercase; padding: 0.26rem 0.75rem; border-radius: 99px;
      margin-bottom: 0.4rem;
    }
    .r-no { font-family: ui-monospace, monospace; font-size: 0.96rem; font-weight: 700; color: #fff; }

    .r-body { padding: 1.75rem 2rem 2rem; position: relative; z-index: 1; }

    /* Highlight Summary Bar */
    .summary-bar {
      display: grid; grid-template-columns: 1.25fr 0.75fr 0.75fr;
      gap: 0.85rem; margin-bottom: 1.5rem;
    }
    .sum-box {
      background: #faf8f3; border: 1px solid #e1dcd0; border-radius: 8px;
      padding: 0.85rem 1rem;
    }
    .sum-box.amount {
      background: #f7f1e3; border-color: #d6bc82; border-left: 4px solid #a67c2e;
    }
    .sum-lbl {
      font-size: 0.66rem; text-transform: uppercase; letter-spacing: 0.1em;
      color: #586575; font-weight: 700; margin-bottom: 0.2rem;
    }
    .sum-val { font-size: 1.05rem; font-weight: 700; color: #0f2744; font-variant-numeric: tabular-nums; }
    .sum-box.amount .sum-val { font-size: 1.5rem; color: #0f2744; }
    .status {
      display: inline-block; padding: 0.2rem 0.62rem; border-radius: 99px;
      font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em;
    }
    .verified { background: #e6f2eb; color: #16533b; }
    .pending { background: #f8eed9; color: #7d5410; }
    .failed { background: #fbeaea; color: #9c2b2b; }

    /* Ledger Table */
    .sec-title {
      font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.12em; color: #9e7426; margin: 1.25rem 0 0.5rem;
      padding-bottom: 0.3rem; border-bottom: 1px solid #e1dcd0;
    }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; margin-bottom: 0.5rem; }
    th, td { text-align: left; padding: 0.62rem 0.85rem; border-bottom: 1px solid #ece7dc; vertical-align: top; }
    th { width: 32%; color: #586575; font-weight: 600; font-size: 0.8rem; background: #fcfbf8; }
    td { color: #162230; }
    td strong { color: #0f2744; }

    .declaration {
      margin-top: 1.25rem; padding: 0.85rem 1rem;
      background: #f8fafc; border-left: 3px solid #16533b;
      border-radius: 0 6px 6px 0; font-size: 0.78rem; color: #475569; line-height: 1.6;
    }

    /* Footer: QR + Seal + Signatory */
    .r-foot {
      display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem;
      margin-top: 2rem; padding-top: 1.25rem; border-top: 1.5px solid #e1dcd0;
    }
    .qr-wrap { display: flex; align-items: center; gap: 0.85rem; }
    .qr-frame { padding: 5px; background: #fff; border: 1px solid #cfc8b8; border-radius: 6px; flex-shrink: 0; }
    .qr-text { font-size: 0.71rem; color: #586575; line-height: 1.5; max-width: 240px; }
    .qr-text strong { color: #0f2744; }

    .sig-wrap { display: flex; align-items: flex-end; gap: 1rem; }
    .sig-col { text-align: right; min-width: 195px; }
    .sig-mark {
      height: 32px; font-family: 'Playfair Display', Georgia, serif;
      font-style: italic; font-size: 1.05rem; color: #0f2744; opacity: 0.85;
    }
    .sig-line { border-top: 1.5px solid #0f2744; padding-top: 0.35rem; }
    .sig-line strong { display: block; font-size: 0.84rem; color: #0f2744; }
    .sig-line span { display: block; font-size: 0.72rem; color: #586575; }

    .r-bottom-strip {
      background: #faf8f3; border-top: 1px solid #e1dcd0;
      padding: 0.65rem 2rem; text-align: center;
      font-size: 0.72rem; color: #586575;
    }

    @media (max-width: 680px) {
      body { padding: 0.75rem; }
      .r-banner { flex-direction: column; align-items: flex-start; padding: 1.25rem; }
      .r-tag-col { text-align: left; }
      .r-body { padding: 1.25rem; }
      .summary-bar { grid-template-columns: 1fr; }
      .r-foot { flex-direction: column; align-items: flex-start; }
      .sig-wrap { width: 100%; justify-content: space-between; }
      .sig-col { text-align: left; min-width: 0; }
      .r-bottom-strip { padding: 0.65rem 1.25rem; }
    }

    @media print {
      body { background: #fff; padding: 0; }
      .toolbar, .new-banner { display: none; }
      .sheet { border: 1px solid #cfc8b8; box-shadow: none; border-radius: 0; max-width: none; }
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
    <div class="new-banner">
      Thank you! Your donation record <strong><?= e($d['receipt_no']) ?></strong> has been generated. Status will update to <strong>Verified</strong> once confirmed by the foundation team.
    </div>
  <?php endif; ?>

  <div class="sheet">
    <img class="watermark" src="<?= e(url('uploads/branding/logo.png')) ?>" alt="" aria-hidden="true">

    <header class="r-banner">
      <div class="r-brand">
        <div class="r-logo">
          <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
        </div>
        <div>
          <h1><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
          <div class="r-brand-sub">
            <?= e(setting('address')) ?><br>
            Reg. No: <?= e(setting('reg_number')) ?> &middot; <?= e(setting('phone')) ?>
          </div>
        </div>
      </div>
      <div class="r-tag-col">
        <div class="r-pill">80G Official Receipt</div>
        <div class="r-no"><?= e($d['receipt_no']) ?></div>
      </div>
    </header>

    <div class="r-body">
      <div class="summary-bar">
        <div class="sum-box amount">
          <div class="sum-lbl">Amount Received</div>
          <div class="sum-val"><?= e(money_inr($d['amount'])) ?></div>
        </div>
        <div class="sum-box">
          <div class="sum-lbl">Receipt Date</div>
          <div class="sum-val"><?= e(date('d M Y', strtotime($d['donated_at']))) ?></div>
        </div>
        <div class="sum-box">
          <div class="sum-lbl">Status</div>
          <div style="margin-top:0.2rem;"><span class="status <?= e($d['payment_status']) ?>"><?= e($d['payment_status']) ?></span></div>
        </div>
      </div>

      <div class="sec-title">Donor Information</div>
      <table>
        <tr><th>Received From</th><td><strong><?= e($d['donor_name']) ?></strong></td></tr>
        <tr><th>Contact Phone</th><td><?= e($d['donor_phone']) ?></td></tr>
        <?php if (!empty($d['donor_email'])): ?><tr><th>Email Address</th><td><?= e($d['donor_email']) ?></td></tr><?php endif; ?>
        <?php if (!empty($d['donor_pan'])): ?><tr><th>PAN Number</th><td style="font-family:ui-monospace,monospace;font-weight:600;"><?= e($d['donor_pan']) ?></td></tr><?php endif; ?>
        <?php if (!empty($d['donor_address'])): ?><tr><th>Address</th><td><?= e($d['donor_address']) ?></td></tr><?php endif; ?>
      </table>

      <div class="sec-title">Contribution &amp; Transaction Details</div>
      <table>
        <tr><th>Amount in Words</th><td><strong><?= e(amount_in_words_inr((float)$d['amount'])) ?></strong></td></tr>
        <tr><th>Towards Fund / Cause</th><td><?= e($d['campaign_title'] ?: 'General Welfare Fund') ?></td></tr>
        <tr><th>Payment Mode</th><td><?= e($d['payment_method']) ?></td></tr>
        <tr><th>UTR / Reference No.</th><td style="font-family:ui-monospace,monospace;font-weight:600;"><?= e($d['payment_ref'] ?: '—') ?></td></tr>
        <tr><th>Timestamp</th><td><?= e(date('d F Y, h:i A', strtotime($d['donated_at']))) ?></td></tr>
      </table>

      <?php if ((int)$d['is_80g'] === 1): ?>
        <div class="declaration">
          <strong>Acknowledgment Note:</strong> <?= e(setting('footer_note', 'This is a computer-generated official acknowledgment receipt issued by Ansari Foundation Assam. Verify authenticity anytime by scanning the QR code below.')) ?>
        </div>
      <?php endif; ?>

      <div class="r-foot">
        <div class="qr-wrap">
          <div class="qr-frame"><div id="qr"></div></div>
          <div class="qr-text">
            <strong>Scan to Verify Online</strong><br>
            Receipt: <span style="font-family:ui-monospace,monospace;"><?= e($d['receipt_no']) ?></span><br>
            <span style="word-break:break-all;font-family:ui-monospace,monospace;font-size:0.65rem;"><?= e($verifyUrl) ?></span>
          </div>
        </div>

        <div class="sig-wrap">
          <svg width="68" height="68" viewBox="0 0 120 120" aria-hidden="true" style="flex-shrink:0;">
            <circle cx="60" cy="60" r="54" fill="none" stroke="#0f2744" stroke-width="2.5"/>
            <circle cx="60" cy="60" r="46" fill="none" stroke="#a67c2e" stroke-width="1.2" stroke-dasharray="3 3"/>
            <text x="60" y="55" text-anchor="middle" fill="#0f2744" font-family="Inter, sans-serif" font-size="10" font-weight="800" letter-spacing="1">OFFICIAL</text>
            <text x="60" y="69" text-anchor="middle" fill="#a67c2e" font-family="Inter, sans-serif" font-size="9" font-weight="700" letter-spacing="0.8">RECEIPT</text>
          </svg>
          <div class="sig-col">
            <div class="sig-mark"><?= e(setting('org_short', 'AFA')) ?></div>
            <div class="sig-line">
              <strong>Authorized Signatory</strong>
              <span><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="r-bottom-strip">
      Registered under <?= e(setting('reg_authority')) ?> &middot; Email: <?= e(setting('email')) ?> &middot; <?= e(setting('website_url')) ?>
    </div>
  </div>

  <script>
    new QRCode(document.getElementById('qr'), {
      text: <?= json_encode($verifyUrl) ?>,
      width: 74,
      height: 74,
      colorDark: '#0f2744',
      colorLight: '#ffffff'
    });
    <?php if ($autoPrint): ?>window.addEventListener('load', () => setTimeout(() => window.print(), 350));<?php endif; ?>
  </script>
</body>
</html>
