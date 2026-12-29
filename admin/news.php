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
        $cat = trim((string)($_POST['category'] ?? 'Press Release'));
        $author = trim((string)($_POST['author'] ?? 'AFA Editorial Desk'));
        $pubDate = trim((string)($_POST['published_at'] ?? date('Y-m-d')));
        $status = in_array($_POST['status'] ?? '', ['published','draft'], true) ? $_POST['status'] : 'published';
        $excerpt = trim((string)($_POST['excerpt'] ?? ''));
        $rawContent = trim((string)($_POST['content'] ?? ''));
        $htmlContent = '<p>' . nl2br(e($rawContent)) . '</p>';
        try {
            $img = handle_upload($_FILES['image'] ?? [], 'news', ['jpg','jpeg','png','webp']);
            $slug = slugify($title) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $pdo->prepare('INSERT INTO news_posts (title, slug, category, excerpt, content, image, author, status, published_at) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$title, $slug, $cat, $excerpt, $htmlContent, $img, $author, $status, $pubDate]);
            flash('ok', 'Post saved.');
        } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
        redirect('admin/news.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT image FROM news_posts WHERE id = ?'); $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM news_posts WHERE id = ?')->execute([$id]);
        flash('ok', 'Post deleted.');
        redirect('admin/news.php');
    }
}

$rows = $pdo->query('SELECT * FROM news_posts ORDER BY published_at DESC, id DESC')->fetchAll();
$pageTitle = 'News & Posts';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Publish News / Press Release</h2></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field" style="grid-column:span 2;"><label>Title *</label><input name="title" required></div>
    <div class="field"><label>Category</label><input name="category" value="Press Release"></div>
    <div class="field"><label>Author</label><input name="author" value="AFA Editorial Desk"></div>
    <div class="field"><label>Publish Date</label><input type="date" name="published_at" value="<?= date('Y-m-d') ?>"></div>
    <div class="field"><label>Status</label><select name="status"><option value="published">Published</option><option value="draft">Draft</option></select></div>
    <div class="field" style="grid-column:1/-1;"><label>Short Excerpt *</label><input name="excerpt" required maxlength="400"></div>
    <div class="field" style="grid-column:1/-1;"><label>Article Content *</label><textarea name="content" style="min-height:130px;" required></textarea></div>
    <div class="field"><label>Cover Image</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></div>
    <div style="display:flex;align-items:flex-end;"><button type="submit" class="btn btn-primary">Save Post</button></div>
  </form>
</div>
<div class="panel">
  <div class="panel-head"><h2>All Posts (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($rows as $p): ?>
      <tr>
        <td style="width:68px;">
          <?php if (!empty($p['image'])): ?>
            <a href="<?= e(url($p['image'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($p['image'])) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;"></a>
          <?php else: ?><span style="font-size:.7rem;color:#94a3b8;">None</span><?php endif; ?>
        </td>
        <td><strong><?= e($p['title']) ?></strong></td>
        <td><?= e($p['category']) ?></td>
        <td><?= e(date('d M Y', strtotime($p['published_at']))) ?></td>
        <td><span class="badge <?= $p['status'] === 'published' ? 'badge-green' : 'badge-brass' ?>"><?= e($p['status']) ?></span></td>
        <td class="actions">
          <a class="btn btn-outline btn-sm" href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>" target="_blank">View</a>
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete post?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
