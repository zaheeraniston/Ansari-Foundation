<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/db.php';

$ref = trim((string)($_GET['ref'] ?? ''));
$stmt = db()->prepare('SELECT * FROM notices WHERE ref_no = ? LIMIT 1');
$stmt->execute([$ref]);
$n = $stmt->fetch();
if (!$n) {
    http_response_code(404);
    die('Notice not found.');
}
$verifyUrl = full_url('transparency.php');
$shareUrl = whatsapp_general_url("{$n['doc_type']} — {$n['subject']}\nRef: {$n['ref_no']}\nView: " . full_url('admin/notice-print.php?ref=' . rawurlencode($n['ref_no'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($n['ref_no']) ?> — <?= e($n['subject']) ?></title>
  <link rel="icon" type="image/png" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    @page { size: A4 portrait; margin: 12mm; }
    * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body {
      margin: 0; padding: 1.5rem;
      background: #ece7dc;
      font-family: 'Inter', 'Noto Sans Bengali', system-ui, sans-serif;
      color: #162230;
    }
    .toolbar {
      max-width: 810px; margin: 0 auto 1rem;
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.55rem;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 0.4rem;
      padding: 0.55rem 1.05rem; border-radius: 7px; border: 1px solid #cfc8b8;
      background: #fff; color: #0f2744; font-weight: 600; font-size: 0.82rem;
      text-decoration: none; cursor: pointer;
    }
    .btn-primary { background: #0f2744; color: #fff; border-color: #0f2744; }
    .btn-forest { background: #16533b; color: #fff; border-color: #16533b; }

    .sheet {
      max-width: 810px; min-height: 1050px; margin: 0 auto;
      background: #ffffff; border: 1px solid #cfc8b8;
      box-shadow: 0 22px 54px rgba(15, 39, 68, 0.16);
      display: flex; flex-direction: column; justify-content: space-between;
      position: relative; overflow: hidden;
    }
    .top-bar { height: 10px; background: linear-gradient(90deg, #0f2744 0%, #0f2744 74%, #a67c2e 74%, #a67c2e 100%); }
    .watermark {
      position: absolute; top: 54%; left: 50%; transform: translate(-50%, -50%);
      width: 310px; height: 310px; object-fit: contain;
      opacity: 0.036; pointer-events: none;
    }

    .inner { padding: 2.1rem 3rem 1.75rem; flex: 1; display: flex; flex-direction: column; position: relative; z-index: 1; }

    /* Official Letterhead Masthead */
    .lh {
      display: flex; align-items: center; gap: 1.25rem;
      padding-bottom: 1.25rem;
      border-bottom: 2px solid #0f2744;
      position: relative;
    }
    .lh::after {
      content: ''; position: absolute; left: 0; right: 0; bottom: -5px;
      height: 1.5px; background: #a67c2e;
    }
    .lh-logo {
      width: 78px; height: 78px; flex-shrink: 0;
      background: #fff; padding: 5px; border-radius: 12px;
      border: 1.5px solid #a67c2e;
    }
    .lh-logo img { width: 100%; height: 100%; object-fit: contain; }
    .lh-title h1 {
      font-family: 'Cinzel', Georgia, serif;
      font-size: 1.58rem; font-weight: 700; color: #0f2744;
      letter-spacing: 0.03em; margin: 0; line-height: 1.18;
    }
    .lh-tagline {
      font-size: 0.72rem; font-weight: 700; letter-spacing: 0.14em;
      text-transform: uppercase; color: #16533b; margin-top: 0.25rem;
    }
    .lh-reg { font-size: 0.74rem; color: #52606d; margin-top: 0.2rem; line-height: 1.45; }

    /* Ref & Date Bar */
    .meta-bar {
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
      gap: 0.75rem; margin: 1.5rem 0 1.4rem;
      background: #faf8f3; border: 1px solid #e1dcd0; border-radius: 6px;
      padding: 0.65rem 1rem; font-size: 0.84rem; color: #162230;
    }
    .meta-bar strong { color: #0f2744; }
    .ref-code { font-family: ui-monospace, monospace; font-weight: 700; color: #0f2744; }

    .dtype-wrap { text-align: center; margin: 0.5rem 0 1.5rem; }
    .dtype {
      display: inline-block; padding: 0.32rem 1.45rem; border-radius: 99px;
      background: #0f2744; color: #f3d997;
      font-size: 0.74rem; font-weight: 700; letter-spacing: 0.16em;
      text-transform: uppercase; border: 1px solid #a67c2e;
    }

    .to-block {
      font-size: 0.92rem; line-height: 1.65; color: #162230;
      margin-bottom: 1.2rem; padding-left: 0.85rem;
      border-left: 3px solid #e1dcd0;
    }
    .to-block strong { color: #0f2744; }

    .subj-bar {
      background: #f7f1e3; border-left: 4px solid #a67c2e;
      padding: 0.7rem 1rem; margin: 0.75rem 0 1.4rem;
      font-family: 'Playfair Display', 'Noto Sans Bengali', Georgia, serif;
      font-size: 1.08rem; font-weight: 700; color: #0f2744; line-height: 1.38;
    }

    .body-prose {
      font-size: 0.95rem; line-height: 1.88; white-space: pre-line;
      color: #1f2937; text-align: justify;
    }

    /* Signature & Official Seal */
    .sig-row {
      margin-top: auto; padding-top: 2.75rem;
      display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem;
    }
    .seal-mini { display: flex; align-items: center; gap: 0.65rem; color: #586575; font-size: 0.72rem; }
    .sig-box { text-align: center; min-width: 245px; }
    .sig-space {
      height: 40px; font-family: 'Playfair Display', Georgia, serif;
      font-style: italic; font-size: 1.15rem; color: #0f2744; opacity: 0.82;
      display: flex; align-items: flex-end; justify-content: center; padding-bottom: 4px;
    }
    .sig-line { border-top: 1.5px solid #0f2744; padding-top: 0.4rem; }
    .sig-line strong { display: block; font-size: 0.88rem; color: #0f2744; }
    .sig-line span { display: block; font-size: 0.75rem; color: #586575; }

    /* Bottom Institutional Strip */
    .lh-foot {
      background: #0f2744; color: rgba(255,255,255,0.85);
      border-top: 3px solid #a67c2e;
      padding: 0.75rem 2rem; text-align: center;
      font-size: 0.73rem; line-height: 1.5;
    }
    .lh-foot strong { color: #f3d997; }

    @media (max-width: 680px) {
      body { padding: 0.75rem; }
      .sheet { min-height: auto; }
      .inner { padding: 1.35rem 1.2rem 1.25rem; }
      .lh { flex-direction: column; text-align: center; }
      .lh-title h1 { font-size: 1.22rem; }
      .meta-bar { flex-direction: column; align-items: flex-start; gap: 0.3rem; }
      .body-prose { text-align: left; font-size: 0.9rem; }
      .sig-row { flex-direction: column; align-items: flex-start; }
      .sig-box { min-width: 0; width: 100%; text-align: left; }
      .sig-space { justify-content: flex-start; }
      .lh-foot { padding: 0.7rem 1rem; font-size: 0.68rem; }
    }

    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .sheet { border: 0; box-shadow: none; max-width: none; min-height: 270mm; }
      .inner { padding: 10mm 12mm 8mm; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="javascript:history.back()" class="btn">&larr; Back</a>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
      <a href="<?= e($shareUrl) ?>" target="_blank" rel="noopener" class="btn btn-forest">Share on WhatsApp</a>
      <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>
  </div>

  <div class="sheet">
    <div class="top-bar"></div>
    <img class="watermark" src="<?= e(url('uploads/branding/logo.png')) ?>" alt="" aria-hidden="true">

    <div class="inner">
      <header class="lh">
        <div class="lh-logo">
          <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
        </div>
        <div class="lh-title">
          <h1><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
          <div class="lh-tagline"><?= e(setting('tagline', 'EDUCATION • ENDURANCE • EXPOSURE')) ?></div>
          <div class="lh-reg">
            Reg. No: <strong><?= e(setting('reg_number')) ?></strong> &middot; <?= e(setting('reg_authority')) ?><br>
            <?= e(setting('address')) ?>
          </div>
        </div>
      </header>

      <div class="meta-bar">
        <div><strong>Ref. No:</strong> <span class="ref-code"><?= e($n['ref_no']) ?></span></div>
        <div><strong>Date:</strong> <?= e(date('d F Y', strtotime($n['issue_date']))) ?></div>
      </div>

      <div class="dtype-wrap">
        <span class="dtype"><?= e($n['doc_type']) ?></span>
      </div>

      <?php if (!empty($n['recipient_to'])): ?>
        <div class="to-block">
          <strong>To,</strong><br>
          <?= nl2br(e($n['recipient_to'])) ?>
        </div>
      <?php endif; ?>

      <div class="subj-bar">Subject: <?= e($n['subject']) ?></div>

      <div class="body-prose"><?= e($n['body']) ?></div>

      <div class="sig-row">
        <div class="seal-mini">
          <svg width="64" height="64" viewBox="0 0 120 120" aria-hidden="true" style="flex-shrink:0;">
            <circle cx="60" cy="60" r="54" fill="none" stroke="#0f2744" stroke-width="2.5"/>
            <circle cx="60" cy="60" r="46" fill="none" stroke="#a67c2e" stroke-width="1.2" stroke-dasharray="3 3"/>
            <text x="60" y="55" text-anchor="middle" fill="#0f2744" font-family="Inter, sans-serif" font-size="10" font-weight="800" letter-spacing="1">OFFICIAL</text>
            <text x="60" y="69" text-anchor="middle" fill="#a67c2e" font-family="Inter, sans-serif" font-size="8.5" font-weight="700" letter-spacing="0.8">SEAL</text>
          </svg>
          <div>
            <strong style="color:#0f2744;">Issued Officially</strong><br>
            Verify records at<br>
            <span style="font-family:ui-monospace,monospace;font-size:0.68rem;"><?= e(parse_url($verifyUrl, PHP_URL_HOST) ?: 'ansarifoundation.in') ?></span>
          </div>
        </div>

        <div class="sig-box">
          <div class="sig-space"><?= e(setting('org_short', 'AFA')) ?></div>
          <div class="sig-line">
            <strong><?= e($n['signatory_name']) ?></strong>
            <span><?= e($n['signatory_role']) ?></span>
          </div>
        </div>
      </div>
    </div>

    <footer class="lh-foot">
      <strong><?= e(setting('phone')) ?></strong> &middot; <?= e(setting('email')) ?> &middot; <?= e(setting('website_url')) ?>
    </footer>
  </div>
</body>
</html>
