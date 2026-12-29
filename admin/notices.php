<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM notices WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $docType = (string)($_POST['doc_type'] ?? 'Official Notice');
        if ($docType === '__custom__') {
            $docType = trim((string)($_POST['custom_doc_type'] ?? 'Official Notice'));
        }
        $docType = mb_substr($docType !== '' ? $docType : 'Official Notice', 0, 120);
        $issueDate = trim((string)($_POST['issue_date'] ?? date('Y-m-d')));
        $status = in_array($_POST['status'] ?? '', ['issued', 'draft'], true) ? $_POST['status'] : 'issued';
        $recipient = trim((string)($_POST['recipient_to'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $body = trim((string)($_POST['body'] ?? ''));
        $sigName = trim((string)($_POST['signatory_name'] ?? 'General Secretary'));
        $sigRole = trim((string)($_POST['signatory_role'] ?? 'Ansari Foundation Assam'));

        if ($subject !== '' && $body !== '') {
            if ($id > 0) {
                $pdo->prepare('UPDATE notices SET doc_type=?, subject=?, recipient_to=?, body=?, issue_date=?, signatory_name=?, signatory_role=?, status=? WHERE id=?')
                    ->execute([$docType, $subject, $recipient ?: null, $body, $issueDate, $sigName, $sigRole, $status, $id]);
                flash('ok', 'Notice updated.');
            } else {
                $refNo = next_code('notices', 'ref_no', 'AFA-LTR');
                $pdo->prepare('INSERT INTO notices (ref_no, doc_type, subject, recipient_to, body, issue_date, signatory_name, signatory_role, status) VALUES (?,?,?,?,?,?,?,?,?)')
                    ->execute([$refNo, $docType, $subject, $recipient ?: null, $body, $issueDate, $sigName, $sigRole, $status]);
                log_activity('notice_created', "{$refNo} | {$subject}");
                flash('ok', "Notice {$refNo} created.");
            }
        }
        redirect('admin/notices.php');
    }
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM notices WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('ok', 'Notice deleted.');
        redirect('admin/notices.php');
    }
}

