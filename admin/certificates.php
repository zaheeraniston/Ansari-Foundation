<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'add') {
        $name = trim((string)($_POST['recipient_name'] ?? ''));
        $type = $_POST['cert_type'] ?? 'Appreciation Certificate';
        $types = ['Appreciation Certificate','Volunteer Certificate','Membership Certificate','Authorization Letter','80G Acknowledgment'];
        if (!in_array($type, $types, true)) $type = 'Appreciation Certificate';
        $date = trim((string)($_POST['issue_date'] ?? date('Y-m-d')));
        $refNote = trim((string)($_POST['ref_note'] ?? ''));
        $remarks = trim((string)($_POST['remarks'] ?? ''));
        if ($name !== '') {
            $code = next_code('certificates', 'cert_code', 'AFA-C');
            $pdo->prepare('INSERT INTO certificates (cert_code, recipient_name, cert_type, issue_date, ref_note, remarks, status) VALUES (?,?,?,?,?,?,?)')
                ->execute([$code, $name, $type, $date, $refNote ?: null, $remarks ?: null, 'valid']);
            log_activity('certificate_issued', "{$code} | {$name}");
            flash('ok', "Certificate {$code} issued.");
        }
        redirect('admin/certificates.php');
    }
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM certificates WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('ok', 'Certificate deleted.');
        redirect('admin/certificates.php');
    }
}

$rows = $pdo->query('SELECT * FROM certificates ORDER BY id DESC')->fetchAll();
$pageTitle = 'Certificates';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head"><h2>Issue Certificate</h2><a href="<?= e(url('admin/reports.php?export=certificates')) ?>" class="btn btn-outline btn-sm">Export CSV</a></div>
  <form method="post" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field"><label>Recipient Name *</label><input name="recipient_name" required></div>
    <div class="field"><label>Certificate Type</label><select name="cert_type"><option>Appreciation Certificate</option><option>Volunteer Certificate</option><option>Membership Certificate</option><option>Authorization Letter</option><option>80G Acknowledgment</option></select></div>
    <div class="field"><label>Issue Date *</label><input type="date" name="issue_date" value="<?= date('Y-m-d') ?>" required></div>
    <div class="field" style="grid-column:1/-1;"><label>Event / Reference Line</label><input name="ref_note" placeholder="e.g., Flood Relief & Scholarship Distribution Drive, Sivasagar"></div>
    <div class="field" style="grid-column:1/-1;"><label>Citation / Remarks *</label><textarea name="remarks" required placeholder="In recognition of dedicated service and contribution..."></textarea></div>
    <div style="grid-column:1/-1;"><button type="submit" class="btn btn-primary">Issue Certificate</button></div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Issued Certificates (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Code</th><th>Recipient</th><th>Type</th><th>Issued</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $c): ?>
          <tr>
            <td><code><?= e($c['cert_code']) ?></code></td>
            <td><strong><?= e($c['recipient_name']) ?></strong></td>
            <td><?= e($c['cert_type']) ?></td>
            <td><?= e(date('d M Y', strtotime($c['issue_date']))) ?></td>
            <td class="actions">
              <a class="btn btn-primary btn-sm" href="<?= e(url('admin/certificate-print.php?code=' . rawurlencode($c['cert_code']))) ?>" target="_blank">Print A4</a>
              <a class="btn btn-outline btn-sm" href="<?= e(url('verify.php?q=' . rawurlencode($c['cert_code']))) ?>" target="_blank">Verify</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete certificate?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
