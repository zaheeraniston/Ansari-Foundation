<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Markaz Ideal Academy — Admission Open 2027';
$pageDesc = 'Markaz Ideal Academy by Ansari Foundation Assam — An English Medium Day Cum Residential Islamic Value Based School in Betbari Gaon, Barbala, Howly, Barpeta, Assam. Admission Open for 2027.';

$schoolPhone = '9678565440';
$schoolEmail = 'markazidealacademy@gmail.com';
$schoolWa = 'https://wa.me/919678565440?text=' . rawurlencode('Assalamu Alaikum, I would like to inquire about Admission 2027 at Markaz Ideal Academy.');
$bannerPath = 'uploads/school/markaz-ideal-academy.png';

require __DIR__ . '/includes/header.php';
?>

<!-- HERO BANNER -->
<section class="page-banner mia-hero">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.65rem;margin-bottom:.85rem;">
      <span class="mia-admission-pill">Admission Open for 2027</span>
      <span class="eyebrow" style="margin:0;">ESTD. 2026 &middot; Under Ansari Foundation Assam</span>
    </div>
    <h1>Markaz Ideal Academy</h1>
    <p style="font-size:1.05rem;font-weight:500;color:#f3d997;margin-bottom:.4rem;">An English Medium Day Cum Residential Islamic Value Based School</p>
    <p>&ldquo;Education for Every Child, Hope for Every Family.&rdquo; &mdash; Betbari Gaon, Barbala, P.S. Howly, Distt. Barpeta, Assam &mdash; 781316</p>
    <div class="mia-hero-cta">
      <a href="<?= e($schoolWa) ?>" target="_blank" rel="noopener" class="btn btn-gold">Admission Inquiry (WhatsApp)</a>
      <a href="tel:+91<?= e($schoolPhone) ?>" class="btn btn-forest">Call +91 <?= e($schoolPhone) ?></a>
      <a href="mailto:<?= e($schoolEmail) ?>" class="btn btn-outline-light">Email School</a>
    </div>
  </div>
</section>

<!-- OFFICIAL BANNER SHOWCASE -->
<section class="section section-ivory" style="padding:2.5rem 0 2rem;">
  <div class="container">
    <div class="mia-banner-frame">
      <a href="<?= e(url($bannerPath)) ?>" data-lightbox="<?= e(url($bannerPath)) ?>" data-caption="Markaz Ideal Academy — Admission Open for 2027 (Ansari Foundation Assam)">
        <img src="<?= e(url($bannerPath)) ?>" alt="Markaz Ideal Academy — Admission Open for 2027">
      </a>
    </div>
    <p style="text-align:center;font-size:0.8rem;color:var(--muted);margin:0.65rem 0 0;">Tap the banner above to view in full screen.</p>
  </div>
</section>

