<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Contact Us';

$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || $subject === '' || $message === '') {
        $error = 'Please fill in your name, subject, and message.';
    } else {
        $stmt = db()->prepare('INSERT INTO inquiries (name, email, phone, subject, message, status) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$name, $email ?: null, $phone ?: null, $subject, $message, 'new']);
        log_activity('inquiry_received', "{$name} | {$subject}");
        $sent = true;
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Get In Touch</span>
    <h1>Contact Ansari Foundation Assam</h1>
    <p>Reach out for scholarship verification, relief coordination, volunteer inquiries, or donations.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div class="split-aside-grid">
      <div class="aside-dark-card">
        <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.12);border-color:rgba(237,208,140,0.3);">Foundation Helpline</span>
        <h2 style="font-size:1.5rem;margin-bottom:1.15rem;">Reach Our Office</h2>

        <div style="margin-bottom:1.15rem;padding-bottom:1rem;border-bottom:1px solid rgba(255,255,255,0.14);">
          <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--brass-light);font-weight:700;margin-bottom:.25rem;">Registered Office</div>
          <p style="margin:0;font-size:.9rem;line-height:1.65;"><?= e(setting('address')) ?></p>
        </div>

        <div style="margin-bottom:1.15rem;padding-bottom:1rem;border-bottom:1px solid rgba(255,255,255,0.14);">
          <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--brass-light);font-weight:700;margin-bottom:.25rem;">Phone</div>
          <p style="margin:0;"><a href="tel:<?= e(setting('phone')) ?>" style="font-size:1.05rem;font-weight:700;color:#fff;"><?= e(setting('phone')) ?></a></p>
        </div>

        <div style="margin-bottom:1.35rem;">
          <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:var(--brass-light);font-weight:700;margin-bottom:.25rem;">Email</div>
          <p style="margin:0;font-size:.88rem;word-break:break-word;"><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
        </div>

        <a href="<?= e(whatsapp_general_url('Hello Ansari Foundation Assam, I would like to connect with your team.')) ?>" target="_blank" rel="noopener" class="btn btn-forest btn-block">Chat on WhatsApp &rarr;</a>
      </div>

      <div class="card">
        <div class="card-body" style="padding:1.85rem;">
          <span class="eyebrow" style="margin-bottom:.5rem;">Direct Message</span>
          <h2 style="font-size:1.45rem;margin-bottom:1.15rem;">Send an Inquiry</h2>
          <?php if ($sent): ?>
            <div class="alert alert-ok">Thank you for contacting us! Your inquiry has been received and our team will respond shortly.</div>
          <?php endif; ?>
          <?php if ($error !== ''): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>

          <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-grid form-grid-2">
              <div class="field"><label>Full Name *</label><input type="text" name="name" required></div>
              <div class="field"><label>Phone</label><input type="tel" name="phone"></div>
            </div>
            <div class="form-grid form-grid-2">
              <div class="field"><label>Email</label><input type="email" name="email"></div>
              <div class="field"><label>Subject *</label><input type="text" name="subject" required></div>
            </div>
            <div class="field"><label>Message *</label><textarea name="message" required></textarea></div>
            <button type="submit" class="btn btn-gold">Send Message &rarr;</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
