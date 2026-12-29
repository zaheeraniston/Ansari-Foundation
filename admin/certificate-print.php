<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/db.php';

$code = trim((string)($_GET['code'] ?? ''));
$stmt = db()->prepare('SELECT * FROM certificates WHERE cert_code = ? LIMIT 1');
$stmt->execute([$code]);
$cert = $stmt->fetch();
if (!$cert) {
    http_response_code(404);
    die('Certificate not found.');
}
$verifyUrl = full_url('verify.php?q=' . rawurlencode((string)$cert['cert_code']));
$waUrl = whatsapp_general_url("Official Certificate from " . setting('org_name') . "\nRecipient: {$cert['recipient_name']}\nCode: {$cert['cert_code']}\nVerify: {$verifyUrl}");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificate — <?= e($cert['cert_code']) ?></title>
  <link rel="icon" type="image/png" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <style>
    @page { size: A4 landscape; margin: 8mm; }
    * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body {
      margin: 0; padding: 1.5rem;
      background: #e9e4da;
      font-family: 'Inter', system-ui, sans-serif;
      color: #162230;
    }
    .toolbar {
      max-width: 1050px; margin: 0 auto 1rem;
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.6rem;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 0.4rem;
      padding: 0.56rem 1.05rem; border-radius: 7px;
      border: 1px solid #cfc8b8; background: #fff; color: #0f2744;
      font-weight: 600; font-size: 0.82rem; text-decoration: none; cursor: pointer;
    }
    .btn:hover { background: #f8f6f2; }
    .btn-primary { background: #0f2744; color: #fff; border-color: #0f2744; }
    .btn-forest { background: #16533b; color: #fff; border-color: #16533b; }

    /* Outer Royal Certificate Canvas */
    .cert-frame {
      max-width: 1050px; min-height: 675px; margin: 0 auto;
      background: #fffdf8;
      padding: 14px;
      border: 1px solid #b8a77e;
      box-shadow: 0 24px 60px rgba(15, 39, 68, 0.22);
      position: relative;
    }
    .cert-border-outer {
      border: 8px solid #0f2744;
      padding: 6px;
      min-height: 645px;
      display: flex;
    }
    .cert-border-inner {
      flex: 1;
      border: 2px solid #a67c2e;
      padding: 2.4rem 3.2rem 2rem;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      text-align: center;
      overflow: hidden;
      background:
        radial-gradient(circle at 50% 42%, rgba(255, 252, 244, 0.96) 0%, rgba(252, 248, 238, 0.92) 70%, rgba(244, 236, 217, 0.5) 100%);
    }

    /* Corner Flourish SVGs */
    .corner { position: absolute; width: 64px; height: 64px; pointer-events: none; color: #a67c2e; }
    .corner-tl { top: 8px; left: 8px; }
    .corner-tr { top: 8px; right: 8px; transform: scaleX(-1); }
    .corner-bl { bottom: 8px; left: 8px; transform: scaleY(-1); }
    .corner-br { bottom: 8px; right: 8px; transform: scale(-1, -1); }

    /* Faint Crest Watermark */
    .watermark {
      position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
      width: 340px; height: 340px; object-fit: contain;
      opacity: 0.045; pointer-events: none; filter: grayscale(20%);
    }

    .cert-head, .cert-body, .cert-foot { position: relative; z-index: 2; }

    /* Top Institution Header */
    .cert-logo-wrap {
      width: 78px; height: 78px; margin: 0 auto 0.65rem;
      background: #fff; border-radius: 50%;
      border: 2px solid #a67c2e; padding: 6px;
      box-shadow: 0 4px 14px rgba(15, 39, 68, 0.12);
    }
    .cert-logo-wrap img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; }
    .org-name {
      font-family: 'Cinzel', Georgia, serif;
      font-size: 1.95rem; font-weight: 800; color: #0f2744;
      letter-spacing: 0.05em; text-transform: uppercase; margin: 0; line-height: 1.15;
    }
    .org-meta {
      font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase;
      color: #16533b; font-weight: 700; margin-top: 0.3rem;
    }
    .org-reg {
      font-size: 0.7rem; color: #586575; margin-top: 0.2rem; letter-spacing: 0.03em;
    }

    /* Certificate Title Ribbon */
    .cert-ribbon {
      display: inline-flex; align-items: center; gap: 0.85rem;
      margin: 1.25rem auto 0.5rem;
    }
    .cert-ribbon::before, .cert-ribbon::after {
      content: ''; width: 56px; height: 1.5px;
      background: linear-gradient(90deg, transparent, #a67c2e, transparent);
    }
    .cert-type {
      background: #0f2744; color: #efd28c;
      font-family: 'Cinzel', Georgia, serif;
      font-size: 1.08rem; font-weight: 700; letter-spacing: 0.16em;
      text-transform: uppercase; padding: 0.42rem 1.8rem;
      border-radius: 99px; border: 1.5px solid #a67c2e;
    }

    .presented-to {
      font-size: 0.84rem; letter-spacing: 0.1em; text-transform: uppercase;
      color: #586575; margin: 0.9rem 0 0.35rem; font-weight: 600;
    }
    .recipient-name {
      font-family: 'Playfair Display', Georgia, serif;
      font-style: italic; font-weight: 700;
      font-size: clamp(2rem, 4vw, 2.95rem);
      color: #0f2744; line-height: 1.15;
      display: inline-block; padding: 0 2.25rem 0.35rem;
      border-bottom: 2px solid #a67c2e;
      margin-bottom: 0.45rem;
    }
    .ref-note {
      font-size: 0.9rem; font-weight: 700; color: #16533b;
      letter-spacing: 0.03em; margin-top: 0.2rem;
    }
    .remarks {
      max-width: 720px; margin: 0.8rem auto 0;
      font-size: 0.98rem; line-height: 1.7; color: #2d3748;
    }

    /* Footer: QR | Gold Seal | Signatory */
    .cert-foot {
      display: grid; grid-template-columns: 1fr auto 1fr;
      align-items: end; gap: 1.5rem;
      margin-top: 1.75rem; padding-top: 1rem;
    }
    .qr-block {
      display: flex; align-items: center; gap: 0.75rem; text-align: left;
    }
    .qr-box {
      padding: 5px; background: #fff; border: 1px solid #cfc8b8; border-radius: 6px;
      flex-shrink: 0;
    }
    .qr-meta { font-size: 0.7rem; color: #52606d; line-height: 1.55; }
    .qr-meta strong { color: #0f2744; }
    .qr-meta code {
      font-family: ui-monospace, monospace; font-size: 0.74rem;
      background: #f1ede4; color: #0f2744; padding: 0.08rem 0.38rem;
      border-radius: 4px; font-weight: 700;
    }

    .seal-block { text-align: center; }
    .seal-svg { width: 92px; height: 92px; display: block; margin: 0 auto; }

    .sig-block { text-align: right; justify-self: end; min-width: 230px; }
    .sig-space {
      height: 36px; display: flex; align-items: flex-end; justify-content: flex-end;
      font-family: 'Playfair Display', Georgia, serif; font-style: italic;
      font-size: 1.15rem; color: #0f2744; opacity: 0.85; padding-bottom: 4px;
    }
    .sig-line {
      border-top: 1.5px solid #0f2744; padding-top: 0.38rem;
    }
    .sig-line strong { display: block; font-size: 0.86rem; color: #0f2744; }
    .sig-line span { display: block; font-size: 0.72rem; color: #586575; }

    @media (max-width: 820px) {
      body { padding: 0.75rem; }
      .cert-frame { padding: 8px; min-height: auto; }
      .cert-border-outer { border-width: 5px; min-height: auto; }
      .cert-border-inner { padding: 1.75rem 1.15rem 1.5rem; }
      .org-name { font-size: 1.25rem; }
      .cert-type { font-size: 0.78rem; padding: 0.35rem 1.15rem; }
      .cert-ribbon::before, .cert-ribbon::after { display: none; }
      .recipient-name { font-size: 1.7rem; padding: 0 0.75rem 0.25rem; }
      .cert-foot { grid-template-columns: 1fr; text-align: center; justify-items: center; gap: 1.25rem; }
      .qr-block { text-align: left; }
      .sig-block { justify-self: center; text-align: center; }
      .sig-space { justify-content: center; }
      .corner { width: 38px; height: 38px; }
    }

    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .cert-frame { box-shadow: none; max-width: none; width: 100%; min-height: 192mm; padding: 6px; }
      .cert-border-outer { min-height: 186mm; }
      .cert-border-inner { padding: 14mm 18mm 12mm; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="<?= e(url('admin/certificates.php')) ?>" class="btn">&larr; Back to Certificates</a>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
      <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-forest">Share on WhatsApp</a>
      <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>
  </div>

  <div class="cert-frame">
    <div class="cert-border-outer">
      <div class="cert-border-inner">
        <!-- Corner Ornaments -->
        <?php foreach (['tl', 'tr', 'bl', 'br'] as $pos): ?>
          <svg class="corner corner-<?= $pos ?>" viewBox="0 0 64 64" fill="none" aria-hidden="true">
            <path d="M4 60V12C4 7.58 7.58 4 12 4H60" stroke="currentColor" stroke-width="2"/>
            <path d="M12 44V16C12 13.79 13.79 12 16 12H44" stroke="currentColor" stroke-width="1"/>
            <circle cx="12" cy="12" r="3" fill="currentColor"/>
          </svg>
        <?php endforeach; ?>

        <img class="watermark" src="<?= e(url('uploads/branding/logo.png')) ?>" alt="" aria-hidden="true">

        <div class="cert-head">
          <div class="cert-logo-wrap">
            <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
          </div>
          <h1 class="org-name"><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
          <div class="org-meta"><?= e(setting('tagline', 'EDUCATION • ENDURANCE • EXPOSURE')) ?></div>
          <div class="org-reg">Registered under <?= e(setting('reg_authority')) ?> &middot; Reg. No: <?= e(setting('reg_number')) ?></div>
        </div>

        <div class="cert-body">
          <div class="cert-ribbon">
            <span class="cert-type"><?= e($cert['cert_type']) ?></span>
          </div>
          <div class="presented-to">This Certificate is Proudly Presented to</div>
          <div class="recipient-name"><?= e($cert['recipient_name']) ?></div>
          <?php if (!empty($cert['ref_note'])): ?>
            <div class="ref-note"><?= e($cert['ref_note']) ?></div>
          <?php endif; ?>
          <p class="remarks"><?= e($cert['remarks']) ?></p>
        </div>

        <div class="cert-foot">
          <div class="qr-block">
            <div class="qr-box"><div id="qr"></div></div>
            <div class="qr-meta">
              <strong>Certificate ID:</strong><br>
              <code><?= e($cert['cert_code']) ?></code><br>
              <strong>Issued:</strong> <?= e(date('d F Y', strtotime($cert['issue_date']))) ?><br>
              Scan to verify authenticity
            </div>
          </div>

          <div class="seal-block" aria-hidden="true">
            <svg class="seal-svg" viewBox="0 0 120 120">
              <circle cx="60" cy="60" r="54" fill="#0f2744" stroke="#a67c2e" stroke-width="3"/>
              <circle cx="60" cy="60" r="46" fill="none" stroke="#e4c57e" stroke-width="1" stroke-dasharray="3 3"/>
              <circle cx="60" cy="60" r="34" fill="none" stroke="#a67c2e" stroke-width="1.5"/>
              <text x="60" y="54" text-anchor="middle" fill="#e4c57e" font-family="Cinzel, Georgia, serif" font-size="9.5" font-weight="700" letter-spacing="1.2">OFFICIAL</text>
              <text x="60" y="67" text-anchor="middle" fill="#ffffff" font-family="Inter, sans-serif" font-size="7.5" font-weight="700" letter-spacing="1">VERIFIED SEAL</text>
              <text x="60" y="79" text-anchor="middle" fill="#e4c57e" font-family="Inter, sans-serif" font-size="6.5" font-weight="600">EST. 2025</text>
            </svg>
          </div>

          <div class="sig-block">
            <div class="sig-space"><?= e(setting('org_short', 'AFA')) ?></div>
            <div class="sig-line">
              <strong>Hafiz Adv. Elias Hossen Ansari</strong>
              <span>Founder &amp; Chairman, <?= e(setting('org_name', 'Ansari Foundation Assam')) ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    new QRCode(document.getElementById('qr'), {
      text: <?= json_encode($verifyUrl) ?>,
      width: 68,
      height: 68,
      colorDark: '#0f2744',
      colorLight: '#ffffff'
    });
  </script>
</body>
</html>