<!-- MISSION & OBJECTIVE -->
<section class="section section-white">
  <div class="container">
    <div class="about-story-grid">
      <div>
        <span class="eyebrow">Our Objective &amp; Vision</span>
        <h2 style="font-size:clamp(1.5rem,2.6vw,2rem);margin-bottom:1rem;">Educated Society, Developed Assam, Stronger India</h2>
        <p style="font-size:0.96rem;line-height:1.78;color:#374151;margin-bottom:1rem;">
          Our objective is to provide quality education to every child, regardless of financial background, and prepare future generations with modern knowledge, science, technology, AI, robotics, innovation, and entrepreneurship.
        </p>
        <p style="font-size:0.96rem;line-height:1.78;color:#374151;margin-bottom:1.25rem;">
          We aim to inspire students to dream big, pursue world-class higher education, become scientists, researchers, educators, and successful entrepreneurs, and emerge as confident, skilled, and self-reliant global citizens.
        </p>
        <div class="founder-quote-box" style="margin-bottom:0;">
          <p class="founder-quote-en" style="margin-bottom:.35rem;font-weight:600;color:#0f2744;">&ldquo;Education for Every Child, Hope for Every Family.&rdquo;</p>
          <span class="founder-quote-by">Markaz Ideal Academy &middot; &ldquo;The best way to learn, is to teach.&rdquo;</span>
        </div>
      </div>

      <div class="aside-dark-card">
        <span class="eyebrow">Campus &amp; Admission 2027</span>
        <h3 style="font-size:1.3rem;margin-bottom:1rem;">School Information</h3>
        <div class="mia-info-list">
          <div>
            <span class="mia-info-lbl">Institution Type</span>
            <strong>English Medium &middot; Day Cum Residential</strong>
          </div>
          <div>
            <span class="mia-info-lbl">Core Approach</span>
            <strong>Islamic Value Based Modern School</strong>
          </div>
          <div>
            <span class="mia-info-lbl">Established</span>
            <strong>2026 (Under Ansari Foundation Assam)</strong>
          </div>
          <div>
            <span class="mia-info-lbl">Campus Address</span>
            <strong>Vill: Betbari Gaon, P.O.: Barbala,<br>P.S.: Howly, Distt.: Barpeta, Assam, India — PIN: 781316</strong>
          </div>
          <div>
            <span class="mia-info-lbl">Admission Helpline</span>
            <strong><a href="tel:+91<?= e($schoolPhone) ?>">+91 <?= e($schoolPhone) ?></a></strong>
          </div>
          <div>
            <span class="mia-info-lbl">Official Email</span>
            <strong style="word-break:break-word;"><a href="mailto:<?= e($schoolEmail) ?>"><?= e($schoolEmail) ?></a></strong>
          </div>
        </div>
        <a href="<?= e($schoolWa) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-block" style="margin-top:1.25rem;">Apply / Inquire on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<!-- 6 FUTURE-READY PILLARS -->
<section class="section section-stone">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why Markaz Ideal Academy</span>
      <h2>Preparing Future-Ready Global Citizens</h2>
      <p>Combining timeless moral values with cutting-edge modern education for every deserving child.</p>
    </div>

    <div class="mia-pillars-grid">
      <article class="mia-pillar">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6"/><path d="M10 9V3h4v6l5 8a2 2 0 0 1-1.7 3H6.7A2 2 0 0 1 5 17l5-8z"/></svg>
        </div>
        <h3>Science &amp; Technology</h3>
        <p>Strong academic foundations in core sciences, mathematics, and modern digital literacy.</p>
      </article>

      <article class="mia-pillar gold">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>
        </div>
        <h3>AI &amp; Robotics</h3>
        <p>Early exposure to artificial intelligence, robotics, logical thinking, and future skills.</p>
      </article>

      <article class="mia-pillar green">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
        </div>
        <h3>Innovation &amp; Entrepreneurship</h3>
        <p>Encouraging creativity, problem-solving, leadership, and self-reliant entrepreneurial mindsets.</p>
      </article>

      <article class="mia-pillar">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <h3>Islamic Value-Based</h3>
        <p>Character building rooted in ethics, discipline, compassion, respect, and service to humanity.</p>
      </article>

      <article class="mia-pillar green">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
        </div>
        <h3>Day Cum Residential</h3>
        <p>Safe, structured, and supportive English-medium environment for both day scholars and hostellers.</p>
      </article>

      <article class="mia-pillar gold">
        <div class="mia-pillar-ico" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <h3>Global Higher Education</h3>
        <p>Mentoring students to become scientists, researchers, educators, and confident global citizens.</p>
      </article>
    </div>

    <div class="cta-strip-navy" style="margin-top:2.5rem;">
      <div>
        <h3>Admissions Open for Academic Session 2027</h3>
        <p>Call <strong>+91 <?= e($schoolPhone) ?></strong> or visit Betbari Gaon, Barbala, Howly, Barpeta, Assam — 781316.</p>
      </div>
      <div style="display:flex;gap:.65rem;flex-wrap:wrap;">
        <a href="<?= e($schoolWa) ?>" target="_blank" rel="noopener" class="btn btn-gold">WhatsApp Inquiry</a>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-light">Contact Foundation</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
