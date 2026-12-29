<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
$pageTitle = 'Announcements';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        $priority = in_array($_POST['priority'] ?? '', ['urgent', 'important', 'normal'], true) ? $_POST['priority'] : 'important';
        $actionLabel = trim((string)($_POST['action_label'] ?? ''));
        $actionUrl = trim((string)($_POST['action_url'] ?? ''));
        $publishDate = trim((string)($_POST['publish_date'] ?? date('Y-m-d')));
        $expiresAt = trim((string)($_POST['expires_at'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
        $showPopup = isset($_POST['show_popup']) ? 1 : 0;
        $removeAttachment = isset($_POST['remove_attachment']);

        if ($title === '' || $message === '') {
            flash('err', 'Title and announcement message are required.');
            redirect('admin/announcements.php' . ($id > 0 ? '?edit=' . $id : ''));
        }

        try {
            $newUpload = handle_upload($_FILES['attachment'] ?? [], 'announcements', ['jpg', 'jpeg', 'png', 'webp']);

            if ($id > 0) {
                $cur = $pdo->prepare('SELECT attachment_path FROM announcements WHERE id=? LIMIT 1');
                $cur->execute([$id]);
                $oldPath = (string)($cur->fetchColumn() ?: '');
                $finalPath = $oldPath;

                if ($removeAttachment && $oldPath !== '') {
                    $abs = dirname(__DIR__) . '/' . ltrim($oldPath, '/');
                    if (is_file($abs)) { @unlink($abs); }
                    $finalPath = '';
                }
                if ($newUpload !== null) {
                    if ($oldPath !== '' && $oldPath !== $newUpload) {
                        $abs = dirname(__DIR__) . '/' . ltrim($oldPath, '/');
                        if (is_file($abs)) { @unlink($abs); }
                    }
                    $finalPath = $newUpload;
                }

                $stmt = $pdo->prepare('UPDATE announcements SET title=?, message=?, priority=?, action_label=?, action_url=?, attachment_path=?, is_published=?, is_pinned=?, show_popup=?, publish_date=?, expires_at=? WHERE id=?');
                $stmt->execute([$title, $message, $priority, $actionLabel ?: null, $actionUrl ?: null, $finalPath !== '' ? $finalPath : null, $isPublished, $isPinned, $showPopup, $publishDate ?: date('Y-m-d'), $expiresAt ?: null, $id]);
                log_activity('announcement_updated', "ID {$id} | {$title}");
                flash('ok', 'Announcement updated.' . ($showPopup ? ' Pop-up is ON.' : ''));
            } else {
                $stmt = $pdo->prepare('INSERT INTO announcements (title, message, priority, action_label, action_url, attachment_path, is_published, is_pinned, show_popup, publish_date, expires_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$title, $message, $priority, $actionLabel ?: null, $actionUrl ?: null, $newUpload, $isPublished, $isPinned, $showPopup, $publishDate ?: date('Y-m-d'), $expiresAt ?: null]);
                log_activity('announcement_created', $title);
                flash('ok', 'Announcement saved and ' . ($isPublished ? 'published live!' : 'saved as draft.'));
            }
        } catch (Throwable $ex) {
            flash('err', 'Upload / save error: ' . $ex->getMessage());
        }
        redirect('admin/announcements.php');
    }

    if ($action === 'toggle_publish') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE announcements SET is_published = IF(is_published=1,0,1) WHERE id=?')->execute([$id]);
        log_activity('announcement_toggled', "ID {$id}");
        flash('ok', 'Publish status updated.');
        redirect('admin/announcements.php');
    }

    if ($action === 'toggle_popup') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE announcements SET show_popup = IF(show_popup=1,0,1) WHERE id=?')->execute([$id]);
        log_activity('announcement_popup_toggled', "ID {$id}");
        flash('ok', 'Pop-up status updated.');
        redirect('admin/announcements.php');
    }

    if ($action === 'toggle_pin') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE announcements SET is_pinned = IF(is_pinned=1,0,1) WHERE id=?')->execute([$id]);
        flash('ok', 'Pin status updated.');
        redirect('admin/announcements.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $cur = $pdo->prepare('SELECT attachment_path FROM announcements WHERE id=? LIMIT 1');
        $cur->execute([$id]);
        $oldPath = (string)($cur->fetchColumn() ?: '');
        if ($oldPath !== '') {
            $abs = dirname(__DIR__) . '/' . ltrim($oldPath, '/');
            if (is_file($abs)) { @unlink($abs); }
        }
        $pdo->prepare('DELETE FROM announcements WHERE id=?')->execute([$id]);
        log_activity('announcement_deleted', "ID {$id}");
        flash('ok', 'Announcement deleted.');
        redirect('admin/announcements.php');
    }
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id=? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch() ?: null;
}

