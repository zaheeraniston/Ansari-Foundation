<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/lang.php';

$pageTitle = 'Home';
$pdo = db();

$totalRaised = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM donations WHERE payment_status='verified'")->fetchColumn();
$campaignCount = (int)$pdo->query("SELECT COUNT(*) FROM campaigns")->fetchColumn();
$memberCount = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status='verified'")->fetchColumn();
$beneficiaryTotal = (int)$pdo->query("SELECT COALESCE(SUM(beneficiaries),0) FROM campaigns")->fetchColumn();

$featuredCampaigns = $pdo->query("SELECT * FROM campaigns ORDER BY featured DESC, id DESC LIMIT 3")->fetchAll();
$galleryStrip = $pdo->query("SELECT * FROM gallery_items WHERE media_type='photo' ORDER BY featured DESC, id DESC LIMIT 6")->fetchAll();
$recentNews = $pdo->query("SELECT * FROM news_posts WHERE status='published' ORDER BY published_at DESC, id DESC LIMIT 3")->fetchAll();
$nextEvents = $pdo->query("SELECT * FROM events ORDER BY FIELD(status,'upcoming','completed','cancelled'), event_date DESC LIMIT 3")->fetchAll();
$announcements = [];
try {
    $announcements = $pdo->query("SELECT * FROM announcements WHERE is_published = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) ORDER BY is_pinned DESC, FIELD(priority,'urgent','important','normal'), publish_date DESC, id DESC LIMIT 5")->fetchAll();
} catch (Throwable $e) {
    $announcements = [];
}

require __DIR__ . '/includes/header.php';
?>

<!-- 1. CENTERED GRAND MASTHEAD HERO + PANORAMIC PHOTO RIBBON -->
<section class="hero-v2">
  <div class="container">
    <div class="masthead-center">
      <div class="masthead-crest">
        <div class="masthead-logo-wrap">
          <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
        </div>
      </div>
      <p class="masthead-kicker"><?= e(setting('org_name', 'Ansari Foundation Assam')) ?> &middot; <?= e(setting('tagline', 'EDUCATION • ENDURANCE • EXPOSURE')) ?></p>
      <h1>Standing with Assam&rsquo;s communities through <em>education, relief,</em> and dignity.</h1>
      <p class="masthead-sub"><?= e(setting('meta_description')) ?></p>
      <div class="masthead-cta">
        <a href="<?= e(url('donate.php')) ?>" class="btn btn-gold"><?= e(t('support_work')) ?></a>
        <a href="#scholarship" class="btn btn-forest">Scholarship 2026–27</a>
        <a href="<?= e(url('join.php?tab=volunteer')) ?>" class="btn btn-outline-light"><?= e(t('become_volunteer')) ?> &rarr;</a>
      </div>
      <div class="masthead-meta">
        <a href="tel:<?= e(setting('phone')) ?>"><?= e(setting('phone')) ?></a>
        <span>Kokila Nayapara, Bongaigaon, Assam &mdash; 783392</span>
        <span>Reg. <?= e(setting('reg_number')) ?></span>
      </div>
    </div>

    <div class="hero-ribbon">
      <div class="hero-ribbon-item">
        <img src="<?= e(url('uploads/gallery/press-conference-media.jpg')) ?>" alt="Press conference by Ansari Foundation Assam">
        <span class="hero-ribbon-cap">Press Briefing &middot; Sivasagar</span>
      </div>
      <div class="hero-ribbon-item">
        <img src="<?= e(url('uploads/gallery/scholarship-japi-ceremony.jpg')) ?>" alt="Scholarship and Assamese Japi felicitation">
        <span class="hero-ribbon-cap">Japi Felicitation</span>
      </div>
      <div class="hero-ribbon-item">
        <img src="<?= e(url('uploads/gallery/village-night-distribution.jpg')) ?>" alt="Village relief and school bag distribution">
        <span class="hero-ribbon-cap">Village Outreach</span>
      </div>
    </div>
  </div>
</section>

