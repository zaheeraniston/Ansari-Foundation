<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$pageTitle = 'Join Us — Membership & Volunteer';
$activeTab = ($_GET['tab'] ?? '') === 'volunteer' ? 'volunteer' : 'member';
$successCode = '';
$successType = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $formType = ($_POST['form_type'] ?? '') === 'volunteer' ? 'volunteer' : 'member';
    $activeTab = $formType;

    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $district = trim((string)($_POST['district'] ?? 'Bongaigaon'));
    $state = trim((string)($_POST['state'] ?? 'Assam'));

    if ($fullName === '' || $phone === '') {
        $error = 'Full name and phone number are required.';
    } else {
        try {
            if ($formType === 'member') {
                $mType = $_POST['membership_type'] ?? 'General Member';
                if (!in_array($mType, ['General Member', 'Active Member', 'Life Member', 'Patron'], true)) {
                    $mType = 'General Member';
                }
                $address = trim((string)($_POST['address'] ?? ''));
                $photo = handle_upload($_FILES['photo'] ?? [], 'members', ['jpg', 'jpeg', 'png', 'webp']);
                $code = next_code('members', 'member_code', 'AFA-M');

                $stmt = db()->prepare('INSERT INTO members (member_code, full_name, email, phone, district, state, membership_type, address, photo, status) VALUES (?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$code, $fullName, $email ?: null, $phone, $district, $state, $mType, $address ?: null, $photo, 'pending']);
                log_activity('member_applied', "{$code} | {$fullName}");
                $successCode = $code;
                $successType = 'Membership';
            } else {
                $skills = trim((string)($_POST['skills'] ?? ''));
                $availability = trim((string)($_POST['availability'] ?? 'Weekends'));
                $motivation = trim((string)($_POST['motivation'] ?? ''));
                $code = next_code('volunteers', 'ref_code', 'AFA-V');

                $stmt = db()->prepare('INSERT INTO volunteers (ref_code, full_name, email, phone, district, state, skills, availability, motivation, status) VALUES (?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$code, $fullName, $email ?: null, $phone, $district, $state, $skills ?: null, $availability, $motivation ?: null, 'pending']);
                log_activity('volunteer_applied', "{$code} | {$fullName}");
                $successCode = $code;
                $successType = 'Volunteer';
            }
        } catch (Throwable $ex) {
            $error = $ex->getMessage();
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Get Involved</span>
    <h1>Join Ansari Foundation Assam</h1>
    <p>Apply for official foundation membership or register as a grassroots volunteer across Assam.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <?php if ($successCode !== ''): ?>
      <div class="alert alert-ok">
        <strong><?= e($successType) ?> Application Received!</strong> Your reference code is
        <strong style="font-family:monospace;"><?= e($successCode) ?></strong>.
        Save this code to check verification status on our <a href="<?= e(url('verify.php?q=' . urlencode($successCode))) ?>" style="text-decoration:underline;font-weight:700;">Verify Portal</a>.
      </div>
    <?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>

    <div class="split-aside-grid">
      <div class="aside-dark-card">
        <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.12);border-color:rgba(237,208,140,0.3);">Why Join Us</span>
        <h2 style="font-size:1.55rem;margin-bottom:.75rem;">Serve Assam With Purpose</h2>
        <p style="font-size:.92rem;line-height:1.7;">Become part of a registered civic movement working in education, relief, healthcare, and youth empowerment across Bongaigaon, Sivasagar, Golaghat, and beyond.</p>
        <ul>
          <li>Official verifiable Member ID (<strong>AFA-M-...</strong>)</li>
          <li>Participate in flood relief &amp; school kit drives</li>
          <li>Volunteer recognition &amp; certificates</li>
          <li>Direct updates from foundation leadership</li>
        </ul>
      </div>

      <div class="card">
        <div class="card-body" data-tabs style="padding:1.75rem;">
          <div class="tabs">
            <button type="button" class="tab-btn <?= $activeTab === 'member' ? 'active' : '' ?>" data-tab-target="member">Become a Member</button>
            <button type="button" class="tab-btn <?= $activeTab === 'volunteer' ? 'active' : '' ?>" data-tab-target="volunteer">Join as Volunteer</button>
          </div>

          <!-- Member Form -->
          <div class="tab-panel <?= $activeTab === 'member' ? 'active' : '' ?>" data-tab-panel="member">
            <form method="post" enctype="multipart/form-data" class="form-grid">
              <?= csrf_field() ?>
              <input type="hidden" name="form_type" value="member">
              <div class="form-grid form-grid-2">
                <div class="field"><label>Full Name *</label><input type="text" name="full_name" required></div>
                <div class="field"><label>Phone / WhatsApp *</label><input type="tel" name="phone" required></div>
              </div>
              <div class="form-grid form-grid-2">
                <div class="field"><label>Email</label><input type="email" name="email"></div>
                <div class="field">
                  <label>Membership Type</label>
                  <select name="membership_type">
                    <option>General Member</option>
                    <option>Active Member</option>
                    <option>Life Member</option>
                    <option>Patron</option>
                  </select>
                </div>
              </div>
              <div class="form-grid form-grid-2">
                <div class="field"><label>District</label><input type="text" name="district" value="Bongaigaon"></div>
                <div class="field"><label>State</label><input type="text" name="state" value="Assam"></div>
              </div>
              <div class="field"><label>Full Address</label><input type="text" name="address"></div>
              <div class="field"><label>Passport Photo (JPG/PNG, max 8MB)</label><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"></div>
              <button type="submit" class="btn btn-gold">Submit Membership Application &rarr;</button>
            </form>
          </div>

          <!-- Volunteer Form -->
          <div class="tab-panel <?= $activeTab === 'volunteer' ? 'active' : '' ?>" data-tab-panel="volunteer">
            <form method="post" class="form-grid">
              <?= csrf_field() ?>
              <input type="hidden" name="form_type" value="volunteer">
              <div class="form-grid form-grid-2">
                <div class="field"><label>Full Name *</label><input type="text" name="full_name" required></div>
                <div class="field"><label>Phone / WhatsApp *</label><input type="tel" name="phone" required></div>
              </div>
              <div class="form-grid form-grid-2">
                <div class="field"><label>Email</label><input type="email" name="email"></div>
                <div class="field">
                  <label>Availability</label>
                  <select name="availability">
                    <option>Weekends</option>
                    <option>Weekdays</option>
                    <option>Flexible / Events Only</option>
                    <option>Emergency Relief</option>
                  </select>
                </div>
              </div>
              <div class="form-grid form-grid-2">
                <div class="field"><label>District</label><input type="text" name="district" value="Bongaigaon"></div>
                <div class="field"><label>State</label><input type="text" name="state" value="Assam"></div>
              </div>
              <div class="field"><label>Skills &amp; Interests</label><input type="text" name="skills" placeholder="e.g., Teaching, Medical Aid, Relief Logistics"></div>
              <div class="field"><label>Why do you want to volunteer?</label><textarea name="motivation"></textarea></div>
              <button type="submit" class="btn btn-forest">Submit Volunteer Registration &rarr;</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