$rows = $pdo->query('SELECT * FROM announcements ORDER BY is_pinned DESC, publish_date DESC, id DESC')->fetchAll();

require __DIR__ . '/includes/layout_start.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= $editItem ? 'Edit Announcement' : 'Post New Announcement' ?></h2>
    <?php if ($editItem): ?>
      <a href="<?= e(url('admin/announcements.php')) ?>" class="btn btn-outline btn-sm">Cancel Edit</a>
    <?php endif; ?>
  </div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">

      <div class="form-grid form-grid-2">
        <div class="field">
          <label>Announcement Title *</label>
          <input type="text" name="title" required value="<?= e($editItem['title'] ?? '') ?>" placeholder="e.g., Scholarship 2026-27 Last Date Extended">
        </div>
        <div class="field">
          <label>Priority Level</label>
          <select name="priority">
            <?php $curP = $editItem['priority'] ?? 'important'; ?>
            <option value="urgent" <?= $curP === 'urgent' ? 'selected' : '' ?>>Urgent (Red Live Pulse)</option>
            <option value="important" <?= $curP === 'important' ? 'selected' : '' ?>>Important (Gold Accent)</option>
            <option value="normal" <?= $curP === 'normal' ? 'selected' : '' ?>>Normal (Emerald / Info)</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label>Announcement Message *</label>
        <textarea name="message" required placeholder="Write the clear public announcement shown on the homepage..."><?= e($editItem['message'] ?? '') ?></textarea>
      </div>

      <!-- Attachment Photo + Pop-up Toggle Side-by-Side -->
      <div class="form-grid form-grid-2" style="background:#f8f9fb;border:1px solid #e2e8f0;border-radius:10px;padding:1rem;align-items:center;">
        <div class="field" style="margin:0;">
          <label>Attachment Photo (JPG/PNG/WEBP, max 8MB)</label>
          <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp">
          <?php if (!empty($editItem['attachment_path'])): ?>
            <div style="display:flex;align-items:center;gap:.65rem;margin-top:.55rem;">
              <img src="<?= e(url($editItem['attachment_path'])) ?>" alt="Current attachment" style="width:52px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;">
              <label style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:#9b2c2c;margin:0;cursor:pointer;">
                <input type="checkbox" name="remove_attachment" value="1"> Remove current photo
              </label>
            </div>
          <?php endif; ?>
        </div>

        <div style="background:#fff;border:1px solid #dbe3ee;border-left:4px solid #b88428;border-radius:8px;padding:.85rem 1rem;">
          <label style="display:flex;align-items:flex-start;gap:.6rem;cursor:pointer;margin:0;">
            <input type="checkbox" name="show_popup" value="1" <?= !empty($editItem['show_popup']) ? 'checked' : '' ?> style="margin-top:3px;width:17px;height:17px;">
            <span>
              <strong style="display:block;color:#0f294a;font-size:.9rem;">Show as Website Pop-up</strong>
              <span style="display:block;font-size:.76rem;color:#64748b;margin-top:2px;">When enabled, visitors see a professional modal pop-up immediately upon opening the website (once per session).</span>
            </span>
          </label>
        </div>
      </div>

      <div class="form-grid form-grid-2">
        <div class="field">
          <label>Button Label (Optional)</label>
          <input type="text" name="action_label" value="<?= e($editItem['action_label'] ?? '') ?>" placeholder="e.g., Apply Online / View Notice">
        </div>
        <div class="field">
          <label>Button URL (Optional)</label>
          <input type="text" name="action_url" value="<?= e($editItem['action_url'] ?? '') ?>" placeholder="e.g., transparency.php or https://forms.gle/...">
        </div>
      </div>

      <div class="form-grid form-grid-2">
        <div class="field">
          <label>Publish Date</label>
          <input type="date" name="publish_date" value="<?= e($editItem['publish_date'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="field">
          <label>Auto-Hide After Date (Optional)</label>
          <input type="date" name="expires_at" value="<?= e($editItem['expires_at'] ?? '') ?>">
        </div>
      </div>

      <div style="display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;padding:.25rem 0;">
        <label style="display:inline-flex;align-items:center;gap:.45rem;font-size:.86rem;font-weight:600;cursor:pointer;">
          <input type="checkbox" name="is_published" value="1" <?= (!isset($editItem['is_published']) || (int)$editItem['is_published'] === 1) ? 'checked' : '' ?>>
          Published (Visible on Homepage)
        </label>
        <label style="display:inline-flex;align-items:center;gap:.45rem;font-size:.86rem;font-weight:600;cursor:pointer;">
          <input type="checkbox" name="is_pinned" value="1" <?= !empty($editItem['is_pinned']) ? 'checked' : '' ?>>
          Pin to Top
        </label>
      </div>

      <div>
        <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Announcement' : 'Save & Publish Announcement' ?></button>
      </div>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>All Announcements (<?= count($rows) ?>)</h2>
    <a href="<?= e(url('index.php#announcements')) ?>" target="_blank" class="btn btn-outline btn-sm">Preview Live Section &#8599;</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Photo</th>
          <th>Title &amp; Message</th>
          <th>Priority</th>
          <th>Status / Pop-up</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:1.5rem;">No announcements created yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td style="width:68px;">
              <?php if (!empty($r['attachment_path'])): ?>
                <img src="<?= e(url($r['attachment_path'])) ?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #d1d5db;">
              <?php else: ?>
                <span style="font-size:.7rem;color:#94a3b8;">None</span>
              <?php endif; ?>
            </td>
            <td style="max-width:320px;">
              <strong><?= e($r['title']) ?></strong><?= !empty($r['is_pinned']) ? ' <span class="badge badge-navy">Pinned</span>' : '' ?>
              <div style="font-size:.78rem;color:var(--muted);margin-top:.2rem;"><?= e(mb_strimwidth($r['message'], 0, 110, '…')) ?></div>
              <div style="font-size:.7rem;color:#64748b;margin-top:.2rem;">Date: <?= e(date('d M Y', strtotime($r['publish_date']))) ?><?= !empty($r['expires_at']) ? ' · Exp: ' . e(date('d M Y', strtotime($r['expires_at']))) : '' ?></div>
            </td>
            <td>
              <span class="badge <?= $r['priority'] === 'urgent' ? 'badge-red' : ($r['priority'] === 'important' ? 'badge-brass' : 'badge-green') ?>">
                <?= e(ucfirst($r['priority'])) ?>
              </span>
            </td>
            <td>
              <div style="display:flex;flex-direction:column;gap:.3rem;align-items:flex-start;">
                <span class="badge <?= (int)$r['is_published'] === 1 ? 'badge-green' : 'badge-navy' ?>">
                  <?= (int)$r['is_published'] === 1 ? 'Live' : 'Draft' ?>
                </span>
                <?php if (!empty($r['show_popup'])): ?>
                  <span class="badge badge-brass">Pop-up ON</span>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <div style="display:flex;flex-wrap:wrap;gap:.35rem;">
                <a href="<?= e(url('admin/announcements.php?edit=' . (int)$r['id'])) ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="post" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_popup">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button type="submit" class="btn btn-outline btn-sm"><?= !empty($r['show_popup']) ? 'Pop-up Off' : 'Pop-up On' ?></button>
                </form>
                <form method="post" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_publish">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button type="submit" class="btn btn-outline btn-sm"><?= (int)$r['is_published'] === 1 ? 'Unpublish' : 'Publish' ?></button>
                </form>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this announcement?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