<!-- 2. FULL-BLEED ARCHITECTURAL METRIC BAND -->
<section class="metric-band" aria-label="Foundation impact statistics">
  <div class="container">
    <div class="metric-band-grid">
      <div class="metric-cell">
        <div class="metric-num"><?= $beneficiaryTotal > 0 ? number_format($beneficiaryTotal) . '+' : '5,000+' ?></div>
        <div class="metric-lbl"><?= e(t('lives_impacted')) ?></div>
      </div>
      <div class="metric-cell">
        <div class="metric-num"><?= e(money_inr($totalRaised)) ?></div>
        <div class="metric-lbl">Verified Funds Raised</div>
      </div>
      <div class="metric-cell">
        <div class="metric-num"><?= $campaignCount ?>+</div>
        <div class="metric-lbl">Active Drives &amp; Causes</div>
      </div>
      <div class="metric-cell">
        <div class="metric-num"><?= max($memberCount, 100) ?>+</div>
        <div class="metric-lbl">Members &amp; Volunteers</div>
      </div>
    </div>
  </div>
</section>

<!-- 2.2. FLAGSHIP SCHOOL HIGHLIGHT: MARKAZ IDEAL ACADEMY (ADMISSION OPEN 2027) -->
<section class="mia-home-spotlight" id="markaz-academy" aria-label="Markaz Ideal Academy Admission Open 2027">
  <div class="container">
    <div class="mia-spotlight-card">
      <a href="<?= e(url('uploads/school/markaz-ideal-academy.png')) ?>" data-lightbox="<?= e(url('uploads/school/markaz-ideal-academy.png')) ?>" data-caption="Markaz Ideal Academy — Admission Open for 2027" class="mia-spotlight-media" title="Tap to zoom banner">
        <img src="<?= e(url('uploads/school/markaz-ideal-academy.png')) ?>" alt="Markaz Ideal Academy — Admission Open for 2027" loading="lazy">
      </a>
      <div class="mia-spotlight-body">
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.5rem;margin-bottom:0.55rem;">
          <span class="mia-admission-pill">Admission Open 2027</span>
          <span class="badge badge-navy" style="background:rgba(255,255,255,0.12);color:#e4c57e;">ESTD. 2026</span>
        </div>
        <h2>Markaz Ideal Academy</h2>
        <p class="mia-spotlight-sub">An English Medium Day Cum Residential Islamic Value Based School &mdash; Betbari Gaon, Barbala, Howly, Barpeta, Assam</p>
        <p class="mia-spotlight-desc">&ldquo;Education for Every Child, Hope for Every Family.&rdquo; Preparing students in modern knowledge, science, technology, AI, robotics, innovation, and entrepreneurship.</p>
        <div class="mia-spotlight-actions">
          <a href="<?= e(url('markaz-academy.php')) ?>" class="btn btn-gold">Explore School Page &rarr;</a>
          <a href="https://wa.me/919678565440?text=Assalamu%20Alaikum%2C%20I%20would%20like%20to%20inquire%20about%20Admission%202027%20at%20Markaz%20Ideal%20Academy." target="_blank" rel="noopener" class="btn btn-forest">WhatsApp: 9678565440</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2.5. LIVE OFFICIAL ANNOUNCEMENTS (ADMIN-CONTROLLABLE) -->
<?php if (!empty($announcements)): ?>
<section class="ann-section" id="announcements" aria-label="Official announcements">
  <div class="container">
    <div class="ann-board">
      <div class="ann-board-head">
        <div class="ann-board-title">
          <span class="ann-live-dot" aria-hidden="true"></span>
          <span>Official Announcements</span>
        </div>
        <a href="<?= e(url('transparency.php')) ?>" style="font-size:0.78rem;color:var(--brass-light);font-weight:700;">All Notices &amp; Circulars &rarr;</a>
      </div>

      <div>
        <?php foreach ($announcements as $ann):
          $annUrl = trim((string)($ann['action_url'] ?? ''));
          $isExternal = preg_match('/^https?:\/\//i', $annUrl);
          $finalHref = $annUrl !== '' ? ($isExternal ? $annUrl : url($annUrl)) : '';
        ?>
          <article class="ann-item priority-<?= e($ann['priority']) ?>">
            <div class="ann-date">
              <span class="m"><?= e(date('M', strtotime($ann['publish_date']))) ?></span>
              <span class="d"><?= e(date('d', strtotime($ann['publish_date']))) ?></span>
            </div>
            <div class="ann-content-row">
              <?php if (!empty($ann['attachment_path'])): ?>
                <a href="<?= e(url($ann['attachment_path'])) ?>" data-lightbox="<?= e(url($ann['attachment_path'])) ?>" data-caption="<?= e($ann['title']) ?>" class="ann-thumb" title="Tap to zoom">
                  <img src="<?= e(url($ann['attachment_path'])) ?>" alt="<?= e($ann['title']) ?>" loading="lazy">
                </a>
              <?php endif; ?>
              <div style="min-width:0;">
                <div class="ann-meta">
                  <?php if ($ann['priority'] === 'urgent'): ?>
                    <span class="badge badge-red">Urgent</span>
                  <?php elseif ($ann['priority'] === 'important'): ?>
                    <span class="badge badge-brass">Important</span>
                  <?php else: ?>
                    <span class="badge badge-green">Update</span>
                  <?php endif; ?>
                  <?php if (!empty($ann['is_pinned'])): ?>
                    <span class="badge badge-navy">Pinned</span>
                  <?php endif; ?>
                </div>
                <h3><?= e($ann['title']) ?></h3>
                <p><?= e($ann['message']) ?></p>
              </div>
            </div>
            <?php if ($finalHref !== ''): ?>
              <a href="<?= e($finalHref) ?>" <?= $isExternal ? 'target="_blank" rel="noopener"' : '' ?> class="btn <?= $ann['priority'] === 'urgent' ? 'btn-gold' : 'btn-primary' ?> btn-sm">
                <?= e($ann['action_label'] ?: 'View Details') ?> &rarr;
              </a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 3. SIDE-BY-SIDE ACTION PANELS (DONATE + VERIFY) -->
