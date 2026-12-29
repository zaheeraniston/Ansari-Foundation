<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();

// WhatsApp tracking & redirect
if (isset($_GET['send_wa'])) {
    $id = (int)$_GET['send_wa'];
    $stmt = $pdo->prepare('SELECT * FROM donations WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    if ($don = $stmt->fetch()) {
        $pdo->prepare('UPDATE donations SET whatsapp_sent = 1 WHERE id = ?')->execute([$id]);
        log_activity('whatsapp_sent', $don['receipt_no'] . ' | ' . $don['donor_name']);
        header('Location: ' . whatsapp_receipt_url($don));
        exit;
    }
    flash('err', 'Donation not found.');
    redirect('admin/donations.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'add') {
        $name = trim((string)($_POST['donor_name'] ?? ''));
        $phone = trim((string)($_POST['donor_phone'] ?? ''));
        $amount = (float)($_POST['amount'] ?? 0);
        $method = in_array($_POST['payment_method'] ?? '', ['UPI', 'Cash', 'Bank Transfer', 'Cheque'], true) ? $_POST['payment_method'] : 'UPI';
        $campaignId = (int)($_POST['campaign_id'] ?? 0) ?: null;
        $status = in_array($_POST['payment_status'] ?? '', ['verified', 'pending'], true) ? $_POST['payment_status'] : 'verified';
        $pan = strtoupper(trim((string)($_POST['donor_pan'] ?? '')));
        $ref = trim((string)($_POST['payment_ref'] ?? ''));
        $addr = trim((string)($_POST['donor_address'] ?? ''));
        $is80g = isset($_POST['is_80g']) ? 1 : 0;

        if ($name === '' || $phone === '' || $amount <= 0) {
            flash('err', 'Name, phone, and positive amount are required.');
        } else {
            $receiptNo = next_code('donations', 'receipt_no', 'AFA-80G');
            $stmt = $pdo->prepare('INSERT INTO donations (receipt_no, campaign_id, donor_name, donor_phone, donor_pan, donor_address, amount, payment_method, payment_ref, payment_status, is_80g) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$receiptNo, $campaignId, $name, $phone, $pan ?: null, $addr ?: null, $amount, $method, $ref ?: null, $status, $is80g]);
            if ($status === 'verified' && $campaignId) {
                $pdo->prepare('UPDATE campaigns SET raised_amount = raised_amount + ? WHERE id = ?')->execute([$amount, $campaignId]);
            }
            log_activity('donation_added', "{$receiptNo} | {$name} | " . money_inr($amount));
            flash('ok', "Donation {$receiptNo} recorded.");
        }
        redirect('admin/donations.php');
    }

    if ($action === 'status') {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = in_array($_POST['status'] ?? '', ['verified', 'pending', 'failed'], true) ? $_POST['status'] : 'pending';
        $stmt = $pdo->prepare('SELECT * FROM donations WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        if ($don = $stmt->fetch()) {
            $oldStatus = (string)$don['payment_status'];
            $pdo->prepare('UPDATE donations SET payment_status = ? WHERE id = ?')->execute([$newStatus, $id]);
            if ($oldStatus !== 'verified' && $newStatus === 'verified' && !empty($don['campaign_id'])) {
                $pdo->prepare('UPDATE campaigns SET raised_amount = raised_amount + ? WHERE id = ?')->execute([(float)$don['amount'], (int)$don['campaign_id']]);
            }
            log_activity('donation_status', "{$don['receipt_no']} → {$newStatus}");
            flash('ok', "Updated {$don['receipt_no']} to {$newStatus}.");
        }
        redirect('admin/donations.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM donations WHERE id = ?')->execute([$id]);
        log_activity('donation_deleted', "ID {$id}");
        flash('ok', 'Donation record deleted.');
        redirect('admin/donations.php');
    }
}

$filter = $_GET['status'] ?? 'all';
if (!in_array($filter, ['all', 'verified', 'pending', 'failed'], true)) {
    $filter = 'all';
}

if ($filter === 'all') {
    $rows = $pdo->query('SELECT d.*, c.title AS campaign_title FROM donations d LEFT JOIN campaigns c ON c.id = d.campaign_id ORDER BY d.donated_at DESC')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT d.*, c.title AS campaign_title FROM donations d LEFT JOIN campaigns c ON c.id = d.campaign_id WHERE d.payment_status = ? ORDER BY d.donated_at DESC');
    $stmt->execute([$filter]);
    $rows = $stmt->fetchAll();
}

$campaigns = $pdo->query('SELECT id, title FROM campaigns ORDER BY title')->fetchAll();
$pageTitle = 'Donations & 80G';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2>Add Manual Donation</h2>
    <a href="<?= e(url('admin/reports.php?export=donations')) ?>" class="btn btn-outline btn-sm">Export CSV</a>
  </div>
  <form method="post" class="form-grid form-grid-3">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <div class="field"><label>Donor Name *</label><input name="donor_name" required></div>
    <div class="field"><label>Phone / WhatsApp *</label><input name="donor_phone" required></div>
    <div class="field"><label>Amount (INR) *</label><input type="number" step="0.01" min="1" name="amount" required></div>
    <div class="field"><label>Payment Method</label><select name="payment_method"><option>UPI</option><option>Cash</option><option>Bank Transfer</option><option>Cheque</option></select></div>
    <div class="field"><label>Campaign</label><select name="campaign_id"><option value="">General Fund</option><?php foreach ($campaigns as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Status</label><select name="payment_status"><option value="verified">Verified</option><option value="pending">Pending</option></select></div>
    <div class="field"><label>PAN (Optional)</label><input name="donor_pan" style="text-transform:uppercase;"></div>
    <div class="field"><label>UTR / Ref No</label><input name="payment_ref"></div>
    <div class="field"><label>Address</label><input name="donor_address"></div>
    <div style="grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
      <label style="font-size:.82rem;"><input type="checkbox" name="is_80g" value="1" checked> Mark as 80G acknowledgment receipt</label>
      <button type="submit" class="btn btn-primary">Save Donation</button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>All Donations (<?= count($rows) ?>)</h2>
    <div style="display:flex;gap:.35rem;">
      <?php foreach (['all' => 'All', 'verified' => 'Verified', 'pending' => 'Pending'] as $k => $lbl): ?>
        <a href="?status=<?= $k ?>" class="btn btn-sm <?= $filter === $k ? 'btn-primary' : 'btn-outline' ?>"><?= e($lbl) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Receipt</th><th>Donor</th><th>Amount</th><th>Method / Ref</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $d): ?>
          <tr>
            <td><code><?= e($d['receipt_no']) ?></code><br><small style="color:var(--muted);"><?= e(date('d M Y', strtotime($d['donated_at']))) ?></small></td>
            <td><strong><?= e($d['donor_name']) ?></strong><br><small style="color:var(--muted);"><?= e($d['donor_phone']) ?></small></td>
            <td><strong><?= e(money_inr($d['amount'])) ?></strong><br><small style="color:var(--muted);"><?= e($d['campaign_title'] ?: 'General Fund') ?></small></td>
            <td><?= e($d['payment_method']) ?><br><small style="font-family:monospace;color:var(--muted);"><?= e($d['payment_ref'] ?: '—') ?></small></td>
            <td>
              <span class="badge <?= $d['payment_status'] === 'verified' ? 'badge-green' : ($d['payment_status'] === 'failed' ? 'badge-red' : 'badge-brass') ?>"><?= e($d['payment_status']) ?></span>
              <?php if ((int)$d['whatsapp_sent'] === 1): ?><div style="font-size:.68rem;color:var(--forest);margin-top:.2rem;">WA Sent</div><?php endif; ?>
            </td>
            <td class="actions">
              <?php if ($d['payment_status'] !== 'verified'): ?>
                <form method="post" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                  <input type="hidden" name="status" value="verified">
                  <button type="submit" class="btn btn-forest btn-sm">Verify</button>
                </form>
              <?php endif; ?>
              <a class="btn btn-outline btn-sm" href="<?= e(url('receipt.php?no=' . rawurlencode($d['receipt_no']))) ?>" target="_blank">Receipt</a>
              <a class="btn btn-outline btn-sm" href="<?= e(url('receipt.php?no=' . rawurlencode($d['receipt_no']) . '&print=1')) ?>" target="_blank">PDF</a>
              <a class="btn btn-forest btn-sm" href="?send_wa=<?= (int)$d['id'] ?>" target="_blank">WA</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete this donation record?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Del</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
