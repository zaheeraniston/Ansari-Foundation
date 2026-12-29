<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM campaigns WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Education'));
        $location = trim((string)($_POST['location'] ?? 'Assam'));
        $target = (float)($_POST['target_amount'] ?? 0);
        $raised = (float)($_POST['raised_amount'] ?? 0);
        $beneficiaries = (int)($_POST['beneficiaries'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['ongoing', 'completed', 'paused'], true) ? $_POST['status'] : 'ongoing';
        $shortDesc = trim((string)($_POST['short_desc'] ?? ''));
        $desc = trim((string)($_POST['description'] ?? ''));
        $updates = trim((string)($_POST['impact_updates'] ?? ''));
        $featured = isset($_POST['featured']) ? 1 : 0;
        $acceptsDonations = isset($_POST['accepts_donations']) ? 1 : 0;
        if (!$acceptsDonations && $target <= 0) {
            $target = 0;
        }

        try {
            $image = handle_upload($_FILES['image'] ?? [], 'campaigns', ['jpg', 'jpeg', 'png', 'webp']);
            if ($id > 0) {
                $existing = $pdo->prepare('SELECT image FROM campaigns WHERE id = ?');
                $existing->execute([$id]);
                $oldImg = (string)($existing->fetchColumn() ?: '');
                if ($image) {
                    delete_upload($oldImg);
                } elseif (isset($_POST['remove_image']) && $oldImg !== '') {
                    delete_upload($oldImg);
                    $image = null;
                } else {
                    $image = $oldImg !== '' ? $oldImg : null;
                }
                $pdo->prepare('UPDATE campaigns SET title=?, category=?, location=?, target_amount=?, raised_amount=?, beneficiaries=?, status=?, featured=?, accepts_donations=?, image=?, short_desc=?, description=?, impact_updates=? WHERE id=?')
                    ->execute([$title, $category, $location, $target, $raised, $beneficiaries, $status, $featured, $acceptsDonations, $image, $shortDesc, $desc, $updates, $id]);
                flash('ok', 'Campaign updated.');
            } else {
                $slug = slugify($title) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
                $pdo->prepare('INSERT INTO campaigns (title, slug, category, location, target_amount, raised_amount, beneficiaries, status, featured, accepts_donations, image, short_desc, description, impact_updates) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$title, $slug, $category, $location, $target, $raised, $beneficiaries, $status, $featured, $acceptsDonations, $image, $shortDesc, $desc, $updates]);
                flash('ok', 'Campaign created.');
            }
        } catch (Throwable $ex) {
            flash('err', $ex->getMessage());
        }
        redirect('admin/campaigns.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $old = $pdo->prepare('SELECT image FROM campaigns WHERE id = ?');
        $old->execute([$id]);
        delete_upload((string)($old->fetchColumn() ?: ''));
        $pdo->prepare('DELETE FROM campaigns WHERE id = ?')->execute([$id]);
        flash('ok', 'Campaign deleted.');
        redirect('admin/campaigns.php');
    }
}

$rows = $pdo->query('SELECT * FROM campaigns ORDER BY featured DESC, id DESC')->fetchAll();
$pageTitle = 'Campaigns';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head"><h2><?= $edit ? 'Edit Campaign' : 'Create Campaign' ?></h2><?php if ($edit): ?><a href="campaigns.php" class="btn btn-outline btn-sm">Cancel Edit</a><?php endif; ?></div>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="field" style="grid-column:span 2;"><label>Title *</label><input name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
    <div class="field"><label>Category</label><input name="category" value="<?= e($edit['category'] ?? 'Education') ?>"></div>
    <div class="field"><label>Location</label><input name="location" value="<?= e($edit['location'] ?? 'Assam') ?>"></div>
    <div class="field"><label>Target Amount (INR — only if accepting donations)</label><input type="number" step="0.01" name="target_amount" value="<?= e((string)($edit['target_amount'] ?? '0')) ?>"></div>
    <div class="field"><label>Raised Amount (INR — only if accepting donations)</label><input type="number" step="0.01" name="raised_amount" value="<?= e((string)($edit['raised_amount'] ?? '0')) ?>"></div>
    <div class="field"><label>Beneficiaries</label><input type="number" name="beneficiaries" value="<?= e((string)($edit['beneficiaries'] ?? '0')) ?>"></div>
    <div class="field"><label>Status</label><select name="status"><?php foreach (['ongoing','completed','paused'] as $st): ?><option value="<?= $st ?>" <?= ($edit['status'] ?? 'ongoing') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option><?php endforeach; ?></select></div>
    <div class="field">
      <label>Cover Image (JPG/PNG/WEBP)</label>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
      <?php if (!empty($edit['image'])): ?>
        <div style="display:flex;align-items:center;gap:.65rem;margin-top:.55rem;">
          <a href="<?= e(url($edit['image'])) ?>" target="_blank" rel="noopener">
            <img src="<?= e(url($edit['image'])) ?>" alt="Current cover" style="width:60px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;">
          </a>
          <label style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:#9b2c2c;margin:0;cursor:pointer;">
            <input type="checkbox" name="remove_image" value="1"> Remove image
          </label>
        </div>
      <?php endif; ?>
    </div>
    <div class="field" style="grid-column:1/-1;"><label>Short Summary *</label><input name="short_desc" required maxlength="400" value="<?= e($edit['short_desc'] ?? '') ?>"></div>
    <div class="field" style="grid-column:1/-1;"><label>Full Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
    <div class="field" style="grid-column:1/-1;"><label>Impact Updates (one bullet per line)</label><textarea name="impact_updates"><?= e($edit['impact_updates'] ?? '') ?></textarea></div>
    <div style="grid-column:1/-1;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:.75rem 1rem;">
      <div style="display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;">
        <label style="font-size:.84rem;font-weight:600;cursor:pointer;"><input type="checkbox" name="accepts_donations" value="1" <?= !empty($edit['accepts_donations']) ? 'checked' : '' ?>> Accepts Public Donations (Show Amount, Progress &amp; Donate Button)</label>
        <label style="font-size:.84rem;cursor:pointer;"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Feature on Homepage</label>
      </div>
      <button type="submit" class="btn btn-primary"><?= $edit ? 'Update Campaign' : 'Save Campaign' ?></button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>All Campaigns (<?= count($rows) ?>)</h2></div>
  <div class="table-wrap">
    <table class="responsive">
      <thead><tr><th>Image</th><th>Title</th><th>Funding</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $c): ?>
          <tr>
            <td style="width:68px;">
              <?php if (!empty($c['image'])): ?>
                <a href="<?= e(url($c['image'])) ?>" target="_blank" rel="noopener">
                  <img src="<?= e(url($c['image'])) ?>" alt="<?= e($c['title']) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;">
                </a>
              <?php else: ?>
                <span style="font-size:.7rem;color:#94a3b8;">None</span>
              <?php endif; ?>
            </td>
            <td><strong><?= e($c['title']) ?></strong><?= !empty($c['featured']) ? ' <span class="badge badge-brass">Featured</span>' : '' ?><br><small style="color:var(--muted);"><?= e($c['category']) ?> &middot; <?= e($c['location']) ?></small></td>
            <td>
              <?php if (!empty($c['accepts_donations'])): ?>
                <?= e(money_inr($c['raised_amount'])) ?> / <?= e(money_inr($c['target_amount'])) ?>
                <br><span class="badge badge-green" style="margin-top:2px;">Donation Campaign</span>
              <?php else: ?>
                <span class="badge badge-navy">Funded (Amount Hidden)</span>
              <?php endif; ?>
            </td>
            <td><span class="badge <?= $c['status'] === 'ongoing' ? 'badge-green' : 'badge-navy' ?>"><?= e($c['status']) ?></span></td>
            <td class="actions">
              <a class="btn btn-outline btn-sm" href="<?= e(url('campaign.php?slug=' . urlencode($c['slug']))) ?>" target="_blank">View</a>
              <a class="btn btn-outline btn-sm" href="?edit=<?= (int)$c['id'] ?>">Edit</a>
              <form method="post" style="display:inline;" onsubmit="return confirm('Delete this campaign?');">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Del</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
