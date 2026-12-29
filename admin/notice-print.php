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
$shareUrl = whatsapp_general_url("{$n['doc_type']} — {$n['subject']}\nRef: {$n['ref_no']}\nView: " . full_url('admin/notice-print.php?ref=' . rawurlencode($n['ref_no'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= e($n['ref_no']) ?> — <?= e($n['subject']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">
  <style>
    @page { size: A4 portrait; margin: 14mm; }
    body { margin: 0; padding: 1.5rem; background: #f2efe9; font-family: 'Inter', sans-serif; color: #1b242c; }
    .toolbar { max-width: 794px; margin: 0 auto 1rem; display: flex; justify-content: space-between; gap: .5rem; }
    .btn { padding: .5rem 1rem; border-radius: 4px; border: 1px solid #d6d0c6; background: #fff; color: #123458; font-weight: 600; font-size: .82rem; text-decoration: none; cursor: pointer; }
    .btn-primary { background: #123458; color: #fff; border-color: #123458; }
    .sheet { max-width: 794px; min-height: 1020px; margin: 0 auto; background: #fff; border: 1px solid #d6d0c6; border-top: 8px solid #123458; padding: 2.5rem 3rem; display: flex; flex-direction: column; justify-content: space-between; }
    .lh { display: flex; align-items: center; gap: 1.15rem; padding-bottom: 1.15rem; border-bottom: 2px solid #a6721a; }
    .lh img { width: 70px; height: 70px; object-fit: contain; }
    .lh h1 { font-family: 'Lora', Georgia, serif; font-size: 1.55rem; color: #123458; margin: 0; }
    .meta { display: flex; justify-content: space-between; font-size: .86rem; margin: 1.25rem 0 1.75rem; color: #33404d; }
    .dtype { text-align: center; text-transform: uppercase; letter-spacing: .16em; font-weight: 700; font-size: .82rem; color: #1b5e3c; border-bottom: 1px solid #e3dfd7; padding-bottom: .5rem; margin-bottom: 1.5rem; }
    .subj { font-family: 'Lora', Georgia, serif; font-size: 1.12rem; font-weight: 700; color: #123458; margin: 1rem 0 1.25rem; }
    .body { font-size: .96rem; line-height: 1.85; white-space: pre-line; color: #1b242c; }
    .sig-row { display: flex; justify-content: flex-end; margin-top: 3rem; }
    .sig { text-align: center; min-width: 240px; border-top: 1px solid #123458; padding-top: .4rem; font-size: .86rem; }
    .lh-foot { margin-top: 2rem; padding-top: .75rem; border-top: 1px solid #e3dfd7; font-size: .74rem; color: #52606d; text-align: center; }
    @media print { body { background: #fff; padding: 0; } .toolbar { display: none; } .sheet { border: 0; border-top: 6px solid #123458; padding: 10mm 8mm; min-height: 265mm; } }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="javascript:history.back()" class="btn">&larr; Back</a>
    <div style="display:flex;gap:.5rem;">
      <a href="<?= e($shareUrl) ?>" target="_blank" class="btn">Share WhatsApp</a>
      <button onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>
  </div>
  <div class="sheet">
    <div>
      <div class="lh">
        <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="Logo">
        <div>
          <h1><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></h1>
          <div style="font-size:.76rem;color:#1b5e3c;font-weight:600;letter-spacing:.08em;"><?= e(setting('tagline')) ?></div>
          <div style="font-size:.75rem;color:#52606d;margin-top:.15rem;">Reg. No: <?= e(setting('reg_number')) ?> &middot; <?= e(setting('reg_authority')) ?></div>
          <div style="font-size:.74rem;color:#52606d;"><?= e(setting('address')) ?></div>
        </div>
      </div>

      <div class="meta">
        <div><strong>Ref. No:</strong> <?= e($n['ref_no']) ?></div>
        <div><strong>Date:</strong> <?= e(date('d F Y', strtotime($n['issue_date']))) ?></div>
      </div>

      <div class="dtype"><?= e($n['doc_type']) ?></div>

      <?php if (!empty($n['recipient_to'])): ?>
        <div style="font-size:.92rem;margin-bottom:1rem;"><strong>To:</strong><br><?= nl2br(e($n['recipient_to'])) ?></div>
      <?php endif; ?>

      <div class="subj">Subject: <?= e($n['subject']) ?></div>
      <div class="body"><?= e($n['body']) ?></div>

      <div class="sig-row">
        <div class="sig">
          <div style="height:44px;"></div>
          <strong><?= e($n['signatory_name']) ?></strong><br>
          <span style="color:#52606d;font-size:.78rem;"><?= e($n['signatory_role']) ?></span>
        </div>
      </div>
    </div>

    <div class="lh-foot">
      Phone: <?= e(setting('phone')) ?> &middot; Email: <?= e(setting('email')) ?> &middot; Website: <?= e(setting('website_url')) ?>
    </div>
  </div>
</body>
</html>
