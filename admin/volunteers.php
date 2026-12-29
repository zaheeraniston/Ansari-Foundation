<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'status' && $id > 0) {
        $st = in_array($_POST['status'] ?? '', ['pending','approved','active','inactive'], true) ? $_POST['status'] : 'active';
        $pdo->prepare('UPDATE volunteers SET status = ? WHERE id = ?')->execute([$st, $id]);
        flash('ok', 'Volunteer status updated.');
    } elseif ($action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM volunteers WHERE id = ?')->execute([$id]);
        flash('ok', 'Volunteer removed.');
    }
    redirect('admin/volunteers.php');
}

$rows = $pdo->query("SELECT * FROM volunteers ORDER BY FIELD(status,'pending','approved','active','inactive'), id DESC")->fetchAll();
$pageTitle = 'Volunteers';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head"><h2>Volunteers (<?= count($rows) ?>)</h2><a href="<?= e(url('admin/reports.php?export=volunteers')) ?>" class="btn btn-outline btn-sm">Export CSV</a></div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Ref</th><th>Name</th><th>District</th><th>Skills / Availability</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $v): ?>
          <tr>
            <td><code><?= e($v['ref_code']) ?></code></td>
            <td><strong><?= e($v['full_name']) ?></strong><br><small style="color:var(--muted);"><?= e($v['phone']) ?></small></td>
            <td><?= e($v['district']) ?>, <?= e($v['state']) ?></td>
            <td><?= e($v['skills'] ?: '—') ?><br><small style="color:var(--muted);"><?= e($v['availability']) ?></small></td>
            <td><span class="badge <?= in_array($v['status'], ['approved','active'], true) ? 'badge-green' : 'badge-brass' ?>"><?= e($v['status']) ?></span></td>
            <td class="actions">
              <?php if ($v['status'] === 'pending'): ?>
                <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>"><input type="hidden" name="status" value="active"><button type="submit" class="btn btn-forest btn-sm">Approve</button></form>
              <?php endif; ?>
              <a class="btn btn-outline btn-sm" href="https://wa.me/<?= e(clean_phone_wa($v['phone'])) ?>" target="_blank">WA</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete volunteer?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
