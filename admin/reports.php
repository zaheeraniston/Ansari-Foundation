<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if (isset($_GET['export'])) {
    $type = (string)$_GET['export'];
    $exports = [
        'donations' => [
            'filename' => 'afa-donations.csv',
            'headers' => ['Receipt No','Donor','Phone','Email','PAN','Amount','Method','Ref','Status','Date'],
            'sql' => 'SELECT receipt_no, donor_name, donor_phone, donor_email, donor_pan, amount, payment_method, payment_ref, payment_status, donated_at FROM donations ORDER BY id DESC',
        ],
        'members' => [
            'filename' => 'afa-members.csv',
            'headers' => ['Member Code','Name','Phone','Email','Type','Designation','District','State','Status','Joined'],
            'sql' => 'SELECT member_code, full_name, phone, email, membership_type, designation, district, state, status, joined_at FROM members ORDER BY id DESC',
        ],
        'volunteers' => [
            'filename' => 'afa-volunteers.csv',
            'headers' => ['Ref Code','Name','Phone','Email','District','State','Skills','Availability','Status'],
            'sql' => 'SELECT ref_code, full_name, phone, email, district, state, skills, availability, status FROM volunteers ORDER BY id DESC',
        ],
        'certificates' => [
            'filename' => 'afa-certificates.csv',
            'headers' => ['Cert Code','Recipient','Type','Issue Date','Ref Note','Status'],
            'sql' => 'SELECT cert_code, recipient_name, cert_type, issue_date, ref_note, status FROM certificates ORDER BY id DESC',
        ],
    ];
    if (isset($exports[$type])) {
        $cfg = $exports[$type];
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $cfg['filename'] . '"');
        $out = fopen('php://output', 'w');
        fputcsv($out, $cfg['headers']);
        foreach ($pdo->query($cfg['sql'], PDO::FETCH_NUM) as $row) {
            fputcsv($out, $row);
        }
        fclose($out);
        exit;
    }
}

$campSummary = $pdo->query("SELECT c.title, c.target_amount, c.raised_amount, COUNT(d.id) AS donors FROM campaigns c LEFT JOIN donations d ON d.campaign_id = c.id AND d.payment_status='verified' GROUP BY c.id ORDER BY c.raised_amount DESC")->fetchAll();
$distSummary = $pdo->query("SELECT district, COUNT(*) AS cnt FROM members GROUP BY district ORDER BY cnt DESC")->fetchAll();
$pageTitle = 'Reports & CSV Exports';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head"><h2>Download CSV Reports</h2></div>
  <div style="display:flex;flex-wrap:wrap;gap:.65rem;">
    <a class="btn btn-primary" href="?export=donations">Export Donations CSV</a>
    <a class="btn btn-forest" href="?export=members">Export Members CSV</a>
    <a class="btn btn-outline" href="?export=volunteers">Export Volunteers CSV</a>
    <a class="btn btn-outline" href="?export=certificates">Export Certificates CSV</a>
  </div>
</div>

<div class="form-grid form-grid-2">
  <div class="panel">
    <div class="panel-head"><h2>Campaign-Wise Summary</h2></div>
    <div class="table-wrap"><table class="responsive"><thead><tr><th>Campaign</th><th>Raised</th><th>Goal</th><th>Verified Donors</th></tr></thead><tbody>
      <?php foreach ($campSummary as $r): ?>
        <tr><td><?= e($r['title']) ?></td><td><?= e(money_inr($r['raised_amount'])) ?></td><td><?= e(money_inr($r['target_amount'])) ?></td><td><?= (int)$r['donors'] ?></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>District-Wise Members</h2></div>
    <div class="table-wrap"><table class="responsive"><thead><tr><th>District</th><th>Total Members</th></tr></thead><tbody>
      <?php if (empty($distSummary)): ?><tr><td colspan="2" style="color:var(--muted);">No members registered yet.</td></tr>
      <?php else: foreach ($distSummary as $r): ?>
        <tr><td><?= e($r['district']) ?></td><td><?= (int)$r['cnt'] ?></td></tr>
      <?php endforeach; endif; ?>
    </tbody></table></div>
  </div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
