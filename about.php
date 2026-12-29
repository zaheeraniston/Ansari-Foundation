<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'About Us';
$team = db()->query("SELECT * FROM team_members WHERE status='active' ORDER BY display_order ASC, id ASC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow" style="color:var(--brass-light);">About the Foundation</span>
    <h1>Building a Brighter Future for Assam</h1>
    <p><?= e(setting('tagline')) ?> &mdash; Registered under <?= e(setting('reg_authority')) ?> (Reg. No: <?= e(setting('reg_number')) ?>)</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div class="about-story-grid">
      <div>
        <span class="eyebrow">Our Story &amp; Origin</span>
        <h2 style="font-size:clamp(1.65rem,3vw,2.3rem);margin-bottom:1rem;">Hope, Education &amp; Community Service</h2>
        <p style="color:var(--ink-body);line-height:1.78;">Founded in <?= e(setting('est_date', '2025')) ?> by <strong>Hafiz Adv. Elias Hossen Ansari</strong>, undergoing Barrister Training at The Honorable Society of Lincoln&rsquo;s Inn in London, Ansari Foundation Assam was established with a profound vision to uplift society through education, humanity, awareness, and sustainable development.</p>
        <p style="color:var(--ink-body);line-height:1.78;">Headquartered in Bongaigaon district, our foundation works across education, health and sanitation, sports and youth development, environmental protection, rural development, and social welfare. Every program is run with full legal compliance and public accountability.</p>

        <div class="founder-quote-box" style="margin-top:1.5rem;">
          <span class="founder-quote-mark" aria-hidden="true">&ldquo;</span>
          <p class="founder-quote-as">&ldquo;<?= e(setting('tagline_as')) ?>&rdquo;</p>
          <p class="founder-quote-en" style="margin-bottom:0;">&ldquo;True change begins when we invest in people. Education, compassion, and opportunity are the foundations upon which we can build a better world for every community in Assam.&rdquo;</p>
        </div>
      </div>

      <div class="pillar-stack">
        <div class="pillar-card">
          <span class="card-kicker">Our Vision</span>
          <p class="card-text" style="margin:0;">To create an empowered, educated, and self-sustaining society in Assam where every individual has access to quality education, healthcare, clean water, and opportunities for growth.</p>
        </div>
        <div class="pillar-card forest">
          <span class="card-kicker">Our Mission</span>
          <p class="card-text" style="margin:0;">To empower underserved communities in Assam through comprehensive programs in education, health, environmental protection, and social welfare driven by transparency and local participation.</p>
        </div>
        <div class="pillar-card navy">
          <span class="card-kicker">Official Credentials</span>
          <p style="font-size:.86rem;margin:0;line-height:1.75;">
            <strong>Act:</strong> <?= e(setting('reg_authority')) ?><br>
            <strong>Reg. No:</strong> <?= e(setting('reg_number')) ?><br>
            <strong>Office:</strong> <?= e(setting('address')) ?>
          </p>
        </div>
      </div>
    </div>

    <!-- 4 Core Focus Areas -->
    <div class="focus-pillars">
      <div class="focus-box">
        <h4>Education &amp; Literacy</h4>
        <p>Scholarships, school bags, library support, and youth mentorship across rural Assam.</p>
      </div>
      <div class="focus-box green">
        <h4>Health &amp; Sanitation</h4>
        <p>Free health camps, blood donation drives, and clean drinking water awareness.</p>
      </div>
      <div class="focus-box gold">
        <h4>Flood &amp; Disaster Relief</h4>
        <p>Emergency ration packets, clothing, and direct grants to flood-affected families.</p>
      </div>
      <div class="focus-box">
        <h4>Environment &amp; Youth</h4>
        <p>Tree plantation drives, rural sports tournaments, and community empowerment.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-stone">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Leadership</span>
      <h2>Team &amp; Committee</h2>
    </div>
    <div style="display:flex;flex-direction:column;gap:1.25rem;margin-bottom:2.5rem;">
      <?php foreach ($team as $m): ?>
        <article class="team-card-v2">
          <?php if (!empty($m['photo'])): ?>
            <div class="team-media"><img src="<?= e(url($m['photo'])) ?>" alt="<?= e($m['name']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="card-body" style="padding:1.65rem;justify-content:center;">
            <span class="card-kicker"><?= e($m['category']) ?><?= !empty($m['district']) ? ' · ' . e($m['district']) : '' ?></span>
            <h3 class="card-title" style="font-size:1.45rem;margin-bottom:.25rem;"><?= e($m['name']) ?></h3>
            <p style="font-size:.88rem;font-weight:700;color:var(--brass-dark);margin:0 0 .75rem;"><?= e($m['role']) ?></p>
            <?php if (!empty($m['bio'])): ?><p class="card-text" style="margin:0;line-height:1.72;"><?= e($m['bio']) ?></p><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-strip-navy">
      <div>
        <h3>Stand With Assam&rsquo;s Communities</h3>
        <p>Join as a volunteer or support our education and flood relief initiatives.</p>
      </div>
      <div style="display:flex;gap:.65rem;flex-wrap:wrap;">
        <a href="<?= e(url('donate.php')) ?>" class="btn btn-gold">Donate Now</a>
        <a href="<?= e(url('join.php?tab=volunteer')) ?>" class="btn btn-outline-light">Become Volunteer</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