$presets = ['Official Notice', 'Press Release', 'Authorization Letter', 'Appeal Letter', 'Thank You Letter', 'Office Circular'];
$rows = $pdo->query('SELECT * FROM notices ORDER BY issue_date DESC, id DESC')->fetchAll();
$pageTitle = 'Notices & Letters';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= $edit ? 'Edit Notice / Letterhead' : 'Create Official Notice / Letter' ?></h2>
    <div style="display:flex;gap:.35rem;flex-wrap:wrap;">
      <button type="button" class="btn btn-outline btn-sm" onclick="fillTemplate('scholarship')">Scholarship Template</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillTemplate('relief')">Flood Relief Template</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillTemplate('auth')">Authorization Template</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillTemplate('appeal')">Donation Appeal</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillTemplate('thanks')">Thank You</button>
    </div>
  </div>
  <form method="post" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="field">
      <label>Document Type *</label>
      <?php $isCustom = $edit && !in_array($edit['doc_type'], $presets, true); ?>
      <select name="doc_type" id="docTypeSel" onchange="document.getElementById('customTypeWrap').style.display = this.value==='__custom__' ? 'block' : 'none';">
        <?php foreach ($presets as $p): ?><option value="<?= e($p) ?>" <?= ($edit['doc_type'] ?? 'Official Notice') === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
        <option value="__custom__" <?= $isCustom ? 'selected' : '' ?>>Custom Type...</option>
      </select>
    </div>
    <div class="field"><label>Issue Date *</label><input type="date" name="issue_date" value="<?= e($edit['issue_date'] ?? date('Y-m-d')) ?>" required></div>
    <div class="field"><label>Status</label><select name="status"><option value="issued" <?= ($edit['status'] ?? 'issued') === 'issued' ? 'selected' : '' ?>>Issued</option><option value="draft" <?= ($edit['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option></select></div>
    <div class="field" id="customTypeWrap" style="display:<?= $isCustom ? 'block' : 'none' ?>;grid-column:1/-1;"><label>Custom Document Type</label><input name="custom_doc_type" value="<?= e($isCustom ? $edit['doc_type'] : '') ?>"></div>
    <div class="field" style="grid-column:1/-1;"><label>To / Addressee</label><input name="recipient_to" id="recTo" value="<?= e($edit['recipient_to'] ?? '') ?>" placeholder="e.g., All Selected Candidates & District Coordinators"></div>
    <div class="field" style="grid-column:1/-1;"><label>Subject *</label><input name="subject" id="subj" required value="<?= e($edit['subject'] ?? '') ?>"></div>
    <div class="field" style="grid-column:1/-1;"><label>Body Content *</label><textarea name="body" id="bodyTxt" style="min-height:160px;" required><?= e($edit['body'] ?? '') ?></textarea></div>
    <div class="field"><label>Signatory Name</label><input name="signatory_name" value="<?= e($edit['signatory_name'] ?? 'Hafiz Adv. Elias Hossen Ansari') ?>"></div>
    <div class="field"><label>Signatory Role</label><input name="signatory_role" value="<?= e($edit['signatory_role'] ?? 'Founder & Chairman, Ansari Foundation Assam') ?>"></div>
    <div style="display:flex;align-items:flex-end;justify-content:flex-end;"><button type="submit" class="btn btn-primary"><?= $edit ? 'Update Notice' : 'Save & Issue Notice' ?></button></div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Issued Notices &amp; Letters (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Ref No</th><th>Type</th><th>Subject</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $n): ?>
          <tr>
            <td><code><?= e($n['ref_no']) ?></code></td>
            <td><?= e($n['doc_type']) ?></td>
            <td><strong><?= e($n['subject']) ?></strong></td>
            <td><?= e(date('d M Y', strtotime($n['issue_date']))) ?></td>
            <td class="actions">
              <a class="btn btn-primary btn-sm" href="<?= e(url('admin/notice-print.php?ref=' . rawurlencode($n['ref_no']))) ?>" target="_blank">Print Letterhead</a>
              <a class="btn btn-outline btn-sm" href="?edit=<?= (int)$n['id'] ?>">Edit</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete notice?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$n['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const templates = {
  scholarship: { type: 'Official Notice', to: 'All Selected Candidates & Parents', subj: 'Release of Scholarship Selection List — Medha Surya Britti 2026', body: 'It is hereby notified that Ansari Foundation Assam has published the selected candidates list under Medha Surya Britti 2026. Distribution date, time, and venue details will be communicated via our official website and WhatsApp helpline.' },
  relief: { type: 'Press Release', to: 'Media Representatives & General Public', subj: 'Emergency Flood Relief Distribution Drive in Assam', body: 'Ansari Foundation Assam is conducting emergency food and educational kit distribution for flood-affected families and students across Assam. We appeal to citizens and well-wishers to extend their generous support.' },
  auth: { type: 'Authorization Letter', to: 'Whomsoever It May Concern', subj: 'Authorization for Field Coordination & Verification', body: 'This is to certify that the bearer is an authorized representative of Ansari Foundation Assam for conducting field verification, educational surveys, and community relief coordination.' },
  appeal: { type: 'Appeal Letter', to: 'Dear Donors & Well-Wishers', subj: 'Appeal for Support Towards Education & Flood Relief', body: 'Ansari Foundation Assam humbly appeals for your kind contribution toward scholarships, school kits, and emergency relief for deserving students and families in Assam.' },
  thanks: { type: 'Thank You Letter', to: 'Esteemed Donor / Partner', subj: 'Letter of Gratitude & Appreciation', body: 'On behalf of Ansari Foundation Assam, we express our heartfelt gratitude for your generous support and partnership in empowering communities across Assam.' }
};
function fillTemplate(k) {
  const t = templates[k]; if (!t) return;
  document.getElementById('docTypeSel').value = t.type;
  document.getElementById('customTypeWrap').style.display = 'none';
  document.getElementById('recTo').value = t.to;
  document.getElementById('subj').value = t.subj;
  document.getElementById('bodyTxt').value = t.body;
}
</script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
