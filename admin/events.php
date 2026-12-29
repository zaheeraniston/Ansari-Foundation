<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'add') {
        $title = trim((string)($_POST['title'] ?? ''));
        $cat = trim((string)($_POST['category'] ?? 'Relief Drive'));
        $date = trim((string)($_POST['event_date'] ?? date('Y-m-d')));
        $time = trim((string)($_POST['event_time'] ?? ''));
        $venue = trim((string)($_POST['venue'] ?? ''));
        $district = trim((string)($_POST['district'] ?? 'Bongaigaon'));
        $status = in_array($_POST['status'] ?? '', ['upcoming','completed','cancelled'], true) ? $_POST['status'] : 'upcoming';
        $desc = trim((string)($_POST['description'] ?? ''));
        try {
            $img = handle_upload($_FILES['image'] ?? [], 'events', ['jpg','jpeg','png','webp']);
            $slug = slugify($title) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $pdo->prepare('INSERT INTO events (title, slug, category, event_date, event_time, venue, district, image, description, status) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$title, $slug, $cat, $date, $time ?: null, $venue, $district, $img, $desc ?: null, $status]);
            flash('ok', 'Event added.');
        } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
        redirect('admin/events.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT image FROM events WHERE id = ?'); $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
        flash('ok', 'Event deleted.');
        redirect('admin/events.php');
    }
}

$rows = $pdo->query('SELECT * FROM events ORDER BY event_date DESC, id DESC')->fetchAll();
$pageTitle = 'Events';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Add Event / Relief Drive</h2></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field" style="grid-column:span 2;"><label>Title *</label><input name="title" required></div>
    <div class="field"><label>Category</label><input name="category" value="Relief Drive"></div>
    <div class="field"><label>Date *</label><input type="date" name="event_date" required></div>
    <div class="field"><label>Time</label><input name="event_time" placeholder="10:00 AM"></div>
    <div class="field"><label>Status</label><select name="status"><option value="upcoming">Upcoming</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
    <div class="field" style="grid-column:span 2;"><label>Venue *</label><input name="venue" required></div>
    <div class="field"><label>District</label><input name="district" value="Bongaigaon"></div>
    <div class="field" style="grid-column:1/-1;"><label>Description</label><textarea name="description"></textarea></div>
    <div class="field"><label>Photo (Optional)</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></div>
    <div style="display:flex;align-items:flex-end;"><button type="submit" class="btn btn-primary">Save Event</button></div>
  </form>
</div>
<div class="panel">
  <div class="panel-head"><h2>All Events (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Image</th><th>Title</th><th>Date</th><th>Venue</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($rows as $ev): ?>
      <tr>
        <td style="width:68px;">
          <?php if (!empty($ev['image'])): ?>
            <a href="<?= e(url($ev['image'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($ev['image'])) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;"></a>
          <?php else: ?><span style="font-size:.7rem;color:#94a3b8;">None</span><?php endif; ?>
        </td>
        <td><strong><?= e($ev['title']) ?></strong><br><small style="color:var(--muted);"><?= e($ev['category']) ?></small></td>
        <td><?= e(date('d M Y', strtotime($ev['event_date']))) ?></td>
        <td><?= e($ev['venue']) ?>, <?= e($ev['district']) ?></td>
        <td><span class="badge <?= $ev['status'] === 'upcoming' ? 'badge-green' : 'badge-navy' ?>"><?= e($ev['status']) ?></span></td>
        <td class="actions">
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete event?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
