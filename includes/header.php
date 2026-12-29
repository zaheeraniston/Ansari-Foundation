<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/db.php';
require_once __DIR__ . '/lang.php';

$pageTitle = $pageTitle ?? setting('org_name', 'Ansari Foundation Assam');
$pageDesc = $pageDesc ?? setting('meta_description', 'Registered NGO in Assam empowering communities through education, health, and relief.');
$currentScript = basename((string)($_SERVER['PHP_SELF'] ?? 'index.php'));

$navItems = [
    ['file' => 'index.php', 'label' => t('home')],
    ['file' => 'markaz-academy.php', 'label' => 'Academy'],
    ['file' => 'about.php', 'label' => t('about')],
    ['file' => 'campaigns.php', 'label' => t('campaigns')],
    ['file' => 'events.php', 'label' => t('events')],
    ['file' => 'gallery.php', 'label' => t('gallery')],
    ['file' => 'news.php', 'label' => t('news')],
    ['file' => 'transparency.php', 'label' => t('transparency')],
    ['file' => 'verify.php', 'label' => t('verify')],
    ['file' => 'join.php', 'label' => t('join')],
    ['file' => 'contact.php', 'label' => t('contact')],
];
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle) ?> | <?= e(setting('org_name', 'Ansari Foundation Assam')) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDesc) ?>">
  <meta property="og:image" content="<?= e(full_url('uploads/branding/logo.png')) ?>">
  <meta name="theme-color" content="#0f2744">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="AFA Assam">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="icon" type="image/png" sizes="512x512" href="<?= e(url('assets/icons/icon-512.png')) ?>">
  <link rel="shortcut icon" type="image/png" href="<?= e(url('uploads/branding/logo.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="manifest" href="<?= e(url('manifest.json')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= (int)@filemtime(dirname(__DIR__) . '/assets/css/style.css') ?>">
</head>
<body<?= $currentScript !== 'index.php' ? ' class="inner-page"' : '' ?>>
  <!-- Institutional Topbar -->
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-links">
        <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
        <a href="tel:<?= e(setting('phone')) ?>"><?= e(setting('phone')) ?></a>
        <span><?= e(setting('reg_authority', 'Societies Registration Act XXI of 1860')) ?></span>
      </div>
      <div class="lang-switch" aria-label="Language switcher">
        <?php foreach (['en' => 'EN', 'as' => 'অসমীয়া', 'hi' => 'हिं'] as $code => $lbl): ?>
          <a href="?lang=<?= $code ?>" class="<?= current_lang() === $code ? 'active' : '' ?>"><?= e($lbl) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Main Navigation -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?= e(url('index.php')) ?>" class="brand">
        <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="<?= e(setting('org_name')) ?>">
        <div>
          <div class="brand-name"><?= e(setting('org_name', 'Ansari Foundation Assam')) ?></div>
          <div class="brand-sub">Assam &middot; Est. <?= e(setting('est_date', '2025')) ?></div>
        </div>
      </a>

      <nav class="nav-desktop" aria-label="Primary navigation">
        <?php foreach ($navItems as $item): ?>
          <a href="<?= e(url($item['file'])) ?>" class="<?= $currentScript === $item['file'] ? 'active' : '' ?>"><?= e($item['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <div class="header-actions">
        <a href="<?= e(url('donate.php')) ?>" class="btn btn-primary btn-sm"><?= e(t('donate')) ?></a>
        <button type="button" id="openMenuBtn" class="menu-btn" aria-label="Open menu">&#9776;</button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobileDrawer" class="mobile-drawer" role="dialog" aria-label="Mobile navigation">
    <div class="mobile-drawer-panel">
      <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:.85rem;border-bottom:1px solid var(--border);margin-bottom:.65rem;">
        <div style="display:flex;align-items:center;gap:.6rem;">
          <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="" style="width:38px;height:38px;object-fit:contain;border-radius:8px;border:1px solid var(--border);">
          <div>
            <strong style="font-family:var(--font-serif);color:var(--navy);display:block;font-size:.95rem;line-height:1.15;">Ansari Foundation</strong>
            <span style="font-size:.66rem;color:var(--brass);font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Assam &middot; Est. 2025</span>
          </div>
        </div>
        <button type="button" id="closeMenuBtn" class="menu-btn" style="width:34px;height:34px;" aria-label="Close menu">&times;</button>
      </div>
      <?php foreach ($navItems as $item): ?>
        <a href="<?= e(url($item['file'])) ?>" class="<?= $currentScript === $item['file'] ? 'active' : '' ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <div class="drawer-lang">
        <?php foreach (['en' => 'EN', 'as' => 'অসমীয়া', 'hi' => 'हिं'] as $code => $lbl): ?>
          <a href="?lang=<?= $code ?>" class="<?= current_lang() === $code ? 'active' : '' ?>"><?= e($lbl) ?></a>
        <?php endforeach; ?>
      </div>
      <a href="<?= e(url('donate.php')) ?>" class="btn btn-gold btn-block" style="margin-top:.75rem;"><?= e(t('donate')) ?></a>
      <a href="https://wa.me/918453031680?text=Hello%20Neurox%20Technology%2C%20I%20visited%20your%20project%20and%20would%20like%20to%20connect%20with%20you!" target="_blank" rel="noopener noreferrer" class="powered-by-neurox">
        <span>Powered by</span>
        <img src="<?= e(url('uploads/branding/neurox-logo.png')) ?>" alt="Neurox Technology">
        <strong>Neurox Technology</strong>
      </a>
    </div>
  </div>
  <main>