<section class="section section-ivory">
  <div class="container">
    <div class="split-panels">
      <div class="panel-dark">
        <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.12);border-color:rgba(237,208,140,0.3);width:fit-content;">Direct Impact</span>
        <h3>Choose Your Contribution</h3>
        <p id="impactMsg">₹1,100 helps fund learning supplies and educational assistance for students across Assam.</p>
        <div class="pill-group" id="impactPills">
          <button type="button" class="pill" data-amt="500" data-msg="₹500 provides school supplies for 2 children for a month.">₹500</button>
          <button type="button" class="pill active" data-amt="1100" data-msg="₹1,100 helps fund learning supplies and educational assistance for students across Assam.">₹1,100</button>
          <button type="button" class="pill" data-amt="2500" data-msg="₹2,500 supports flood relief ration packets and saplings for village families.">₹2,500</button>
          <button type="button" class="pill" data-amt="5100" data-msg="₹5,100 sponsors a child's education and scholarship support.">₹5,100</button>
        </div>
        <div>
          <a id="impactDonateLink" href="<?= e(url('donate.php?amount=1100')) ?>" class="btn btn-gold">Proceed to Donate &rarr;</a>
        </div>
      </div>

      <div class="panel-light">
        <span class="eyebrow" style="width:fit-content;">Transparency Portal</span>
        <h3>Verify Receipt, Member ID, or Certificate</h3>
        <p>Enter any official reference code to confirm authenticity directly from our live database.</p>
        <form action="<?= e(url('verify.php')) ?>" method="get" class="verify-form">
          <input type="text" name="q" placeholder="e.g., AFA-80G-2026-0001" required>
          <button type="submit" class="btn btn-forest">Verify Now</button>
        </form>
        <a href="<?= e(url('transparency.php')) ?>" style="font-size:0.84rem;font-weight:700;color:var(--navy);">Browse Official Notices &amp; Lists &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- 4. FOUNDER SPREAD (REVERSED: STORY LEFT, PORTRAIT CARD RIGHT) -->
