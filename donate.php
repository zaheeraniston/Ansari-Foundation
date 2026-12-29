<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$pageTitle = 'Donate Online';
$pdo = db();
$campaigns = $pdo->query("SELECT id, title FROM campaigns WHERE status='ongoing' ORDER BY featured DESC, id DESC")->fetchAll();

$prefillCampaign = (int)($_GET['campaign'] ?? 0);
$prefillAmount = max(0, (float)($_GET['amount'] ?? 1000));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $amount = (float)($_POST['amount'] ?? 0);
    $donorName = trim((string)($_POST['donor_name'] ?? ''));
    $donorPhone = trim((string)($_POST['donor_phone'] ?? ''));
    $donorEmail = trim((string)($_POST['donor_email'] ?? ''));
    $donorPan = strtoupper(trim((string)($_POST['donor_pan'] ?? '')));
    $donorAddress = trim((string)($_POST['donor_address'] ?? ''));
    $campaignId = (int)($_POST['campaign_id'] ?? 0) ?: null;
    $method = in_array($_POST['payment_method'] ?? '', ['UPI', 'Bank Transfer'], true) ? $_POST['payment_method'] : 'UPI';
    $paymentRef = trim((string)($_POST['payment_ref'] ?? ''));
    if ($paymentRef === '') {
        $paymentRef = 'PENDING-VERIFY';
    }
    $is80g = isset($_POST['is_80g']) ? 1 : 0;
    $notes = trim((string)($_POST['notes'] ?? ''));

    if ($amount < 10) {
        $error = 'Please enter a donation amount of at least ₹10.';
    } elseif ($donorName === '' || $donorPhone === '') {
        $error = 'Please enter your full name and phone number.';
    } else {
        $receiptNo = next_code('donations', 'receipt_no', 'AFA-80G');
        $stmt = $pdo->prepare('INSERT INTO donations (receipt_no, campaign_id, donor_name, donor_email, donor_phone, donor_pan, donor_address, amount, payment_method, payment_ref, payment_status, is_80g, notes) VALUES (?,?,?,?,?,?,?,?,?,?,?, ?,?)');
        $stmt->execute([
            $receiptNo,
            $campaignId,
            $donorName,
            $donorEmail !== '' ? $donorEmail : null,
            $donorPhone,
            $donorPan !== '' ? $donorPan : null,
            $donorAddress !== '' ? $donorAddress : null,
            $amount,
            $method,
            $paymentRef,
            'pending',
            $is80g,
            $notes !== '' ? $notes : null,
        ]);
        log_activity('donation_submitted', "{$receiptNo} | {$donorName} | " . money_inr($amount));
        redirect('receipt.php?no=' . rawurlencode($receiptNo) . '&new=1');
    }
}

