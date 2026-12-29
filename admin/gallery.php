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
        $type = ($_POST['media_type'] ?? 'photo') === 'video' ? 'video' : 'photo';
        $cat = trim((string)($_POST['category'] ?? 'Community'));
        $dist = trim((string)($_POST['district'] ?? 'Assam'));
        $caption = trim((string)($_POST['caption'] ?? ''));
        $videoUrl = trim((string)($_POST['video_url'] ?? ''));
        $featured = isset($_POST['featured']) ? 1 : 0;
        try {
            $filePath = $type === 'photo' ? handle_upload($_FILES['file'] ?? [], 'gallery', ['jpg','jpeg','png','webp']) : null;
            if ($type === 'photo' && !$filePath) {
                throw new RuntimeException('Please select a photo to upload.');
            }
            $pdo->prepare('INSERT INTO gallery_items (title, media_type, file_path, video_url, category, district, caption, featured) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$title, $type, $filePath, $videoUrl ?: null, $cat, $dist, $caption ?: null, $featured]);
            flash('ok', 'Gallery item added.');
        } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
        redirect('admin/gallery.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT file_path FROM gallery_items WHERE id = ?'); $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM gallery_items WHERE id = ?')->execute([$id]);
        flash('ok', 'Gallery item deleted.');
        redirect('admin/gallery.php');
    }
}

$rows = $pdo->query('SELECT * FROM gallery_items ORDER BY featured DESC, id DESC')->fetchAll();
$pageTitle = 'Gallery';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Add Photo or Video Link</h2></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field" style="grid-column:span 2;"><label>Title *</label><input name="title" required></div>
    <div class="field"><label>Type</label><select name="media_type"><option value="photo">Photo Upload</option><option value="video">Video URL</option></select></div>
    <div class="field"><label>Category</label><input name="category" value="Education"></div>
    <div class="field"><label>District</label><input name="district" value="Assam"></div>
    <div class="field"><label>Photo File (if Photo)</label><input type="file" name="file" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="field" style="grid-column:span 2;"><label>Video URL (if Video)</label><input name="video_url" placeholder="https://youtube.com/..."></div>
    <div class="field"><label>Caption</label><input name="caption"></div>
    <div style="grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;">
      <label style="font-size:.82rem;"><input type="checkbox" name="featured" value="1"> Feature on Homepage</label>
      <button type="submit" class="btn btn-primary">Add to Gallery</button>
    </div>
  </form>
</div>
<div class="panel">
  <div class="panel-head"><h2>Gallery Items (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Preview</th><th>Title</th><th>Category</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($rows as $g): ?>
      <tr>
        <td><?php if ($g['media_type'] === 'photo' && !empty($g['file_path'])): ?><img src="<?= e(url($g['file_path'])) ?>" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:4px;"><?php else: ?><span class="badge badge-navy">Video</span><?php endif; ?></td>
        <td><strong><?= e($g['title']) ?></strong><?= !empty($g['featured']) ? ' <span class="badge badge-brass">Featured</span>' : '' ?><br><small style="color:var(--muted);"><?= e($g['district']) ?></small></td>
        <td><?= e($g['category']) ?></td>
        <td class="actions">
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete item?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
