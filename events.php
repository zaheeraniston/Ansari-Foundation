<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Events & Drives';

$status = $_GET['status'] ?? 'all';
if (!in_array($status, ['all', 'upcoming', 'completed'], true)) {
    $status = 'all';
}

$pdo = db();
if ($status === 'all') {
    $events = $pdo->query("SELECT * FROM events ORDER BY FIELD(status,'upcoming','completed','cancelled'), event_date DESC")->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE status = ? ORDER BY event_date DESC');
    $stmt->execute([$status]);
    $events = $stmt->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">Program Calendar</span>
    <h1>Events &amp; Relief Drives</h1>
    <p>Compact schedule of field programs, scholarship ceremonies, health camps, and outreach drives across Assam.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container" style="max-width:980px;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
      <div class="pill-group">
        <?php foreach (['all' => 'All Events', 'upcoming' => 'Upcoming', 'completed' => 'Completed'] as $k => $lbl): ?>
          <a href="<?= e(url('events.php?status=' . $k)) ?>" class="pill <?= $status === $k ? 'active' : '' ?>"><?= e($lbl) ?></a>
        <?php endforeach; ?>
      </div>
      <span style="font-size:0.8rem;color:var(--muted);font-weight:600;"><?= count($events) ?> event<?= count($events) === 1 ? '' : 's' ?></span>
    </div>

    <div style="display:flex;flex-direction:column;gap:0.95rem;">
      <?php foreach ($events as $ev): ?>
        <article class="event-ticket <?= empty($ev['image']) ? 'no-img' : '' ?>">
          <div class="event-ticket-date">
            <span class="m"><?= e(date('M', strtotime($ev['event_date']))) ?></span>
            <span class="d"><?= e(date('d', strtotime($ev['event_date']))) ?></span>
            <span class="y"><?= e(date('Y', strtotime($ev['event_date']))) ?></span>
          </div>
          <?php if (!empty($ev['image'])): ?>
            <div class="event-ticket-thumb"><img src="<?= e(url($ev['image'])) ?>" alt="<?= e($ev['title']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="event-ticket-body">
            <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap;margin-bottom:.15rem;">
              <span class="card-kicker" style="margin:0;font-size:.64rem;"><?= e($ev['category']) ?> &middot; <?= e($ev['district']) ?></span>
              <span class="badge <?= $ev['status'] === 'upcoming' ? 'badge-green' : 'badge-navy' ?>" style="font-size:.62rem;"><?= e($ev['status']) ?></span>
            </div>
            <h3><?= e($ev['title']) ?></h3>
            <p><?= e($ev['venue']) ?><?= !empty($ev['event_time']) ? ' · ' . e($ev['event_time']) : '' ?> &mdash; <?= e($ev['description']) ?></p>
          </div>
          <div class="event-ticket-action">
            <a href="<?= e(url($ev['status'] === 'upcoming' ? 'join.php?tab=volunteer' : 'gallery.php')) ?>" class="btn btn-outline btn-sm">
              <?= $ev['status'] === 'upcoming' ? 'Join Drive' : 'Photos' ?> &rarr;
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
