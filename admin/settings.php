<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';
require_admin();

$pdo = db();
$tab = $_GET['tab'] ?? 'org';
if (!in_array($tab, ['org','pay','tax','social','sec'], true)) $tab = 'org';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'settings') {
        $allowedKeys = [
            'org_name','org_name_as','org_name_hi','tagline','tagline_as','short_name',
            'reg_number','reg_authority','darpan_id','est_date','address','working_area',
            'phone','whatsapp','email','website_url',
            'upi_id','upi_name','bank_name','bank_branch','bank_account_no','bank_ifsc',
            'sec_80g_status','sec_80g_number','sec_12a_number','pan_number',
            'social_facebook','social_instagram','social_youtube','social_twitter',
            'meta_description','footer_note',
        ];
        $upsert = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($allowedKeys as $k) {
            if (array_key_exists($k, $_POST)) {
                $upsert->execute([$k, trim((string)$_POST[$k])]);
            }
        }
        try {
            $qr = handle_upload($_FILES['qr_image'] ?? [], 'branding', ['jpg','jpeg','png','webp']);
            if ($qr) {
                $upsert->execute(['qr_image', $qr]);
            }
        } catch (Throwable $ex) {
            flash('err', $ex->getMessage());
            redirect('admin/settings.php?tab=' . $tab);
        }
        settings_all(true);
        log_activity('settings_updated', 'Tab: ' . $tab);
        flash('ok', 'Settings saved successfully.');
        redirect('admin/settings.php?tab=' . $tab);
    }

    if ($action === 'password') {
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');
        if (strlen($newPass) < 6) {
            flash('err', 'Password must be at least 6 characters.');
        } elseif ($newPass !== $confirm) {
            flash('err', 'Passwords do not match.');
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([$hash, (int)$_SESSION['admin_id']]);
            log_activity('password_changed', 'Admin ID ' . $_SESSION['admin_id']);
            flash('ok', 'Admin password updated.');
        }
        redirect('admin/settings.php?tab=sec');
    }
}

$pageTitle = 'Settings';
require __DIR__ . '/includes/layout_start.php';
?>

<div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1rem;">
  <?php foreach (['org'=>'Organization','pay'=>'Payments & UPI','tax'=>'Tax & Compliance','social'=>'Social & SEO','sec'=>'Password'] as $k => $lbl): ?>
    <a href="?tab=<?= $k ?>" class="btn <?= $tab === $k ? 'btn-primary' : 'btn-outline' ?> btn-sm"><?= e($lbl) ?></a>
  <?php endforeach; ?>
</div>

<?php if ($tab === 'sec'): ?>
  <div class="panel" style="max-width:480px;">
    <div class="panel-head"><h2>Change Admin Password</h2></div>
    <form method="post" class="form-grid">
      <?= csrf_field() ?><input type="hidden" name="action" value="password">
      <div class="field"><label>New Password (min 6 chars)</label><input type="password" name="new_password" required minlength="6"></div>
      <div class="field"><label>Confirm New Password</label><input type="password" name="confirm_password" required minlength="6"></div>
      <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
  </div>