$upiId = setting('upi_id', 'MAB.037135005950251@AXISBANK');
$upiName = setting('upi_name', 'ANSARI FOUNDATION');
$qrImage = setting('qr_image', 'uploads/branding/axis-qr.jpg');

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Support Our Cause</span>
    <h1>Your Donation Changes Lives</h1>
    <p>Donate directly via UPI / QR Code or Bank Transfer. Instant digital receipt generated upon submission for verification.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <?php if ($error !== ''): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>

    <div class="donate-v2-grid">
      <!-- Donation Form -->
      <div class="card" style="border-top:4px solid var(--brass);">
        <div class="card-body" style="padding:1.85rem;">
          <span class="eyebrow" style="margin-bottom:.5rem;">Step 1 &middot; Contribution Details</span>
          <h2 style="font-size:1.45rem;margin-bottom:1.15rem;">Donor &amp; Payment Details</h2>
          <form method="post" class="form-grid">
            <?= csrf_field() ?>

            <div class="field">
              <label>Choose Amount (INR) *</label>
              <div class="pill-group" style="margin-bottom:.75rem;">
                <?php foreach ([500, 1000, 2500, 5000, 10000] as $preset): ?>
                  <button type="button" class="pill <?= (int)$prefillAmount === $preset ? 'active' : '' ?>" data-preset-amt="<?= $preset ?>">₹<?= number_format($preset) ?></button>
                <?php endforeach; ?>
              </div>
              <input type="number" name="amount" id="amountInput" min="10" step="1" required value="<?= e((string)($prefillAmount > 0 ? $prefillAmount : 1000)) ?>" style="font-size:1.1rem;font-weight:700;color:var(--navy);">
            </div>

            <div class="field">
              <label for="campaign_id">Select Campaign / Fund</label>
              <select name="campaign_id" id="campaign_id">
                <option value="">General Fund (All Programs)</option>
                <?php foreach ($campaigns as $c): ?>
                  <option value="<?= (int)$c['id'] ?>" <?= $prefillCampaign === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-grid form-grid-2">
              <div class="field">
                <label for="donor_name">Full Name *</label>
                <input type="text" id="donor_name" name="donor_name" required>
              </div>
              <div class="field">
                <label for="donor_phone">Phone / WhatsApp *</label>
                <input type="tel" id="donor_phone" name="donor_phone" required placeholder="+91 XXXXX XXXXX">
              </div>
            </div>

            <div class="form-grid form-grid-2">
              <div class="field">
                <label for="donor_email">Email (Optional)</label>
                <input type="email" id="donor_email" name="donor_email">
              </div>
              <div class="field">
                <label for="donor_pan">PAN (Optional, for receipt)</label>
                <input type="text" id="donor_pan" name="donor_pan" placeholder="ABCDE1234F" style="text-transform:uppercase;">
              </div>
            </div>

            <div class="field">
              <label for="donor_address">Address (Optional)</label>
              <input type="text" id="donor_address" name="donor_address">
            </div>

            <div class="form-grid form-grid-2">
              <div class="field">
                <label for="payment_method">Payment Method *</label>
                <select name="payment_method" id="payment_method">
                  <option value="UPI">UPI / QR Code</option>
                  <option value="Bank Transfer">Bank Transfer (NEFT/IMPS/RTGS)</option>
                </select>
              </div>
              <div class="field">
                <label for="payment_ref">UTR / Transaction Ref (Optional)</label>
                <input type="text" id="payment_ref" name="payment_ref" placeholder="12-digit UTR number">
              </div>
            </div>

            <div class="field">
              <label for="notes">Note / Dedication (Optional)</label>
              <input type="text" id="notes" name="notes" placeholder="e.g., For Assam Flood Relief">
            </div>

            <label style="display:flex;align-items:center;gap:.55rem;font-size:.86rem;color:var(--ink-body);">
              <input type="checkbox" name="is_80g" value="1" checked>
              Issue official donation acknowledgment receipt
            </label>

            <button type="submit" class="btn btn-gold btn-block" style="min-height:48px;">Generate Donation Receipt &rarr;</button>
          </form>
        </div>
      </div>

      <!-- Dark Payment Info Column -->
      <div style="display:flex;flex-direction:column;gap:1.35rem;">
        <div class="aside-dark-card" style="text-align:center;" id="upiBox">
          <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.12);border-color:rgba(237,208,140,0.3);">Instant Payment</span>
          <h3 style="font-size:1.25rem;margin:.35rem 0 .25rem;">Pay via UPI / QR Code</h3>
          <?php if ($qrImage !== ''): ?>
            <div class="qr-showcase">
              <img src="<?= e(url($qrImage)) ?>" alt="Official Axis Bank UPI QR Code">
            </div>
          <?php endif; ?>
          <div class="vpa-box">
            <div class="lbl">UPI ID / VPA</div>
            <strong><?= e($upiId) ?></strong>
          </div>
          <div style="display:flex;gap:.55rem;justify-content:center;flex-wrap:wrap;">
            <button type="button" class="btn btn-outline-light btn-sm" data-copy="<?= e($upiId) ?>">Copy UPI ID</button>
            <a id="upiDeepLink" href="upi://pay?pa=<?= rawurlencode($upiId) ?>&pn=<?= rawurlencode($upiName) ?>&cu=INR" class="btn btn-forest btn-sm">Open UPI App</a>
          </div>
        </div>

        <div class="card" id="bankBox">
          <div class="card-body">
            <span class="card-kicker">NEFT / IMPS / RTGS</span>
            <h3 style="font-size:1.18rem;margin-bottom:.7rem;">Bank Account Details</h3>
            <div style="font-size:.87rem;line-height:1.9;color:var(--ink-body);">
              <div><strong>Account Name:</strong> <?= e($upiName) ?></div>
              <div><strong>Bank:</strong> <?= e(setting('bank_name')) ?></div>
              <div><strong>Branch:</strong> <?= e(setting('bank_branch')) ?></div>
              <div>
                <strong>Account No:</strong> <span style="font-family:monospace;font-weight:700;"><?= e(setting('bank_account_no')) ?></span>
                <button type="button" class="btn btn-outline btn-sm" style="padding:.15rem .55rem;font-size:.7rem;margin-left:.35rem;" data-copy="<?= e(setting('bank_account_no')) ?>">Copy</button>
              </div>
              <div>
                <strong>IFSC:</strong> <span style="font-family:monospace;font-weight:700;"><?= e(setting('bank_ifsc')) ?></span>
                <button type="button" class="btn btn-outline btn-sm" style="padding:.15rem .55rem;font-size:.7rem;margin-left:.35rem;" data-copy="<?= e(setting('bank_ifsc')) ?>">Copy</button>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <span class="card-kicker">Official Appeal &middot; Tap to Zoom</span>
            <h3 style="font-size:1.05rem;margin-bottom:.65rem;">Donation Poster</h3>
            <a href="<?= e(url('uploads/branding/donate-poster.jpg')) ?>" data-lightbox="<?= e(url('uploads/branding/donate-poster.jpg')) ?>" data-caption="Ansari Foundation Assam — Official Donation Poster" class="donate-poster-wrap">
              <img src="<?= e(url('uploads/branding/donate-poster.jpg')) ?>" alt="Ansari Foundation Donation Poster" loading="lazy">
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const amtInput = document.getElementById('amountInput');
const upiLink = document.getElementById('upiDeepLink');
const updateUpi = () => {
  const amt = parseFloat(amtInput.value || '0');
  upiLink.href = 'upi://pay?pa=<?= rawurlencode($upiId) ?>&pn=<?= rawurlencode($upiName) ?>&cu=INR' + (amt > 0 ? '&am=' + amt : '');
};
document.querySelectorAll('[data-preset-amt]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('[data-preset-amt]').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    amtInput.value = btn.getAttribute('data-preset-amt');
    updateUpi();
  });
});
amtInput.addEventListener('input', updateUpi);
updateUpi();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
