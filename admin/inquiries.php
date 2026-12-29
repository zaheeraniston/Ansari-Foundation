<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'close' && $id > 0) {
        $pdo->prepare("UPDATE inquiries SET status = 'closed' WHERE id = ?")->execute([$id]);
        flash('ok', 'Inquiry marked closed.');
    } elseif ($action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM inquiries WHERE id = ?')->execute([$id]);
        flash('ok', 'Inquiry deleted.');
    }
    redirect('admin/inquiries.php');
}
$rows = $pdo->query("SELECT * FROM inquiries ORDER BY FIELD(status,'new','replied','closed'), id DESC")->fetchAll();
$pageTitle = 'Inquiries';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Contact Inquiries (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Sender</th><th>Subject / Message</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php if (empty($rows)): ?><tr><td colspan="4" style="color:var(--muted);">No inquiries yet.</td></tr>
    <?php else: foreach ($rows as $inq): ?>
      <tr>
        <td><strong><?= e($inq['name']) ?></strong><br><small style="color:var(--muted);"><?= e($inq['phone'] ?: '') ?> <?= e($inq['email'] ?: '') ?></small></td>
        <td><strong><?= e($inq['subject']) ?></strong><br><small style="color:var(--muted);"><?= e($inq['message']) ?></small></td>
        <td><span class="badge <?= $inq['status'] === 'new' ? 'badge-brass' : 'badge-green' ?>"><?= e($inq['status']) ?></span></td>
        <td class="actions">
          <?php if ($inq['status'] !== 'closed'): ?>
            <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="close"><input type="hidden" name="id" value="<?= (int)$inq['id'] ?>"><button type="submit" class="btn btn-forest btn-sm">Done</button></form>
          <?php endif; ?>
          <?php if (!empty($inq['phone'])): ?><a class="btn btn-outline btn-sm" href="https://wa.me/<?= e(clean_phone_wa($inq['phone'])) ?>" target="_blank">WA</a><?php endif; ?>
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete inquiry?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$inq['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; endif; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