<?php else: ?>
  <div class="panel">
    <div class="panel-head"><h2>Update <?= e(ucfirst($tab)) ?> Settings</h2></div>
    <form method="post" enctype="multipart/form-data" class="form-grid form-grid-2">
      <?= csrf_field() ?><input type="hidden" name="action" value="settings">

      <?php if ($tab === 'org'): ?>
        <div class="field"><label>Organization Name</label><input name="org_name" value="<?= e(setting('org_name')) ?>"></div>
        <div class="field"><label>Short Name</label><input name="short_name" value="<?= e(setting('short_name')) ?>"></div>
        <div class="field"><label>Name (Assamese)</label><input name="org_name_as" value="<?= e(setting('org_name_as')) ?>"></div>
        <div class="field"><label>Name (Hindi)</label><input name="org_name_hi" value="<?= e(setting('org_name_hi')) ?>"></div>
        <div class="field"><label>Tagline</label><input name="tagline" value="<?= e(setting('tagline')) ?>"></div>
        <div class="field"><label>Established Year</label><input name="est_date" value="<?= e(setting('est_date')) ?>"></div>
        <div class="field"><label>Phone</label><input name="phone" value="<?= e(setting('phone')) ?>"></div>
        <div class="field"><label>WhatsApp (digits only, with 91)</label><input name="whatsapp" value="<?= e(setting('whatsapp')) ?>"></div>
        <div class="field"><label>Email</label><input name="email" value="<?= e(setting('email')) ?>"></div>
        <div class="field"><label>Website URL</label><input name="website_url" value="<?= e(setting('website_url')) ?>"></div>
        <div class="field" style="grid-column:1/-1;"><label>Address</label><textarea name="address"><?= e(setting('address')) ?></textarea></div>
      <?php elseif ($tab === 'pay'): ?>
        <div class="field"><label>UPI ID / VPA</label><input name="upi_id" value="<?= e(setting('upi_id')) ?>"></div>
        <div class="field"><label>UPI Display Name</label><input name="upi_name" value="<?= e(setting('upi_name')) ?>"></div>
        <div class="field"><label>Bank Name</label><input name="bank_name" value="<?= e(setting('bank_name')) ?>"></div>
        <div class="field"><label>Bank Branch</label><input name="bank_branch" value="<?= e(setting('bank_branch')) ?>"></div>
        <div class="field"><label>Account Number</label><input name="bank_account_no" value="<?= e(setting('bank_account_no')) ?>"></div>
        <div class="field"><label>IFSC Code</label><input name="bank_ifsc" value="<?= e(setting('bank_ifsc')) ?>"></div>
        <div class="field" style="grid-column:1/-1;"><label>Upload Official QR Image (optional)</label><input type="file" name="qr_image" accept=".jpg,.jpeg,.png,.webp"></div>
      <?php elseif ($tab === 'tax'): ?>
        <div class="field"><label>Registration Number</label><input name="reg_number" value="<?= e(setting('reg_number')) ?>"></div>
        <div class="field"><label>Act / Authority</label><input name="reg_authority" value="<?= e(setting('reg_authority')) ?>"></div>
        <div class="field"><label>NGO Darpan ID</label><input name="darpan_id" value="<?= e(setting('darpan_id')) ?>"></div>
        <div class="field"><label>PAN Number</label><input name="pan_number" value="<?= e(setting('pan_number')) ?>"></div>
        <div class="field"><label>80G Number / Status</label><input name="sec_80g_number" value="<?= e(setting('sec_80g_number')) ?>"></div>
        <div class="field"><label>12A Number</label><input name="sec_12a_number" value="<?= e(setting('sec_12a_number')) ?>"></div>
        <div class="field" style="grid-column:1/-1;"><label>Receipt Footer Note</label><textarea name="footer_note"><?= e(setting('footer_note')) ?></textarea></div>
      <?php elseif ($tab === 'social'): ?>
        <div class="field"><label>Facebook URL</label><input name="social_facebook" value="<?= e(setting('social_facebook')) ?>"></div>
        <div class="field"><label>Instagram URL</label><input name="social_instagram" value="<?= e(setting('social_instagram')) ?>"></div>
        <div class="field"><label>YouTube URL</label><input name="social_youtube" value="<?= e(setting('social_youtube')) ?>"></div>
        <div class="field"><label>Twitter / X URL</label><input name="social_twitter" value="<?= e(setting('social_twitter')) ?>"></div>
        <div class="field" style="grid-column:1/-1;"><label>SEO Meta Description</label><textarea name="meta_description"><?= e(setting('meta_description')) ?></textarea></div>
      <?php endif; ?>

      <div style="grid-column:1/-1;"><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
