<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes" />
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title>Dashboard | CMS Studio</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --sidebar-w: 260px;
      --sidebar-collapsed-w: 70px;
      --bg-page: #f8fafc;
      --bg-card: #ffffff;
      --bg-sb: #0f172a;
      --bg-hover: rgba(255, 255, 255, 0.06);
      --bg-active: rgba(255, 255, 255, 0.10);
      --ink: #0f172a;
      --ink-2: #475569;
      --ink-3: #94a3b8;
      --inv: #f8fafc;
      --inv2: rgba(255, 255, 255, 0.60);
      --line: #e2e8f0;
      --line-inv: rgba(255, 255, 255, 0.08);
      --accent: #6366f1;
      --accent-light: #818cf8;
      --accent-lt: #eef2ff;
      --accent-dk: #4f46e5;
      --green: #10b981;
      --green-lt: #ecfdf5;
      --amber: #f59e0b;
      --amber-lt: #fffbeb;
      --rose: #f43f5e;
      --rose-lt: #fff1f2;
      --cyan: #06b6d4;
      --cyan-lt: #ecfeff;
      --r-sm: 8px;
      --r-md: 12px;
      --r-lg: 16px;
      --sh-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
      --sh-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -1px rgb(0 0 0 / 0.06);
      --sh-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -2px rgb(0 0 0 / 0.05);
      --t: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      --f: 'Plus Jakarta Sans', system-ui, sans-serif;
      --fm: 'JetBrains Mono', monospace;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: var(--f);
      background: var(--bg-page);
      color: var(--ink);
      -webkit-font-smoothing: antialiased;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--line); border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: var(--ink-3); border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--accent); }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideIn {
      from { transform: translateX(-20px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      background: linear-gradient(180deg, var(--bg-sb) 0%, #0a0f1e 100%);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      overflow-y: auto;
      z-index: 100;
      transition: var(--t);
      box-shadow: var(--sh-lg);
    }

    .sidebar::-webkit-scrollbar { width: 3px; }

    .sb-brand {
      padding: 24px 20px;
      border-bottom: 1px solid var(--line-inv);
      margin-bottom: 20px;
    }

    .brand {
      font-weight: 800;
      font-size: 24px;
      color: white;
      letter-spacing: -0.5px;
      display: flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(135deg, #fff, var(--accent-light));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .brand-dot {
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      border-radius: 10px;
      display: inline-block;
      animation: pulse 2s ease-in-out infinite;
    }

    .sb-nav { padding: 0 12px; flex: 1; }

    .sb-sec { margin-bottom: 24px; }

    .sb-lbl {
      font-family: var(--fm);
      font-size: 10px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--inv2);
      padding: 0 12px;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .sb-a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: var(--r-md);
      font-size: 14px;
      font-weight: 500;
      color: var(--inv2);
      transition: var(--t);
      margin-bottom: 4px;
      position: relative;
      overflow: hidden;
    }

    .sb-a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: var(--accent);
      transform: scaleY(0);
      transition: var(--t);
    }

    .sb-a:hover::before, .sb-a.active::before { transform: scaleY(1); }

    .sb-a i { width: 20px; font-size: 16px; text-align: center; }

    .sb-a:hover {
      background: var(--bg-hover);
      color: var(--inv);
      transform: translateX(4px);
    }

    .sb-a.active {
      background: var(--bg-active);
      color: #fff;
    }

    .sb-a.active i { color: var(--accent); }

    .sb-a.danger { color: #f87171; }
    .sb-a.danger:hover { background: rgba(244, 63, 94, 0.1); color: #fca5a5; }

    .sb-div {
      height: 1px;
      background: var(--line-inv);
      margin: 12px 12px 20px;
    }

    .sb-user {
      padding: 16px 20px;
      border-top: 1px solid var(--line-inv);
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(255,255,255,0.03);
    }

    .sb-av {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0;
      transition: var(--t);
    }

    .sb-user:hover .sb-av { transform: scale(1.1) rotate(5deg); }

    .sb-uname {
      font-size: 14px;
      font-weight: 700;
      color: var(--inv);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sb-urole {
      font-family: var(--fm);
      font-size: 10px;
      color: var(--inv2);
    }

    /* Main Content */
    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      background: var(--bg-page);
      transition: var(--t);
    }

    /* Topbar */
    .topbar {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      position: sticky;
      top: 0;
      z-index: 99;
      height: 70px;
      box-shadow: var(--sh-sm);
    }

    .tb-title {
      font-size: 20px;
      font-weight: 800;
      background: linear-gradient(135deg, var(--ink), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .tb-date {
      font-family: var(--fm);
      font-size: 11px;
      color: var(--ink-3);
      margin-top: 4px;
    }

    .tb-acts { display: flex; gap: 12px; }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 18px;
      border-radius: var(--r-md);
      font-size: 13px;
      font-weight: 600;
      font-family: var(--f);
      border: none;
      cursor: pointer;
      transition: var(--t);
      text-decoration: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent-dk));
      color: #fff;
      box-shadow: var(--sh-sm);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: var(--sh-md);
      filter: brightness(1.05);
    }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--line);
      color: var(--ink-2);
    }

    .btn-outline:hover {
      border-color: var(--accent);
      color: var(--accent);
      background: var(--accent-lt);
      transform: translateY(-2px);
    }

    /* Content */
    .content {
      padding: 32px;
      display: flex;
      flex-direction: column;
      gap: 28px;
      flex: 1;
      animation: fadeIn 0.5s ease-out;
    }

    /* Stats Cards */
    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .sc {
      background: var(--bg-card);
      border: 1px solid var(--line);
      border-radius: var(--r-lg);
      padding: 20px;
      transition: var(--t);
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .sc::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
    }

    .sc.vi::before { background: linear-gradient(90deg, var(--accent), var(--accent-light)); }
    .sc.ve::before { background: linear-gradient(90deg, var(--green), #34d399); }
    .sc.va::before { background: linear-gradient(90deg, var(--amber), #fbbf24); }
    .sc.vb::before { background: linear-gradient(90deg, var(--rose), #fb7185); }

    .sc:hover {
      transform: translateY(-4px);
      box-shadow: var(--sh-lg);
    }

    .sc-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .sc-ico {
      width: 48px;
      height: 48px;
      border-radius: var(--r-md);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }

    .ic-i { background: var(--accent-lt); color: var(--accent); }
    .ic-e { background: var(--green-lt); color: var(--green); }
    .ic-a { background: var(--amber-lt); color: var(--amber); }
    .ic-r { background: var(--rose-lt); color: var(--rose); }

    .sc-pill {
      font-family: var(--fm);
      font-size: 11px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
    }

    .pi { background: var(--accent-lt); color: var(--accent-dk); }
    .pe { background: var(--green-lt); color: #065f46; }
    .pa { background: var(--amber-lt); color: #92400e; }
    .pr { background: var(--rose-lt); color: #9f1239; }

    .sc-num {
      font-size: 36px;
      font-weight: 800;
      color: var(--ink);
      letter-spacing: -1px;
      line-height: 1;
      margin-bottom: 8px;
    }

    .sc-trend {
      font-size: 12px;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .trend-up { color: var(--green); }
    .trend-down { color: var(--rose); }

    .sc-lbl {
      font-size: 13px;
      font-weight: 500;
      color: var(--ink-3);
      margin-top: 8px;
    }

    /* Panels */
    .row2, .row31 {
      display: grid;
      gap: 24px;
    }

    .row2 { grid-template-columns: 1fr 1fr; }
    .row31 { grid-template-columns: 3fr 2fr; }

    .panel {
      background: var(--bg-card);
      border: 1px solid var(--line);
      border-radius: var(--r-lg);
      box-shadow: var(--sh-sm);
      overflow: hidden;
      transition: var(--t);
    }

    .panel:hover { box-shadow: var(--sh-md); }

    .ph {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 24px;
      border-bottom: 1px solid var(--line);
      background: var(--bg-page);
    }

    .ph-title {
      font-size: 15px;
      font-weight: 700;
      color: var(--ink);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .ph-title i {
      font-size: 16px;
      color: var(--accent);
    }

    .ph-more {
      font-family: var(--fm);
      font-size: 11px;
      color: var(--ink-3);
      display: flex;
      align-items: center;
      gap: 6px;
      transition: var(--t);
      text-decoration: none;
    }

    .ph-more:hover { color: var(--accent); gap: 10px; }

    /* Post rows */
    .pr-row, .cm-row, .ct-row {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 14px 24px;
      border-bottom: 1px solid var(--line);
      transition: var(--t);
    }

    .pr-row:hover, .cm-row:hover, .ct-row:hover { background: var(--bg-page); }

    .pr-thumb {
      width: 56px;
      height: 56px;
      border-radius: var(--r-md);
      flex-shrink: 0;
      background: var(--bg-page);
      border: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .pr-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .pr-name {
      font-size: 14px;
      font-weight: 600;
      color: var(--ink);
      text-decoration: none;
      transition: var(--t);
      display: inline-block;
    }

    .pr-name:hover { color: var(--accent); }

    .pr-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }

    .cat-bdg {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 8px;
      border-radius: 6px;
      background: var(--accent-lt);
      color: var(--accent-dk);
      font-size: 10px;
      font-weight: 600;
    }

    .chip {
      font-family: var(--fm);
      font-size: 10px;
      color: var(--ink-3);
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .edit-btn {
      font-size: 11px;
      font-weight: 600;
      color: var(--ink-3);
      padding: 5px 10px;
      border: 1px solid var(--line);
      border-radius: var(--r-sm);
      background: transparent;
      transition: var(--t);
      cursor: pointer;
      text-decoration: none;
      white-space: nowrap;
    }

    .edit-btn:hover {
      color: var(--accent);
      border-color: var(--accent);
      background: var(--accent-lt);
    }

    /* Comment rows */
    .cm-av {
      width: 32px;
      height: 32px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0;
    }

    .cm-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--ink);
    }

    .cm-time {
      font-family: var(--fm);
      font-size: 10px;
      color: var(--ink-3);
      margin-left: auto;
    }

    .cm-body {
      font-size: 12px;
      color: var(--ink-2);
      line-height: 1.5;
      padding: 8px 12px;
      background: var(--bg-page);
      border-radius: var(--r-sm);
      margin-top: 8px;
    }

    /* Category rows */
    .ct-dot {
      width: 10px;
      height: 10px;
      border-radius: 3px;
      flex-shrink: 0;
    }

    .ct-name {
      font-size: 14px;
      font-weight: 600;
      color: var(--ink);
    }

    .ct-slug {
      font-family: var(--fm);
      font-size: 10px;
      color: var(--ink-3);
    }

    .ct-count {
      font-family: var(--fm);
      font-size: 10px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
      background: var(--bg-page);
      border: 1px solid var(--line);
    }

    /* Quick actions */
    .qa-list { padding: 8px; }

    .qa-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 16px;
      border-radius: var(--r-md);
      transition: var(--t);
      text-decoration: none;
    }

    .qa-item:hover {
      background: var(--accent-lt);
      transform: translateX(4px);
    }

    .qa-ico {
      width: 40px;
      height: 40px;
      border-radius: var(--r-sm);
      background: var(--accent-lt);
      color: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }

    .qa-lbl {
      font-size: 14px;
      font-weight: 600;
      color: var(--ink);
    }

    .qa-sub {
      font-size: 11px;
      color: var(--ink-3);
      margin-top: 2px;
    }

    .qa-arr {
      margin-left: auto;
      color: var(--ink-3);
      font-size: 12px;
      transition: var(--t);
    }

    .qa-item:hover .qa-arr {
      color: var(--accent);
      transform: translateX(4px);
    }

    /* Empty state */
    .empty {
      text-align: center;
      padding: 48px 24px;
      color: var(--ink-3);
    }

    .empty i {
      font-size: 48px;
      margin-bottom: 16px;
      display: block;
      opacity: 0.3;
    }

    /* Footer */
    .site-footer {
      border-top: 1px solid var(--line);
      padding: 20px 32px;
      text-align: center;
      font-size: 13px;
      color: var(--ink-3);
      background: var(--bg-card);
      margin-top: auto;
    }

    /* Responsive */
    @media (max-width: 1200px) {
      .stats { grid-template-columns: repeat(2, 1fr); }
      .row31 { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main { margin-left: 0; }
      .row2 { grid-template-columns: 1fr; }
      .stats { grid-template-columns: 1fr; }
      .content { padding: 20px; }
      .topbar { padding: 0 20px; }
    }

    /* Mobile menu button */
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--ink);
    }

    @media (max-width: 768px) {
      .menu-toggle { display: block; }
    }
  </style>
</head>
<body>

<?php
$user = $_SESSION['user'] ?? ['name' => 'Eleanor', 'username' => 'eleanor', 'role' => 'admin', 'email' => 'admin@cms.com'];
$initial = strtoupper(substr($user['name'] ?? $user['username'] ?? 'U', 0, 1));
$isAdmin = ($user['role'] ?? '') === 'admin';
?>

<div class="shell">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <a class="brand" href="<?= base_url('/') ?>">
        <span class="brand-dot"></span> CMS Studio
      </a>
    </div>

    <nav class="sb-nav">
      <div class="sb-sec">
        <div class="sb-lbl">Overview</div>
        <a href="<?= e(base_url('dashboard')) ?>" class="sb-a active">
          <i class="fas fa-chart-line"></i> Dashboard
          <span class="badge-new">New</span>
        </a>
        <a href="<?= e(base_url('/')) ?>" class="sb-a">
          <i class="fas fa-globe"></i> View Site
        </a>
      </div>
      
      <div class="sb-div"></div>
      
      <div class="sb-sec">
        <div class="sb-lbl">Content</div>
        <a href="<?= e(base_url('posts')) ?>" class="sb-a">
          <i class="fas fa-newspaper"></i> All Posts
          <span class="post-count"><?= number_format($stats['posts'] ?? 0) ?></span>
        </a>
        <a href="<?= e(base_url('posts/create')) ?>" class="sb-a">
          <i class="fas fa-plus-circle"></i> New Post
        </a>
        <a href="<?= e(base_url('categories')) ?>" class="sb-a">
          <i class="fas fa-folder-tree"></i> Categories
        </a>

      </div>
      
      <div class="sb-div"></div>
      
      <div class="sb-sec">
        <div class="sb-lbl">Account</div>
        <a href="<?= e(base_url('profile')) ?>" class="sb-a">
          <i class="fas fa-user-circle"></i> My Profile
        </a>
        <a href="<?= e(base_url('logout')) ?>" class="sb-a danger" onclick="return confirm('Are you sure you want to logout?')">
          <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
      </div>
    </nav>

    <div class="sb-user">
      <div class="sb-av"><?= $initial ?></div>
      <div style="min-width:0; flex:1;">
        <div class="sb-uname"><?= e($user['name'] ?? $user['username'] ?? 'User') ?></div>
        <div class="sb-urole"><?= $isAdmin ? 'Administrator' : 'Author' ?></div>
      </div>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="main">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
      </button>
      <div>
        <div class="tb-title">Welcome back, <?= e(explode(' ', $user['name'] ?? $user['username'] ?? 'User')[0]) ?>!</div>
        <div class="tb-date">
          <i class="far fa-calendar-alt"></i> <?= date('l, F j, Y') ?>
          <span style="margin: 0 8px">•</span>
          <i class="far fa-clock"></i> <?= date('h:i A') ?>
        </div>
      </div>
      <div class="tb-acts">
        <a href="<?= e(base_url('posts/create')) ?>" class="btn btn-primary">
          <i class="fas fa-plus"></i> New Post
        </a>
        <a href="<?= e(base_url('/')) ?>" class="btn btn-outline">
          <i class="fas fa-external-link-alt"></i> View Site
        </a>
      </div>
    </header>

    <div class="content">
      <!-- Stats Cards with Trends -->
      <div class="stats">
        <div class="sc vi" onclick="location.href='<?= base_url('posts') ?>'">
          <div class="sc-top">
            <div class="sc-ico ic-i"><i class="fas fa-newspaper"></i></div>
            <span class="sc-pill pi">+12% this week</span>
          </div>
          <div class="sc-num"><?= number_format($stats['posts'] ?? 0) ?></div>
          <div class="sc-trend trend-up"><i class="fas fa-arrow-up"></i> +3 from last month</div>
          <div class="sc-lbl">Total Posts Published</div>
        </div>
        
        <div class="sc ve" onclick="location.href='<?= base_url('users') ?>'">
          <div class="sc-top">
            <div class="sc-ico ic-e"><i class="fas fa-users"></i></div>
            <span class="sc-pill pe">+5% this week</span>
          </div>
          <div class="sc-num"><?= number_format($stats['users'] ?? 0) ?></div>
          <div class="sc-trend trend-up"><i class="fas fa-arrow-up"></i> +2 new this month</div>
          <div class="sc-lbl">Registered Users</div>
        </div>
        
        <div class="sc va" onclick="location.href='<?= base_url('categories') ?>'">
          <div class="sc-top">
            <div class="sc-ico ic-a"><i class="fas fa-folder"></i></div>
            <span class="sc-pill pa"><?= number_format($stats['categories'] ?? 0) ?> total</span>
          </div>
          <div class="sc-num"><?= number_format($stats['categories'] ?? 0) ?></div>
          <div class="sc-lbl">Content Categories</div>
        </div>
        
        <div class="sc vb" onclick="location.href='<?= base_url('comments') ?>'">
          <div class="sc-top">
            <div class="sc-ico ic-r"><i class="fas fa-comments"></i></div>
            <span class="sc-pill pr"><?= number_format($stats['comments'] ?? 0) ?> total</span>
          </div>
          <div class="sc-"><?= number_format($stats['comments'] ?? 0) ?></div>
          <div class="sc-trend trend-up"><i class="fas fa-arrow-up"></i> +8 this week</div>
          <div class="sc-lbl">User Comments</div>
        </div>
      </div>

      <!-- Recent Posts & Comments -->
      <div class="row2">
        <div class="panel">
          <div class="ph">
            <div class="ph-title">
              <i class="fas fa-clock"></i> Recent Posts
              <span class="badge-count"><?= count($recentPosts ?? []) ?></span>
            </div>
            <a href="<?= e(base_url('posts')) ?>" class="ph-more">
              View all <i class="fas fa-arrow-right"></i>
            </a>
          </div>
          <div class="pb">
            <?php if (!empty($recentPosts)): ?>
              <?php foreach ($recentPosts as $post): ?>
                <div class="pr-row">
                  <div class="pr-thumb">
                    <?php if (!empty($post['image'])): ?>
                      <img src="<?= e(uploads_url($post['image'])) ?>" alt="<?= e($post['title']) ?>">
                    <?php else: ?>
                      <span class="pr-thumb-ico"><i class="fas fa-file-alt"></i></span>
                    <?php endif; ?>
                  </div>
                  <div style="flex:1; min-width:0;">
                    <a href="<?= e(base_url('post/' . $post['slug'])) ?>" class="pr-name"><?= e($post['title']) ?></a>
                    <div class="pr-chips">
                      <span class="cat-bdg">
                        <i class="fas fa-tag"></i><?= e($post['category_name'] ?? 'Uncategorized') ?>
                      </span>
                      <span class="chip">
                        <i class="fas fa-eye"></i> <?= number_format($post['views'] ?? 0) ?> views
                      </span>
                      <span class="chip">
                        <i class="fas fa-calendar"></i> <?= e(format_datetime($post['created_at'])) ?>
                      </span>
                    </div>
                  </div>
                  <a href="<?= e(base_url('posts/' . $post['id'] . '/edit')) ?>" class="edit-btn">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="empty">
                <i class="fas fa-pen-fancy"></i>
                <p>No posts yet. Start writing your first post!</p>
                <a href="<?= base_url('posts/create') ?>" class="btn btn-primary" style="margin-top: 16px;">
                  <i class="fas fa-plus"></i> Create Post
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="panel">
          <div class="ph">
            <div class="ph-title">
              <i class="fas fa-comment-dots"></i> Recent Comments
            </div>
            <a href="<?= e(base_url('comments')) ?>" class="ph-more">
              Manage <i class="fas fa-arrow-right"></i>
            </a>
          </div>
          <div class="pb">
            <?php if (!empty($recentComments)): ?>
              <?php foreach ($recentComments as $comment): ?>
                <?php $ci = strtoupper(substr($comment['username'] ?? 'U', 0, 1)); ?>
                <div class="cm-row">
                  <div class="cm-who" style="display: flex; align-items: center; gap: 10px; width: 100%;">
                    <div class="cm-av"><?= $ci ?></div>
                    <span class="cm-name"><?= e($comment['username'] ?? 'Anonymous') ?></span>
                    <span class="cm-time"><?= e(format_datetime($comment['created_at'] ?? '')) ?></span>
                  </div>
                  <div class="cm-on" style="margin-top: 4px;">
                    on <a href="<?= e(base_url('post/' . ($comment['post_slug'] ?? ''))) ?>">
                      <?= e($comment['post_title'] ?? 'Unknown Post') ?>
                    </a>
                  </div>
                  <div class="cm-body"><?= e(excerpt($comment['body'] ?? '', 100)) ?></div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="empty">
                <i class="fas fa-comment-slash"></i>
                <p>No comments yet. When users comment, they'll appear here.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Categories & Quick Actions -->
      <div class="row31">
        <div class="panel">
          <div class="ph">
            <div class="ph-title">
              <i class="fas fa-tags"></i> Categories
            </div>
            <a href="<?= e(base_url('categories')) ?>" class="ph-more">
              Manage <i class="fas fa-arrow-right"></i>
            </a>
          </div>
          <div class="pb">
            <?php if (!empty($recentCategories)): ?>
              <?php foreach ($recentCategories as $i => $cat): ?>
                <div class="ct-row">
                  <div class="ct-dot sw<?= $i % 5 ?>"></div>
                  <div style="flex:1; min-width:0;">
                    <div class="ct-name"><?= e($cat['name'] ?? 'Unnamed') ?></div>
                    <div class="ct-slug">/<?= e($cat['slug'] ?? '') ?></div>
                  </div>
                  <span class="ct-count"><?= (int)($cat['post_count'] ?? 0) ?> posts</span>
                  <a href="<?= e(base_url('categories/' . ($cat['id'] ?? 0) . '/edit')) ?>" class="edit-btn">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="empty">
                <i class="fas fa-folder-open"></i>
                <p>No categories yet. Create your first category!</p>
                <a href="<?= base_url('categories/create') ?>" class="btn btn-primary" style="margin-top: 16px;">
                  <i class="fas fa-plus"></i> Create Category
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="panel">
          <div class="ph">
            <div class="ph-title">
              <i class="fas fa-bolt"></i> Quick Actions
            </div>
          </div>
          <div class="qa-list">
            <a href="<?= e(base_url('posts/create')) ?>" class="qa-item">
              <div class="qa-ico"><i class="fas fa-plus"></i></div>
              <div>
                <div class="qa-lbl">New Post</div>
                <div class="qa-sub">Create and publish content</div>
              </div>
              <i class="fas fa-chevron-right qa-arr"></i>
            </a>
            <a href="<?= e(base_url('categories/create')) ?>" class="qa-item">
              <div class="qa-ico"><i class="fas fa-folder-plus"></i></div>
              <div>
                <div class="qa-lbl">New Category</div>
                <div class="qa-sub">Organize your content</div>
              </div>
              <i class="fas fa-chevron-right qa-arr"></i>
            </a>
            <a href="<?= e(base_url('posts')) ?>" class="qa-item">
              <div class="qa-ico"><i class="fas fa-list-ul"></i></div>
              <div>
                <div class="qa-lbl">Manage Posts</div>
                <div class="qa-sub">Edit, delete, or update posts</div>
              </div>
              <i class="fas fa-chevron-right qa-arr"></i>
            </a>
            <a href="<?= e(base_url('profile')) ?>" class="qa-item">
              <div class="qa-ico"><i class="fas fa-user-edit"></i></div>
              <div>
                <div class="qa-lbl">Edit Profile</div>
                <div class="qa-sub">Update your personal information</div>
              </div>
              <i class="fas fa-chevron-right qa-arr"></i>
            </a>
            <a href="<?= e(base_url('/')) ?>" class="qa-item">
              <div class="qa-ico"><i class="fas fa-globe"></i></div>
              <div>
                <div class="qa-lbl">View Site</div>
                <div class="qa-sub">See your public website</div>
              </div>
              <i class="fas fa-chevron-right qa-arr"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <footer class="site-footer">
      <div class="footer-content">
        <span>&copy; <?= date('Y') ?> CMS Studio</span>
        <span class="footer-sep">•</span>
        <span>Built with <i class="fas fa-heart" style="color: var(--rose);"></i> by Chanrorn</span>
        <span class="footer-sep">•</span>
        <a href="<?= e(base_url('/')) ?>">Back to site</a>
        <span class="footer-sep">•</span>
        <a href="#" id="refreshData">Refresh Data</a>
      </div>
    </footer>
  </div>
</div>

<script>
// Mobile menu toggle
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

if (menuToggle) {
  menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('open');
  });
}

// Auto-refresh data every 30 seconds (optional)
let autoRefresh = true;
setInterval(() => {
  if (autoRefresh && !document.hidden) {
    fetch(window.location.href, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(response => response.text()).then(html => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');
      const newStats = doc.querySelectorAll('.sc-num');
      const oldStats = document.querySelectorAll('.sc-num');
      
      newStats.forEach((newStat, index) => {
        if (oldStats[index] && oldStats[index].innerHTML !== newStat.innerHTML) {
          oldStats[index].innerHTML = newStat.innerHTML;
          oldStats[index].style.animation = 'pulse 0.5s ease';
          setTimeout(() => {
            if (oldStats[index]) oldStats[index].style.animation = '';
          }, 500);
        }
      });
    }).catch(console.error);
  }
}, 30000);

// Refresh button
document.getElementById('refreshData')?.addEventListener('click', (e) => {
  e.preventDefault();
  location.reload();
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', (e) => {
  if (window.innerWidth <= 768) {
    if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
      sidebar.classList.remove('open');
    }
  }
});

// Add animation to stats cards
document.querySelectorAll('.sc').forEach(card => {
  card.addEventListener('mouseenter', () => {
    card.style.transform = 'translateY(-4px)';
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = 'translateY(0)';
  });
});
</script>

<style>
  .badge-new {
    background: var(--accent);
    color: white;
    font-size: 9px;
    padding: 2px 6px;
    border-radius: 20px;
    margin-left: auto;
    animation: pulse 1.5s ease-in-out infinite;
  }
  
  .post-count {
    background: rgba(255,255,255,0.1);
    padding: 2px 6px;
    border-radius: 20px;
    font-size: 10px;
    margin-left: auto;
  }
  
  .badge-count {
    background: var(--accent-lt);
    color: var(--accent-dk);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 8px;
  }
  
  .footer-content {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
  }
  
  .footer-sep {
    color: var(--ink-3);
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(0.95); }
  }
</style>

</body>
</html>