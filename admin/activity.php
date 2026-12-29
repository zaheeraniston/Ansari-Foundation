<?php
declare(strict_types=1);
$pageTitle = 'Activity Logs';
require __DIR__ . '/includes/layout_start.php';

$logs = db()->query('SELECT l.*, a.name AS admin_name FROM activity_logs l LEFT JOIN admins a ON a.id = l.admin_id ORDER BY l.id DESC LIMIT 150')->fetchAll();
?>
<div class="panel">
  <div class="panel-head"><h2>Recent Audit &amp; Activity Logs</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Date &amp; Time</th><th>Admin</th><th>Action</th><th>Details</th></tr></thead><tbody>
    <?php foreach ($logs as $l): ?>
      <tr>
        <td style="white-space:nowrap;font-size:.78rem;color:var(--muted);"><?= e(date('d M Y, h:i A', strtotime($l['created_at']))) ?></td>
        <td><?= e($l['admin_name'] ?: 'Public / System') ?></td>
        <td><code><?= e($l['action']) ?></code></td>
        <td><?= e($l['details']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
