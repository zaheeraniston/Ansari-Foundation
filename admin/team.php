<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'add') {
        $name = trim((string)($_POST['name'] ?? ''));
        $role = trim((string)($_POST['role'] ?? ''));
        $cat = in_array($_POST['category'] ?? '', ['Founder & Core','Executive Committee','District Lead'], true) ? $_POST['category'] : 'Executive Committee';
        $dist = trim((string)($_POST['district'] ?? 'Bongaigaon, Assam'));
        $bio = trim((string)($_POST['bio'] ?? ''));
        $order = (int)($_POST['display_order'] ?? 10);
        try {
            $photo = handle_upload($_FILES['photo'] ?? [], 'team', ['jpg','jpeg','png','webp']);
            $pdo->prepare('INSERT INTO team_members (name, role, category, district, bio, photo, display_order, status) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$name, $role, $cat, $dist, $bio ?: null, $photo, $order, 'active']);
            flash('ok', 'Team member added.');
        } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
        redirect('admin/team.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT photo FROM team_members WHERE id = ?'); $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM team_members WHERE id = ?')->execute([$id]);
        flash('ok', 'Team member deleted.');
        redirect('admin/team.php');
    }
}
$rows = $pdo->query('SELECT * FROM team_members ORDER BY display_order ASC, id ASC')->fetchAll();
$pageTitle = 'Team';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Add Team / Committee Member</h2></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field"><label>Full Name *</label><input name="name" required></div>
    <div class="field"><label>Role / Designation *</label><input name="role" required></div>
    <div class="field"><label>Category</label><select name="category"><option>Founder & Core</option><option>Executive Committee</option><option>District Lead</option></select></div>
    <div class="field"><label>District</label><input name="district" value="Bongaigaon, Assam"></div>
    <div class="field"><label>Display Order</label><input type="number" name="display_order" value="10"></div>
    <div class="field"><label>Photo</label><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="field" style="grid-column:1/-1;"><label>Short Bio</label><input name="bio" maxlength="350"></div>
    <div><button type="submit" class="btn btn-primary">Add Member</button></div>
  </form>
</div>
<div class="panel">
  <div class="panel-head"><h2>Team Members (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Photo</th><th>Order</th><th>Name</th><th>Role</th><th>Category</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($rows as $m): ?>
      <tr>
        <td style="width:62px;">
          <?php if (!empty($m['photo'])): ?>
            <a href="<?= e(url($m['photo'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($m['photo'])) ?>" alt="" style="width:48px;height:56px;object-fit:cover;object-position:top;border-radius:8px;border:1px solid #cbd5e1;"></a>
          <?php else: ?><span style="font-size:.7rem;color:#94a3b8;">None</span><?php endif; ?>
        </td>
        <td><?= (int)$m['display_order'] ?></td>
        <td><strong><?= e($m['name']) ?></strong><br><small style="color:var(--muted);"><?= e($m['district']) ?></small></td>
        <td><?= e($m['role']) ?></td>
        <td><?= e($m['category']) ?></td>
        <td class="actions">
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete team member?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
