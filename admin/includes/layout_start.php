<?php
declare(strict_types=1);
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_admin();

$admin = current_admin();
$pageTitle = $pageTitle ?? 'Dashboard';
$currentAdminFile = basename((string)($_SERVER['PHP_SELF'] ?? 'index.php'));

$pdo = db();
$pendingDonations = (int)$pdo->query("SELECT COUNT(*) FROM donations WHERE payment_status='pending'")->fetchColumn();
$pendingMembers = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status='pending'")->fetchColumn();
$pendingVolunteers = (int)$pdo->query("SELECT COUNT(*) FROM volunteers WHERE status='pending'")->fetchColumn();
$newInquiries = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetchColumn();

$flashOk = flash('ok');
$flashErr = flash('err');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle) ?> — Admin | <?= e(setting('org_name', 'Ansari Foundation Assam')) ?></title>
  <meta name="theme-color" content="#0f2744">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="AFA Admin">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="icon" type="image/png" sizes="512x512" href="<?= e(url('assets/icons/icon-512.png')) ?>">
  <link rel="shortcut icon" type="image/png" href="<?= e(url('uploads/branding/logo.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(url('assets/icons/icon-192.png')) ?>">
  <link rel="manifest" href="<?= e(url('admin/manifest.json')) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('admin/assets/admin.css')) ?>?v=<?= (int)@filemtime(dirname(__DIR__) . '/assets/admin.css') ?>">
  <script>
    window.__afaDeferredPrompt = null;
    window.addEventListener('beforeinstallprompt', function (e) {
      e.preventDefault();
      window.__afaDeferredPrompt = e;
    });
  </script>
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<div class="admin-shell">
  <aside class="sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-left">
        <img src="<?= e(url('uploads/branding/logo.png')) ?>" alt="Logo">
        <div>
          <strong>Ansari Foundation</strong>
          <span>Admin Panel</span>
        </div>
      </div>
      <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close menu">&times;</button>
    </div>

    <div class="nav-group">Overview</div>
    <a class="nav-link <?= $currentAdminFile === 'index.php' ? 'active' : '' ?>" href="<?= e(url('admin/index.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>Dashboard</span>
    </a>
    <a class="nav-link" href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>View Public Site</span>
    </a>
    <button type="button" class="nav-install-btn pwa-install-trigger">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      <span>Install App</span>
    </button>

    <div class="nav-group">Fundraising &amp; People</div>
    <a class="nav-link <?= $currentAdminFile === 'donations.php' ? 'active' : '' ?>" href="<?= e(url('admin/donations.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>Donations &amp; 80G</span><?php if ($pendingDonations > 0): ?><span class="pill-count"><?= $pendingDonations ?></span><?php endif; ?>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'campaigns.php' ? 'active' : '' ?>" href="<?= e(url('admin/campaigns.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>Campaigns</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'members.php' ? 'active' : '' ?>" href="<?= e(url('admin/members.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Members</span><?php if ($pendingMembers > 0): ?><span class="pill-count"><?= $pendingMembers ?></span><?php endif; ?>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'volunteers.php' ? 'active' : '' ?>" href="<?= e(url('admin/volunteers.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>Volunteers</span><?php if ($pendingVolunteers > 0): ?><span class="pill-count"><?= $pendingVolunteers ?></span><?php endif; ?>
    </a>

    <div class="nav-group">Official Docs</div>
    <a class="nav-link <?= $currentAdminFile === 'certificates.php' ? 'active' : '' ?>" href="<?= e(url('admin/certificates.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>Certificates</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'notices.php' ? 'active' : '' ?>" href="<?= e(url('admin/notices.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Notices &amp; Letters</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'documents.php' ? 'active' : '' ?>" href="<?= e(url('admin/documents.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>Compliance Docs</span>
    </a>

    <div class="nav-group">Content</div>
    <a class="nav-link <?= $currentAdminFile === 'announcements.php' ? 'active' : '' ?>" href="<?= e(url('admin/announcements.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Announcements</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'events.php' ? 'active' : '' ?>" href="<?= e(url('admin/events.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Events</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'news.php' ? 'active' : '' ?>" href="<?= e(url('admin/news.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/></svg>News &amp; Posts</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'gallery.php' ? 'active' : '' ?>" href="<?= e(url('admin/gallery.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>Gallery</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'team.php' ? 'active' : '' ?>" href="<?= e(url('admin/team.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>Team</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'inquiries.php' ? 'active' : '' ?>" href="<?= e(url('admin/inquiries.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Inquiries</span><?php if ($newInquiries > 0): ?><span class="pill-count"><?= $newInquiries ?></span><?php endif; ?>
    </a>

    <div class="nav-group">System</div>
    <a class="nav-link <?= $currentAdminFile === 'reports.php' ? 'active' : '' ?>" href="<?= e(url('admin/reports.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Reports &amp; CSV</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'activity.php' ? 'active' : '' ?>" href="<?= e(url('admin/activity.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>Activity Logs</span>
    </a>
    <a class="nav-link <?= $currentAdminFile === 'settings.php' ? 'active' : '' ?>" href="<?= e(url('admin/settings.php')) ?>">
      <span class="nav-label"><svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>Settings</span>
    </a>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar"><?= e(strtoupper(substr($admin['name'], 0, 1))) ?></div>
        <div class="sidebar-user-meta">
          <strong><?= e($admin['name']) ?></strong>
          <span><?= e(ucwords(str_replace('_', ' ', $admin['role']))) ?></span>
        </div>
      </div>
      <a class="sidebar-logout" href="<?= e(url('admin/logout.php')) ?>">
        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        <span>Sign Out</span>
      </a>
      <a href="https://wa.me/918453031680?text=Hello%20Neurox%20Technology%2C%20I%20visited%20your%20project%20and%20would%20like%20to%20connect%20with%20you!" target="_blank" rel="noopener noreferrer" class="powered-by-neurox is-dark">
        <span>Powered by</span>
        <img src="<?= e(url('uploads/branding/neurox-logo.png')) ?>" alt="Neurox Technology">
        <strong>Neurox Technology</strong>
      </a>
    </div>
  </aside>

  <div class="main-area">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:.75rem;">
        <button type="button" class="mobile-toggle" id="sidebarToggle" aria-label="Toggle menu">&#9776;</button>
        <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
      </div>
      <div style="display:flex;align-items:center;gap:.5rem;">
        <button type="button" class="topbar-install-btn pwa-install-trigger">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          <span>Install</span>
        </button>
        <div class="topbar-user">
          <span><?= e($admin['name']) ?></span> &middot; <span style="text-transform:capitalize;"><?= e(str_replace('_', ' ', $admin['role'])) ?></span>
        </div>
      </div>
    </header>
    <main class="content">
      <?php if ($flashOk): ?><div class="alert alert-ok"><?= e($flashOk) ?></div><?php endif; ?>
      <?php if ($flashErr): ?><div class="alert alert-err"><?= e($flashErr) ?></div><?php endif; ?>