<section class="section founder-section" id="founder">
  <div class="container">
    <div class="founder-head">
      <span class="founder-pill">Our Founder</span>
      <h2>The Visionary <span>Behind Our Mission</span></h2>
    </div>

    <div class="founder-grid-rev">
      <div>
        <div class="founder-quote-box">
          <span class="founder-quote-mark" aria-hidden="true">&ldquo;</span>
          <p class="founder-quote-as">&ldquo;শিক্ষাই জাতিৰ মেৰুদণ্ড, কলমেই হ&rsquo;ল তাৰ অস্ত্ৰ।&rdquo;</p>
          <p class="founder-quote-en">&ldquo;True change begins when we invest in people. Education, compassion, and opportunity are the foundations upon which we can build a better world for every child, every family, and every community in Assam.&rdquo;</p>
          <span class="founder-quote-by">Hafiz Adv. Elias Hossen Ansari</span>
        </div>

        <div class="founder-bio">
          <p>Hafiz Adv. Elias Hossen Ansari, undergoing Barrister Training at The Honorable Society of Lincoln&rsquo;s Inn in London, United Kingdom, founded Ansari Foundation Assam with a profound vision to uplift society through education, humanity, awareness, and sustainable development. Despite being based abroad, his deep connection to his roots in Assam has driven him to establish this foundation as a bridge between opportunity and need.</p>
          <p>Having witnessed the challenges facing rural communities in Assam firsthand, Hafiz Adv. Elias Hossen Ansari resolved to create an organization that would not merely provide temporary relief, but would build lasting systems of education, healthcare, and community empowerment. His legal training at one of the most prestigious Inns of Court in London brings a unique perspective to the foundation&rsquo;s operations, ensuring that every initiative is grounded in principles of justice, equity, and human rights.</p>
          <p>Under his leadership, the foundation has grown rapidly, establishing programs across education, health, environment, and social welfare, all unified by the belief that every person deserves dignity, opportunity, and the chance to build a better life for themselves and their families.</p>
        </div>

        <div class="founder-sign">
          <strong>Hafiz Adv. Elias Hossen Ansari</strong>
          <span class="sign-role">Founder &amp; Chairman, Ansari Foundation Assam</span>
          <span class="sign-cred">Barrister Training, The Honorable Society of Lincoln&rsquo;s Inn, London</span>
        </div>
      </div>

      <div class="founder-card-wrap">
        <div class="founder-float-badge founder-float-top">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#123458" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          Lincoln&rsquo;s Inn
        </div>

        <div class="founder-card">
          <div class="founder-photo-frame">
            <img src="<?= e(url('uploads/team/founder.jpg')) ?>" alt="Hafiz Adv. Elias Hossen Ansari — Founder &amp; Chairman" loading="lazy">
            <div class="founder-photo-overlay">
              <p class="founder-photo-name">Hafiz Adv. Elias Hossen Ansari</p>
              <p class="founder-photo-sub">Barrister Training, The Honorable Society of Lincoln&rsquo;s Inn, London</p>
            </div>
          </div>
          <div class="founder-card-foot">
            <div class="founder-award-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
            </div>
            <div>
              <strong>Founder &amp; Chairman</strong>
              <span>Ansari Foundation Assam</span>
            </div>
          </div>
        </div>

        <div class="founder-float-badge founder-float-bottom">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1b5e3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          London, UK
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. COMPACT SLIDING CAMPAIGNS & RELIEF DRIVES -->
<?php if (!empty($featuredCampaigns)): ?>
<section class="section section-stone">
  <div class="container">
    <div class="section-head-row" style="margin-bottom:1.35rem;padding-bottom:0.9rem;">
      <div>
        <span class="eyebrow">Active Causes</span>
        <h2>Campaigns &amp; Relief Drives</h2>
        <span class="slide-hint">&larr; Swipe to explore all drives &rarr;</span>
      </div>
      <div class="slider-head-actions">
        <button type="button" class="slider-nav-btn" id="campPrev" aria-label="Previous campaign">&larr;</button>
        <button type="button" class="slider-nav-btn" id="campNext" aria-label="Next campaign">&rarr;</button>
        <a href="<?= e(url('campaigns.php')) ?>" class="btn btn-outline btn-sm">View All</a>
      </div>
    </div>

    <div class="camp-slider" id="campSlider">
      <?php foreach ($featuredCampaigns as $c):
        $pct = (float)$c['target_amount'] > 0 ? min(100, round(((float)$c['raised_amount'] / (float)$c['target_amount']) * 100)) : 0;
      ?>
        <article class="camp-slide">
          <?php if (!empty($c['image'])): ?>
            <div class="camp-slide-media"><img src="<?= e(url($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="camp-slide-body">
            <span class="card-kicker" style="font-size:0.64rem;"><?= e($c['category']) ?> &middot; <?= e($c['location']) ?></span>
            <h3 class="card-title"><?= e($c['title']) ?></h3>
            <p class="card-text"><?= e($c['short_desc']) ?></p>
            <?php if (!empty($c['accepts_donations'])): ?>
              <div class="progress" style="margin:0.45rem 0 0.35rem;"><span style="width:<?= $pct ?>%"></span></div>
              <div class="progress-meta" style="font-size:0.75rem;margin-bottom:0.75rem;">
                <span><strong><?= e(money_inr($c['raised_amount'])) ?></strong></span>
                <span>of <?= e(money_inr($c['target_amount'])) ?> (<?= $pct ?>%)</span>
              </div>
              <div style="display:flex;gap:0.5rem;margin-top:auto;">
                <a href="<?= e(url('campaign.php?slug=' . urlencode($c['slug']))) ?>" class="btn btn-outline btn-sm" style="flex:1;">Details</a>
                <a href="<?= e(url('donate.php?campaign=' . (int)$c['id'])) ?>" class="btn btn-gold btn-sm" style="flex:1;">Donate</a>
              </div>
            <?php else: ?>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;margin-top:auto;padding-top:0.6rem;border-top:1px solid var(--border);">
                <span class="badge badge-navy">Funded</span>
                <a href="<?= e(url('campaign.php?slug=' . urlencode($c['slug']))) ?>" class="btn btn-outline btn-sm">View Details &rarr;</a>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 6. DARK CINEMA THEATRE BAND (EVENT VIDEO) -->
