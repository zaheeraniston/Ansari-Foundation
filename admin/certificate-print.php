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
$verifyUrl = full_url('verify.php?q=' . rawurlencode($cert['cert_code']));
$waUrl = whatsapp_general_url("Official Certificate from " . setting('org_name') . "\nRecipient: {$cert['recipient_name']}\nCode: {$cert['cert_code']}\nVerify: {$verifyUrl}");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Certificate — <?= e($cert['cert_code']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Lora:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <style>
    @page { size: A4 landscape; margin: 10mm; }
    body { margin: 0; padding: 1.5rem; background: #f2efe9; font-family: 'Inter', sans-serif; }
    .toolbar { max-width: 1000px; margin: 0 auto 1rem; display: flex; justify-content: space-between; gap: .5rem; }
    .btn { padding: .5rem 1rem; border-radius: 4px; border: 1px solid #d6d0c6; background: #fff; color: #123458; font-weight: 600; font-size: .82rem; text-decoration: none; cursor: pointer; }
    .btn-primary { background: #123458; color: #fff; border-color: #123458; }
    .cert { max-width: 1000px; min-height: 640px; margin: 0 auto; background: #fff; border: 10px solid #123458; outline: 2px solid #a6721a; outline-offset: -18px; padding: 3rem 3.5rem; text-align: center; display: flex; flex-direction: column; justify-content: space-between; position: relative; }
    .org { font-family: 'Lora', Georgia, serif; font-size: 1.9rem; font-weight: 700; color: #123458; margin: .4rem 0 0; }
    .sub { font-size: .78rem; letter-spacing: .16em; text-transform: uppercase; color: #1b5e3c; font-weight: 700; }
    .type { font-family: 'Lora', Georgia, serif; font-size: 2.2rem; color: #a6721a; margin: 1rem 0 .25rem; }
    .name { font-family: 'Lora', Georgia, serif; font-size: 2.4rem; color: #123458; border-bottom: 2px solid #a6721a; display: inline-block; padding: 0 2rem .25rem; margin: .5rem 0; }
    .remarks { max-width: 680px; margin: .75rem auto; font-size: 1rem; line-height: 1.65; color: #33404d; }
    .foot { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 2rem; text-align: left; }
    .sig { text-align: center; min-width: 220px; border-top: 1px solid #123458; padding-top: .35rem; font-size: .85rem; }
    @media print { body { background: #fff; padding: 0; } .toolbar { display: none; } .cert { box-shadow: none; max-width: none; min-height: 185mm; } }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="<?= e(url('admin/certificates.php')) ?>" class="btn">&larr; Back</a>
    <div style="display:flex;gap:.5rem;">
      <a href="<?= e($waUrl) ?>" target="_blank" class="btn">Share WhatsApp</a>
      <button onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>
  </div>
  <div class="cert">
    <div>
      <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="Logo" style="width:72px;height:72px;object-fit:contain;margin:0 auto;">
      <div class="org"><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></div>
      <div class="sub"><?= e(setting('tagline')) ?> &middot; Reg. No: <?= e(setting('reg_number')) ?></div>
      <div class="type"><?= e($cert['cert_type']) ?></div>
      <div style="font-size:.9rem;color:#52606d;">This certificate is proudly presented to</div>
      <div class="name"><?= e($cert['recipient_name']) ?></div>
      <?php if (!empty($cert['ref_note'])): ?><div style="font-weight:600;color:#1b5e3c;font-size:.95rem;"><?= e($cert['ref_note']) ?></div><?php endif; ?>
      <p class="remarks"><?= e($cert['remarks']) ?></p>
    </div>
    <div class="foot">
      <div style="display:flex;align-items:center;gap:.75rem;">
        <div id="qr"></div>
        <div style="font-size:.72rem;color:#52606d;">
          <strong>Code:</strong> <code><?= e($cert['cert_code']) ?></code><br>
          <strong>Issued:</strong> <?= e(date('d F Y', strtotime($cert['issue_date']))) ?><br>
          Scan to verify authenticity
        </div>
      </div>
      <div class="sig">
        <strong><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></strong><br>
        Authorized Signatory
      </div>
    </div>
  </div>
  <script>new QRCode(document.getElementById('qr'), { text: <?= json_encode($verifyUrl) ?>, width: 74, height: 74 });</script>
</body>
</html>
