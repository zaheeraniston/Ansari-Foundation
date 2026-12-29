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
        $cat = $_POST['category'] ?? 'Registration';
        $cats = ['Registration','NGO Darpan','80G & 12A','Annual Report','Financial Audit','Policy','Other'];
        if (!in_array($cat, $cats, true)) $cat = 'Other';
        $docNo = trim((string)($_POST['doc_number'] ?? ''));
        $date = trim((string)($_POST['issue_date'] ?? '')) ?: null;
        $desc = trim((string)($_POST['description'] ?? ''));
        $isPub = isset($_POST['is_public']) ? 1 : 0;
        try {
            $path = handle_upload($_FILES['file'] ?? [], 'documents', ['pdf','jpg','jpeg','png','webp']);
            $pdo->prepare('INSERT INTO documents (title, category, doc_number, issue_date, description, file_path, is_public) VALUES (?,?,?,?,?,?,?)')
                ->execute([$title, $cat, $docNo ?: null, $date, $desc ?: null, $path, $isPub]);
            flash('ok', 'Document uploaded.');
        } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
        redirect('admin/documents.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT file_path FROM documents WHERE id = ?'); $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM documents WHERE id = ?')->execute([$id]);
        flash('ok', 'Document deleted.');
        redirect('admin/documents.php');
    }
}
$rows = $pdo->query('SELECT * FROM documents ORDER BY issue_date DESC, id DESC')->fetchAll();
$pageTitle = 'Compliance Docs';
require __DIR__ . '/includes/layout_start.php';
?>
<div class="panel">
  <div class="panel-head"><h2>Upload Compliance Document / Scholarship List</h2></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="field" style="grid-column:span 2;"><label>Title *</label><input name="title" required></div>
    <div class="field"><label>Category</label><select name="category"><option>Registration</option><option>NGO Darpan</option><option>80G & 12A</option><option>Annual Report</option><option>Financial Audit</option><option>Policy</option><option>Other</option></select></div>
    <div class="field"><label>Document Number</label><input name="doc_number"></div>
    <div class="field"><label>Issue Date</label><input type="date" name="issue_date"></div>
    <div class="field"><label>File (PDF/Image)</label><input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp"></div>
    <div class="field" style="grid-column:1/-1;"><label>Description</label><input name="description"></div>
    <div style="grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;">
      <label style="font-size:.82rem;"><input type="checkbox" name="is_public" value="1" checked> Show on public Transparency page</label>
      <button type="submit" class="btn btn-primary">Upload Document</button>
    </div>
  </form>
</div>
<div class="panel">
  <div class="panel-head"><h2>All Documents (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap"><table class="responsive"><thead><tr><th>Preview</th><th>Title</th><th>Category</th><th>Visibility</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($rows as $doc):
      $isDocImg = preg_match('/\.(jpg|jpeg|png|webp)$/i', (string)($doc['file_path'] ?? ''));
    ?>
      <tr>
        <td style="width:68px;">
          <?php if ($isDocImg): ?>
            <a href="<?= e(url($doc['file_path'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($doc['file_path'])) ?>" alt="" style="width:52px;height:56px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;"></a>
          <?php elseif (!empty($doc['file_path'])): ?>
            <span class="badge badge-navy">PDF</span>
          <?php else: ?><span style="font-size:.7rem;color:#94a3b8;">None</span><?php endif; ?>
        </td>
        <td><strong><?= e($doc['title']) ?></strong><br><small style="color:var(--muted);"><?= e($doc['doc_number'] ?: '—') ?></small></td>
        <td><?= e($doc['category']) ?></td>
        <td><span class="badge <?= (int)$doc['is_public'] === 1 ? 'badge-green' : 'badge-brass' ?>"><?= (int)$doc['is_public'] === 1 ? 'Public' : 'Internal' ?></span></td>
        <td class="actions">
          <?php if (!empty($doc['file_path'])): ?><a class="btn btn-outline btn-sm" href="<?= e(url($doc['file_path'])) ?>" target="_blank">Open</a><?php endif; ?>
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete document?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$doc['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Del</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