<section class="cinema-band">
  <div class="container">
    <div class="cinema-grid">
      <div class="cinema-frame">
        <video src="<?= e(url('uploads/videos/foundation-event-video.mp4')) ?>" poster="<?= e(url('uploads/videos/video-thumb.jpg')) ?>" controls preload="metadata" playsinline></video>
      </div>
      <div class="cinema-copy">
        <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.12);border-color:rgba(237,208,140,0.3);">Field Dispatch &middot; 1:56 Min</span>
        <h2>Smart Academy Educational Award Programme</h2>
        <p>Gossaidubi (Sournagar), Assam &mdash; Ansari Foundation Assam leadership addressing the gathering, honoring meritorious students with traditional Assamese Gamosa, and distributing official educational certificates.</p>
        <div style="display:flex;flex-wrap:wrap;gap:0.7rem;">
          <a href="<?= e(url('transparency.php')) ?>" class="btn btn-gold">Scholarship Lists</a>
          <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline-light">Full Archive &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 7. DIAGONAL SCHOLARSHIP 2026-27 SHOWCASE -->
<section class="section section-ivory" id="scholarship">
  <div class="container">
    <div class="scholar-split">
      <div class="scholar-copy-box">
        <span class="eyebrow" style="color:var(--brass-light);background:rgba(237,208,140,0.14);border-color:rgba(237,208,140,0.3);">Education Initiative</span>
        <h2>Ansari Foundation Scholarship 2026–27</h2>
        <p>Supporting meritorious and deserving students across Assam. Tap either official poster to zoom in full screen, or apply online through the verified Google Form.</p>
        <div class="scholarship-actions">
          <a href="<?= e(setting('scholarship_form_url', 'https://forms.gle/adcL3yDjePo6jn4c6')) ?>" target="_blank" rel="noopener" class="btn btn-gold">Apply Online &rarr;</a>
          <a href="<?= e(url('transparency.php')) ?>" class="btn btn-outline-light">Result Lists</a>
        </div>
      </div>

      <div class="scholar-posters-pair">
        <article class="poster-card">
          <a href="<?= e(url('uploads/documents/scholarship-poster.png')) ?>" data-lightbox="<?= e(url('uploads/documents/scholarship-poster.png')) ?>" data-caption="Ansari Foundation Assam Scholarship 2026–27 — Official Poster 1" class="poster-media">
            <img src="<?= e(url('uploads/documents/scholarship-poster.png')) ?>" alt="Scholarship 2026-27 Official Poster 1" loading="lazy">
          </a>
          <div class="card-body" style="padding:0.9rem 1.1rem;">
            <span class="card-kicker">Official Poster 1</span>
            <strong style="font-family:var(--font-serif);color:var(--navy);font-size:0.96rem;">Scholarship Announcement</strong>
          </div>
        </article>
        <article class="poster-card">
          <a href="<?= e(url('uploads/documents/scholarship-poster2.jpg')) ?>" data-lightbox="<?= e(url('uploads/documents/scholarship-poster2.jpg')) ?>" data-caption="Ansari Foundation Assam Scholarship 2026–27 — Official Poster 2" class="poster-media">
            <img src="<?= e(url('uploads/documents/scholarship-poster2.jpg')) ?>" alt="Scholarship 2026-27 Official Poster 2" loading="lazy">
          </a>
          <div class="card-body" style="padding:0.9rem 1.1rem;">
            <span class="card-kicker">Official Poster 2</span>
            <strong style="font-family:var(--font-serif);color:var(--navy);font-size:0.96rem;">Eligibility &amp; Details</strong>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 8. BENTO GALLERY MOSAIC -->
