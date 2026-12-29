<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'add') {
        $name = trim((string)($_POST['full_name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $district = trim((string)($_POST['district'] ?? 'Bongaigaon'));
        $state = trim((string)($_POST['state'] ?? 'Assam'));
        $desig = trim((string)($_POST['designation'] ?? 'Member'));
        $mType = in_array($_POST['membership_type'] ?? '', ['General Member','Active Member','Life Member','Patron'], true) ? $_POST['membership_type'] : 'General Member';
        if ($name !== '' && $phone !== '') {
            $code = next_code('members', 'member_code', 'AFA-M');
            $pdo->prepare('INSERT INTO members (member_code, full_name, email, phone, district, state, membership_type, designation, status, joined_at) VALUES (?,?,?,?,?,?,?,?,?,CURDATE())')
                ->execute([$code, $name, $email ?: null, $phone, $district, $state, $mType, $desig, 'verified']);
            flash('ok', "Member {$code} added.");
        }
        redirect('admin/members.php');
    }

    if ($action === 'status') {
        $id = (int)($_POST['id'] ?? 0);
        $st = in_array($_POST['status'] ?? '', ['pending','verified','inactive','rejected'], true) ? $_POST['status'] : 'verified';
        $pdo->prepare('UPDATE members SET status = ?, joined_at = COALESCE(joined_at, CURDATE()) WHERE id = ?')->execute([$st, $id]);
        flash('ok', 'Member status updated.');
        redirect('admin/members.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT photo FROM members WHERE id = ?');
        $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM members WHERE id = ?')->execute([$id]);
        flash('ok', 'Member deleted.');
        redirect('admin/members.php');
    }
}

$rows = $pdo->query("SELECT * FROM members ORDER BY FIELD(status,'pending','verified','inactive','rejected'), id DESC")->fetchAll();
$pageTitle = 'Members';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head"><h2>Add Verified Member</h2><a href="<?= e(url('admin/reports.php?export=members')) ?>" class="btn btn-outline btn-sm">Export CSV</a></div>
  <form method="post" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field"><label>Full Name *</label><input name="full_name" required></div>
    <div class="field"><label>Phone *</label><input name="phone" required></div>
    <div class="field"><label>Email</label><input type="email" name="email"></div>
    <div class="field"><label>District</label><input name="district" value="Bongaigaon"></div>
    <div class="field"><label>State</label><input name="state" value="Assam"></div>
    <div class="field"><label>Designation</label><input name="designation" value="Member"></div>
    <div class="field"><label>Type</label><select name="membership_type"><option>General Member</option><option>Active Member</option><option>Life Member</option><option>Patron</option></select></div>
    <div style="display:flex;align-items:flex-end;"><button type="submit" class="btn btn-primary">Add Member</button></div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Members Directory (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Code</th><th>Name</th><th>Type / District</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $m): ?>
          <tr>
            <td><code><?= e($m['member_code']) ?></code></td>
            <td><strong><?= e($m['full_name']) ?></strong><br><small style="color:var(--muted);"><?= e($m['phone']) ?></small></td>
            <td><?= e($m['membership_type']) ?><br><small style="color:var(--muted);"><?= e($m['district']) ?>, <?= e($m['state']) ?></small></td>
            <td><span class="badge <?= $m['status'] === 'verified' ? 'badge-green' : ($m['status'] === 'pending' ? 'badge-brass' : 'badge-red') ?>"><?= e($m['status']) ?></span></td>
            <td class="actions">
              <?php if ($m['status'] !== 'verified'): ?>
                <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><input type="hidden" name="status" value="verified"><button type="submit" class="btn btn-forest btn-sm">Verify</button></form>
              <?php endif; ?>
              <a class="btn btn-outline btn-sm" href="<?= e(url('verify.php?q=' . urlencode($m['member_code']))) ?>" target="_blank">Verify Link</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete member?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