<section class="section section-stone">
  <div class="container">
    <div class="section-head-row">
      <div>
        <span class="eyebrow">Photo Archive</span>
        <h2>Moments from the Field</h2>
      </div>
      <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline btn-sm">Open Gallery &rarr;</a>
    </div>
    <div class="bento-gallery">
      <?php foreach ($galleryStrip as $idx => $g): ?>
        <a href="<?= e(url($g['file_path'])) ?>" data-lightbox="<?= e(url($g['file_path'])) ?>" data-caption="<?= e($g['title']) ?> — <?= e($g['district']) ?>" class="bento-item <?= $idx === 0 ? 'bento-lead' : '' ?>">
          <img src="<?= e(url($g['file_path'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
          <div class="bento-cap">
            <span><?= e($g['category']) ?> &middot; <?= e($g['district']) ?></span>
            <strong><?= e($g['title']) ?></strong>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. NEWS DISPATCH (NUMBERED) & EVENTS (GOLD RAIL) -->
<section class="section section-ivory">
  <div class="container">
    <div class="grid grid-2" style="gap:2.5rem;align-items:start;">
      <div>
        <div class="section-head-row" style="margin-bottom:0.75rem;">
          <div>
            <span class="eyebrow">Press &amp; Updates</span>
            <h2 style="font-size:1.65rem;">Latest Dispatches</h2>
          </div>
          <a href="<?= e(url('news.php')) ?>" class="btn btn-outline btn-sm">All News</a>
        </div>
        <div>
          <?php foreach ($recentNews as $i => $n): ?>
            <article class="dispatch-item">
              <div class="dispatch-num"><?= sprintf('%02d', $i + 1) ?></div>
              <div>
                <span class="card-kicker"><?= e($n['category']) ?> &middot; <?= e(date('d M Y', strtotime($n['published_at']))) ?></span>
                <h3 class="card-title" style="font-size:1.08rem;margin:0.15rem 0 0.3rem;"><a href="<?= e(url('post.php?slug=' . urlencode($n['slug']))) ?>"><?= e($n['title']) ?></a></h3>
                <p class="card-text" style="margin:0;font-size:0.86rem;"><?= e($n['excerpt']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="section-head-row" style="margin-bottom:1.25rem;">
          <div>
            <span class="eyebrow">Programs &amp; Drives</span>
            <h2 style="font-size:1.65rem;">Recent Events</h2>
          </div>
          <a href="<?= e(url('events.php')) ?>" class="btn btn-outline btn-sm">All Events</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.95rem;">
          <?php foreach ($nextEvents as $ev): ?>
            <article class="event-rail-card">
              <div class="date-badge">
                <div class="m"><?= e(date('M', strtotime($ev['event_date']))) ?></div>
                <div class="d"><?= e(date('d', strtotime($ev['event_date']))) ?></div>
              </div>
              <div>
                <span class="card-kicker"><?= e($ev['category']) ?> &middot; <?= e($ev['district']) ?></span>
                <h3 class="card-title" style="font-size:1.04rem;margin:0.1rem 0 0.2rem;"><?= e($ev['title']) ?></h3>
                <p class="card-text" style="margin:0;font-size:0.84rem;"><?= e($ev['venue']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 10. TWO-COLUMN SPLIT: COMMUNITY VOICES + FAQ -->
<section class="section section-stone" id="faq">
  <div class="container">
    <div class="voices-faq-grid">
      <div>
        <div class="section-head" style="margin-bottom:1.5rem;">
          <span class="eyebrow">Community Voices</span>
          <h2>What People Say</h2>
        </div>
        <div class="voices-stack">
          <article class="testimonial-card">
            <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">&ldquo;Ansari Foundation has transformed our village. Their education programs have given our children hope and opportunities we never imagined possible.&rdquo;</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">A</div>
              <div>
                <div class="testimonial-name">Dr. Amina Begum</div>
                <div class="testimonial-role">Community Leader, Bongaigaon</div>
              </div>
            </div>
          </article>
          <article class="testimonial-card">
            <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">&ldquo;The foundation&rsquo;s literacy programs have made a remarkable difference. Adults who could never read are now helping their children with homework.&rdquo;</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">R</div>
              <div>
                <div class="testimonial-name">Rafiqul Islam</div>
                <div class="testimonial-role">Teacher, Abhayapuri</div>
              </div>
            </div>
          </article>
          <article class="testimonial-card">
            <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p class="testimonial-quote">&ldquo;Volunteering with Ansari Foundation has been the most rewarding experience. Their transparent approach and dedication is truly inspiring.&rdquo;</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">P</div>
              <div>
                <div class="testimonial-name">Priya Sharma</div>
                <div class="testimonial-role">Volunteer, Guwahati</div>
              </div>
            </div>
          </article>
        </div>
      </div>

      <div>
        <div class="section-head" style="margin-bottom:1.5rem;">
          <span class="eyebrow">Common Questions</span>
          <h2>FAQ</h2>
        </div>
        <div class="faq-list">
          <details class="faq-item" open>
            <summary>Is Ansari Foundation Assam a registered NGO?</summary>
            <p class="faq-answer">Yes, Ansari Foundation Assam is registered under the Societies Registration Act XXI of 1860 with Registration Number RS/BONG/252/RFS-Regn of soc/202516690. We operate with full legal compliance and transparency.</p>
          </details>
          <details class="faq-item">
            <summary>How can I donate to the foundation?</summary>
            <p class="faq-answer">You can donate through UPI, bank transfer, or QR code available on our <a href="<?= e(url('donate.php')) ?>" style="color:var(--forest);text-decoration:underline;font-weight:600;">Donate page</a>. All donations are used transparently for our programs and initiatives.</p>
          </details>
          <details class="faq-item">
            <summary>How can I volunteer with the foundation?</summary>
            <p class="faq-answer">You can register as a volunteer through our <a href="<?= e(url('join.php?tab=volunteer')) ?>" style="color:var(--forest);text-decoration:underline;font-weight:600;">Volunteer page</a>. Fill out the registration form with your details and skills, and our team will get in touch.</p>
          </details>
          <details class="faq-item">
            <summary>What areas does the foundation work in?</summary>
            <p class="faq-answer">We work across education, health &amp; sanitation, sports &amp; youth development, environmental protection, rural development, skill development, human rights awareness, disaster relief, and community welfare activities.</p>
          </details>
          <details class="faq-item">
            <summary>Where is the foundation located?</summary>
            <p class="faq-answer">Our registered office is located at Village Kokila Nayapara, PO Kokila, PS Abhayapuri, District Bongaigaon, Assam - 783392, India.</p>
          </details>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const campSlider = document.getElementById('campSlider');
if (campSlider) {
  document.getElementById('campPrev')?.addEventListener('click', () => {
    campSlider.scrollBy({ left: -340, behavior: 'smooth' });
  });
  document.getElementById('campNext')?.addEventListener('click', () => {
    campSlider.scrollBy({ left: 340, behavior: 'smooth' });
  });
}

// Smooth brisk auto-slide for all horizontal sliders (Hero Ribbon, Campaigns, Gallery)
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function startAutoSlide(selector, intervalMs) {
  const el = document.querySelector(selector);
  if (!el || reduceMotion) return;
  let paused = false;
  el.addEventListener('mouseenter', () => paused = true);
  el.addEventListener('mouseleave', () => paused = false);
  el.addEventListener('touchstart', () => paused = true, { passive: true });
  el.addEventListener('touchend', () => setTimeout(() => paused = false, 2000), { passive: true });

  setInterval(() => {
    if (paused) return;
    const maxScroll = el.scrollWidth - el.clientWidth;
    if (maxScroll <= 10) return; // Not overflowing on desktop
    const step = Math.max(220, Math.round(el.clientWidth * 0.78));
    if (el.scrollLeft + step >= maxScroll + 10) {
      el.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
      el.scrollBy({ left: step, behavior: 'smooth' });
    }
  }, intervalMs);
}

startAutoSlide('.hero-ribbon', 2400);
startAutoSlide('#campSlider', 2800);
startAutoSlide('.bento-gallery', 2600);

document.querySelectorAll('#impactPills .pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#impactPills .pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const msg = btn.getAttribute('data-msg');
    const amt = btn.getAttribute('data-amt');
    document.getElementById('impactMsg').textContent = msg;
    document.getElementById('impactDonateLink').href = '<?= e(url('donate.php')) ?>?amount=' + encodeURIComponent(amt);
  });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
