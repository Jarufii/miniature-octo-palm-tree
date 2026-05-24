<?php
$_sessName = $_GET['_sess'] ?? '';
if (in_array($_sessName, ['UMDC_USER','UMDC_ORG'], true)) {
    session_name($_sessName);
}
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user'])) {
    if (isset($_SESSION['user_id'], $_SESSION['role'])) {
        $_SESSION['user'] = [
            'id'    => (int)$_SESSION['user_id'],
            'name'  => $_SESSION['user_name']  ?? 'User',
            'email' => $_SESSION['user_email'] ?? '',
            'role'  => $_SESSION['role'],
        ];
    } else {
        header('Location: /public/login.php');
        exit;
    }
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$userName     = htmlspecialchars($_SESSION['user']['name']  ?? 'User');
$userEmail    = htmlspecialchars($_SESSION['user']['email'] ?? '');
$userRole     = htmlspecialchars($_SESSION['user']['role']  ?? 'User');
$userInitials = strtoupper(substr($userName, 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UMDC — My Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Space+Grotesk:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="/assets/css/dashboard.css">
<link rel="stylesheet" href="/assets/css/user-dashboard.css">
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
  <div class="sidebar-logo" style="display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:10px">
      <div class="logo-icon">UM</div>
      <div class="logo-text"><strong>UMDC</strong><span>User Portal</span></div>
    </div>
    <button class="sidebar-close-btn" id="sidebar-close-btn" onclick="closeSidebar()" aria-label="Close menu"
      style="display:none;align-items:center;justify-content:center;width:30px;height:30px;background:var(--bg-card);border:1px solid var(--border);border-radius:6px;color:var(--text-secondary);cursor:pointer;flex-shrink:0">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>

  <div class="sidebar-user-card">
    <div class="avatar-lg"><?= $userInitials ?></div>
    <div class="user-name"><?= $userName ?></div>
    <div class="user-email"><?= $userEmail ?: 'No email set' ?></div>
    <div class="user-badge">
      <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
      Verified Donor
    </div>
  </div>

  <div class="sidebar-stats">
    <div class="sidebar-stat">
      <div class="s-val" id="sb-total">—</div>
      <div class="s-lbl">Donations</div>
    </div>
    <div class="sidebar-stat">
      <div class="s-val" id="sb-amount">—</div>
      <div class="s-lbl">Total ₱</div>
    </div>
  </div>

  <nav>
    <div class="nav-section">
      <div class="nav-label">Navigation</div>
      <a href="javascript:void(0)" class="nav-item active" data-section="overview" onclick="nav(this,'overview');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Overview
      </a>
      <a href="javascript:void(0)" class="nav-item" data-section="campaigns" onclick="nav(this,'campaigns');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        Browse Campaigns
      </a>
      <a href="javascript:void(0)" class="nav-item" data-section="my-donations" onclick="nav(this,'my-donations');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        My Donations
      </a>
      <a href="javascript:void(0)" class="nav-item" data-section="analytics" onclick="nav(this,'analytics');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        Analytics
      </a>
      <a href="javascript:void(0)" class="nav-item" data-section="notifications" onclick="nav(this,'notifications');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        Notifications
        <span class="badge badge-red" style="margin-left:auto;font-size:10px;padding:1px 7px" id="notif-count">3</span>
      </a>
      <a href="javascript:void(0)" class="nav-item" data-section="profile" onclick="nav(this,'profile');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        My Profile
      </a>
    </div>
    <div class="nav-section">
      <div class="nav-label">Resources</div>
      <a href="javascript:void(0)" class="nav-item" data-section="transparency" onclick="nav(this,'transparency');return false;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Transparency
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="avatar-sm"><?= $userInitials ?></div>
    <div class="user-info"><strong><?= $userName ?></strong><span><?= $userRole ?></span></div>
    <a href="/Auth/logout.php" class="logout-btn" title="Logout">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</aside>

<!-- ═══ MAIN ═══ -->
<main class="main">

  <!-- Top Bar -->
  <div class="topbar">
    <div class="topbar-left">
      <button class="hamburger" id="hamburger-btn" onclick="toggleSidebar()" aria-label="Toggle menu">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-breadcrumb">UMDC &rsaquo; <span id="topbar-title">Overview</span></div>
    </div>
    <div class="topbar-right">
      <div class="topbar-search">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="global-search" placeholder="Search campaigns…" oninput="filterCampaigns(this.value)">
      </div>
      <button class="notif-btn" onclick="nav(document.querySelector('[data-section=notifications]'),'notifications')">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-dot" id="notif-indicator"></span>
      </button>
    </div>
  </div>

  <!-- ── OVERVIEW ── -->
  <div id="section-overview" class="page active">
    <div class="page-body">
      <div class="welcome-banner">
        <div class="welcome-text">
          <h2>Welcome back, <span class="highlight"><?= explode(' ', $userName)[0] ?></span> 👋</h2>
          <p>Here's a summary of your activity. Your generosity makes a real difference.</p>
        </div>
        <div class="welcome-actions">
          <button class="btn btn-secondary" onclick="nav(document.querySelector('[data-section=my-donations]'),'my-donations')">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            My Donations
          </button>
          <button class="btn btn-primary" onclick="nav(document.querySelector('[data-section=campaigns]'),'campaigns')">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            Browse Campaigns
          </button>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="quick-stats">
        <div class="qstat-card">
          <div class="qstat-icon orange">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </div>
          <div class="qstat-body">
            <div class="qstat-val" id="stat-total-amount">₱0</div>
            <div class="qstat-lbl">Total Donated</div>
            <div class="qstat-sub" id="stat-total-sub">Loading…</div>
          </div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon green">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7m0 0a2 2 0 0 0 2-2V3H10v2a2 2 0 0 0 2 2z"/></svg>
          </div>
          <div class="qstat-body">
            <div class="qstat-val" id="stat-donation-count">0</div>
            <div class="qstat-lbl">Donations Made</div>
            <div class="qstat-sub" id="stat-count-sub">Across all types</div>
          </div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon blue">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          </div>
          <div class="qstat-body">
            <div class="qstat-val" id="stat-campaigns">0</div>
            <div class="qstat-lbl">Campaigns Supported</div>
            <div class="qstat-sub">Unique campaigns</div>
          </div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon purple">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
          </div>
          <div class="qstat-body">
            <div class="qstat-val" id="stat-impact">0%</div>
            <div class="qstat-lbl">Completion Rate</div>
            <div class="qstat-sub">Approved donations</div>
          </div>
        </div>
      </div>

      <!-- Recent + Achievements -->
      <div class="two-col-wide">
        <div class="sec-card">
          <div class="sec-card-header">
            <div><h3>Recent Donations</h3><p>Your latest giving activity</p></div>
            <button class="btn btn-ghost btn-sm" onclick="nav(document.querySelector('[data-section=my-donations]'),'my-donations')">View all →</button>
          </div>
          <div class="activity-list" id="recent-donations-list">
            <div style="padding:20px"><div class="skeleton" style="height:40px;margin-bottom:10px"></div><div class="skeleton" style="height:40px;margin-bottom:10px"></div><div class="skeleton" style="height:40px"></div></div>
          </div>
        </div>

        <div class="sec-card">
          <div class="sec-card-header">
            <div><h3>Achievements</h3><p>Your donor milestones</p></div>
          </div>
          <div class="sec-card-body">
            <div class="achievements-grid" id="achievements-grid">
              <!-- populated by JS -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── CAMPAIGNS ── -->
  <div id="section-campaigns" class="page">
    <div class="page-body">
      <div class="page-header" style="margin-bottom:20px">
        <h1>Browse Campaigns</h1>
        <p>Support causes that matter to you.</p>
      </div>

      <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;flex-wrap:wrap">
        <button class="filter-pill active" onclick="setCampaignFilter('all',this)">All</button>
        <button class="filter-pill" onclick="setCampaignFilter('active',this)">Active</button>
        <button class="filter-pill" onclick="setCampaignFilter('urgent',this)">Urgent</button>
        <div class="topbar-search" style="width:220px;margin-left:auto">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" placeholder="Search campaigns…" oninput="filterCampaigns(this.value)">
        </div>
      </div>

      <div class="campaigns-grid" id="campaign-list">
        <?php for($i=0;$i<3;$i++): ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:20px">
          <div class="skeleton" style="height:14px;width:60%;margin-bottom:8px"></div>
          <div class="skeleton" style="height:18px;width:80%;margin-bottom:6px"></div>
          <div class="skeleton" style="height:12px;margin-bottom:4px"></div>
          <div class="skeleton" style="height:12px;width:70%;margin-bottom:14px"></div>
          <div class="skeleton" style="height:6px;border-radius:99px;margin-bottom:14px"></div>
          <div class="skeleton" style="height:34px;border-radius:8px"></div>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <!-- ── MY DONATIONS ── -->
  <div id="section-my-donations" class="page">
    <div class="page-body">
      <div class="page-header" style="margin-bottom:20px">
        <h1>My Donations</h1>
        <p>Your full donation history and receipts.</p>
      </div>

      <div class="sec-card">
        <div class="table-filter-row">
          <button class="filter-pill active" onclick="setDonFilter('all',this)">All</button>
          <button class="filter-pill" onclick="setDonFilter('completed',this)">Approved</button>
          <button class="filter-pill" onclick="setDonFilter('pending',this)">Pending</button>
          <button class="filter-pill" onclick="setDonFilter('failed',this)">Failed</button>
          <div class="topbar-search table-search-wrap">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" placeholder="Search…" oninput="filterDonations(this.value)">
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th style="padding:12px 16px">ID</th>
                <th>Campaign</th>
                <th>Type</th>
                <th>Amount / Item</th>
                <th>Date</th>
                <th>Status</th>
                <th>Receipt</th>
              </tr>
            </thead>
            <tbody id="donation-table">
              <?php
              try {
                  require_once __DIR__ . '/../Config/db.php';
                  $pdo = db();
                  $myDonations = $pdo->prepare("
                      SELECT d.donation_id, c.title AS campaign, d.amount, d.donation_type, d.status, d.created_at,
                             i.item_name, i.quantity, d.service_description, r.receipt_number
                      FROM donations d
                      LEFT JOIN campaigns c ON c.campaign_id = d.campaign_id
                      LEFT JOIN item_donations i ON d.donation_id = i.donation_id
                      LEFT JOIN receipts r ON d.donation_id = r.donation_id
                      WHERE d.user_id = ?
                      ORDER BY d.created_at DESC LIMIT 50
                  ");
                  $myDonations->execute([$_SESSION['user']['id']]);
                  $donRows = $myDonations->fetchAll(PDO::FETCH_ASSOC);
                  if (empty($donRows)): ?>
                  <tr><td colspan="7" style="text-align:center;padding:48px 20px;color:var(--text-muted)">
                    <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px;display:block;opacity:0.3"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    No donations yet. <a href="#" onclick="nav(document.querySelector('[data-section=campaigns]'),'campaigns')" style="color:var(--accent)">Browse campaigns</a> to get started!
                  </td></tr>
                  <?php else: foreach ($donRows as $dr):
                      $dBadge = match($dr['status']) { 'completed'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red',default=>'badge-gray' };
                      $dLabel = $dr['status'] === 'completed' ? 'Approved' : ucfirst($dr['status']);
                      $donAmt = $dr['donation_type']==='cash'
                          ? '₱'.number_format($dr['amount'],2)
                          : ($dr['donation_type']==='item' ? htmlspecialchars($dr['item_name']??'—').' × '.($dr['quantity']??1) : 'Service');
                      ?>
                  <tr data-status="<?= htmlspecialchars($dr['status']) ?>" data-search="<?= strtolower(htmlspecialchars($dr['campaign']??'')) ?>">
                      <td style="padding:12px 16px;font-size:12px;font-family:monospace;color:var(--text-muted)">#DN<?= str_pad($dr['donation_id'],5,'0',STR_PAD_LEFT) ?></td>
                      <td style="font-size:13.5px"><?= htmlspecialchars($dr['campaign'] ?? '—') ?></td>
                      <td><span class="badge badge-gray" style="text-transform:capitalize"><?= htmlspecialchars($dr['donation_type']) ?></span></td>
                      <td style="font-weight:600;color:var(--text-primary)"><?= $donAmt ?></td>
                      <td style="color:var(--text-muted);font-size:12.5px"><?= date('M j, Y', strtotime($dr['created_at'])) ?></td>
                      <td><span class="badge <?= $dBadge ?>"><?= $dLabel ?></span></td>
                      <td>
                        <?php if($dr['receipt_number']): ?>
                        <a href="/receipts/generate.php?id=<?= $dr['donation_id'] ?>" class="btn btn-ghost btn-sm" style="font-size:11.5px">
                          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                          Receipt
                        </a>
                        <?php else: ?>
                        <span style="color:var(--text-muted);font-size:12px">—</span>
                        <?php endif; ?>
                      </td>
                  </tr>
                  <?php endforeach; endif; ?>
              <?php } catch (Throwable $e) { ?>
                  <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text-muted)">Unable to load donations.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ── ANALYTICS ── -->
  <div id="section-analytics" class="page">
    <div class="page-body">
      <div class="page-header" style="margin-bottom:20px">
        <h1>Analytics</h1>
        <p>Visualize your donation history and giving patterns.</p>
      </div>

      <!-- Filter bar -->
      <div class="analytics-filter-bar">
        <button class="filter-pill active" onclick="setAnalyticsPeriod('1d',this)">1 Day</button>
        <button class="filter-pill" onclick="setAnalyticsPeriod('7d',this)">7 Days</button>
        <button class="filter-pill" onclick="setAnalyticsPeriod('1m',this)">1 Month</button>
        <button class="filter-pill" onclick="setAnalyticsPeriod('3m',this)">3 Months</button>
        <button class="filter-pill" onclick="setAnalyticsPeriod('1y',this)">1 Year</button>
        <button class="filter-pill" onclick="setAnalyticsPeriod('all',this)">All Time</button>
        <button class="filter-pill" onclick="toggleCustomRange()" id="custom-range-btn">Custom ⋯</button>
      </div>

      <!-- Custom range row (hidden by default) -->
      <div class="custom-range-row" id="custom-range-row" style="display:none">
        <label>From</label>
        <input type="date" id="range-from" onchange="applyCustomRange()">
        <label>To</label>
        <input type="date" id="range-to" onchange="applyCustomRange()">
        <button class="btn btn-primary btn-sm" onclick="applyCustomRange()">Apply</button>
        <button class="btn btn-secondary btn-sm" onclick="toggleCustomRange()">Cancel</button>
      </div>

      <!-- Main chart card -->
      <div class="sec-card" style="margin-bottom:20px">
        <div class="sec-card-header">
          <div><h3 id="chart-period-label">Donation Activity</h3><p id="chart-period-sub">Loading…</p></div>
          <div class="chart-type-btns">
            <button class="chart-type-btn active" onclick="setChartType('bar',this)">Bar</button>
            <button class="chart-type-btn" onclick="setChartType('line',this)">Line</button>
            <button class="chart-type-btn" onclick="setChartType('area',this)">Area</button>
          </div>
        </div>
        <div class="sec-card-body">
          <div class="chart-canvas-wrap">
            <canvas id="donation-chart"></canvas>
          </div>
          <div class="chart-summary-row">
            <div class="chart-summary-card">
              <div class="cs-val" id="cs-total">₱0</div>
              <div class="cs-lbl">Total in Period</div>
            </div>
            <div class="chart-summary-card">
              <div class="cs-val" id="cs-count">0</div>
              <div class="cs-lbl">Donations</div>
            </div>
            <div class="chart-summary-card">
              <div class="cs-val" id="cs-avg">₱0</div>
              <div class="cs-lbl">Avg per Donation</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Breakdown row -->
      <div class="two-col">
        <div class="sec-card">
          <div class="sec-card-header"><div><h3>By Donation Type</h3><p>Breakdown of how you give</p></div></div>
          <div class="sec-card-body">
            <div class="chart-canvas-wrap" style="height:200px">
              <canvas id="type-chart"></canvas>
            </div>
            <div id="type-breakdown" class="breakdown-grid" style="margin-top:16px"></div>
          </div>
        </div>
        <div class="sec-card">
          <div class="sec-card-header"><div><h3>By Status</h3><p>Approval breakdown</p></div></div>
          <div class="sec-card-body">
            <div class="chart-canvas-wrap" style="height:200px">
              <canvas id="status-chart"></canvas>
            </div>
            <div id="status-breakdown" class="breakdown-grid" style="margin-top:16px"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── NOTIFICATIONS ── -->
  <div id="section-notifications" class="page">
    <div class="page-body">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div class="page-header" style="margin:0">
          <h1>Notifications</h1>
          <p>Updates on your donations and campaigns.</p>
        </div>
        <button class="btn btn-secondary" onclick="markAllRead()">Mark all read</button>
      </div>
      <div class="sec-card">
        <div class="notif-list" id="notif-list">
          <!-- populated by JS -->
        </div>
      </div>
    </div>
  </div>

  <!-- ── TRANSPARENCY ── -->
  <div id="section-transparency" class="page">
    <div class="page-body">
      <div class="page-header" style="margin-bottom:20px">
        <h1>Platform Transparency</h1>
        <p>Public ledger of all donations and campaign fund usage.</p>
      </div>
      <div class="quick-stats" id="transparency-stats" style="margin-bottom:24px">
        <div class="qstat-card">
          <div class="qstat-icon orange"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
          <div><div class="qstat-val" id="tr-total-donations">—</div><div class="qstat-lbl">Total Donations</div></div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon green"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <div><div class="qstat-val" id="tr-total-donors">—</div><div class="qstat-lbl">Total Donors</div></div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon" style="background:var(--blue-bg);color:var(--blue)"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
          <div><div class="qstat-val" id="tr-active-campaigns">—</div><div class="qstat-lbl">Active Campaigns</div></div>
        </div>
        <div class="qstat-card">
          <div class="qstat-icon" style="background:var(--purple-bg);color:var(--purple)"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
          <div><div class="qstat-val" id="tr-successful-campaigns">—</div><div class="qstat-lbl">Completed</div></div>
        </div>
      </div>
      <div class="sec-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
          <h3 style="font-size:15px;font-weight:600">Public Ledger — Recent Transactions</h3>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>Transaction Hash</th><th>Campaign</th><th>Amount</th><th>Date</th><th>Verify</th></tr></thead>
            <tbody id="transparency-ledger"><tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">Loading…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ── PROFILE ── -->
  <div id="section-profile" class="page">
    <div class="page-body">
      <div class="page-header" style="margin-bottom:20px">
        <h1>My Profile</h1>
        <p>Manage your personal information.</p>
      </div>

      <div class="profile-header-card">
        <div class="avatar-upload-wrap" onclick="document.getElementById('avatar-file-input').click()" title="Click to change photo">
          <div class="profile-avatar" id="profile-avatar-display">
            <span id="profile-avatar-initials"><?= $userInitials ?></span>
          </div>
          <div class="avatar-upload-overlay">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            Change Photo
          </div>
          <div class="avatar-upload-progress" id="avatar-progress">Uploading…</div>
        </div>
        <input type="file" id="avatar-file-input" accept="image/jpeg,image/png,image/webp,image/gif" onchange="handleAvatarUpload(this)">
        <div class="profile-info">
          <h2><?= $userName ?></h2>
          <div class="profile-email"><?= $userEmail ?: 'No email set' ?></div>
          <div class="profile-joined">Member since <span id="profile-joined">—</span></div>
        </div>
        <div class="profile-stats">
          <div class="profile-stat">
            <div class="ps-val" id="ps-total">—</div>
            <div class="ps-lbl">Total Donated</div>
          </div>
          <div class="profile-stat">
            <div class="ps-val" id="ps-count">—</div>
            <div class="ps-lbl">Donations</div>
          </div>
          <div class="profile-stat">
            <div class="ps-val" id="ps-campaigns">—</div>
            <div class="ps-lbl">Campaigns</div>
          </div>
        </div>
      </div>

      <div class="two-col">
        <div class="sec-card">
          <div class="sec-card-header"><div><h3>Personal Information</h3><p>Update your account details</p></div></div>
          <div class="sec-card-body">
            <form id="profile-form" onsubmit="updateProfile(event)">
              <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
              <div class="profile-form-grid">
                <div class="form-group">
                  <label class="form-label">First Name</label>
                  <input type="text" name="first_name" id="pf-first" class="form-input" placeholder="First name" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Last Name</label>
                  <input type="text" name="last_name" id="pf-last" class="form-input" placeholder="Last name" required>
                </div>
                <div class="form-group full">
                  <label class="form-label">Email Address</label>
                  <input type="email" name="email" id="pf-email" class="form-input" placeholder="your@email.com" required>
                </div>
                <div class="form-group full">
                  <label class="form-label">Role</label>
                  <input type="text" class="form-input" value="<?= $userRole ?>" disabled>
                </div>
              </div>
              <div style="display:flex;justify-content:flex-end;margin-top:6px">
                <button type="submit" class="btn btn-primary" id="save-profile-btn">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                  Save Changes
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="sec-card">
          <div class="sec-card-header"><div><h3>Account Security</h3><p>Keep your account safe</p></div></div>
          <div class="sec-card-body">
            <div style="display:flex;flex-direction:column;gap:14px">
              <div style="padding:14px;background:var(--bg-base);border:1px solid var(--border);border-radius:8px">
                <div style="font-size:13px;font-weight:600;margin-bottom:4px">Password</div>
                <div style="font-size:12px;color:var(--text-secondary)">Last changed: unknown</div>
                <button class="btn btn-secondary btn-sm" style="margin-top:10px" onclick="showToast('info','Coming Soon','Password change will be available soon.')">
                  Change Password
                </button>
              </div>
              <div style="padding:14px;background:var(--bg-base);border:1px solid var(--border);border-radius:8px">
                <div style="font-size:13px;font-weight:600;margin-bottom:4px">Two-Factor Authentication</div>
                <div style="font-size:12px;color:var(--text-secondary)">Add an extra layer of security</div>
                <button class="btn btn-secondary btn-sm" style="margin-top:10px" onclick="showToast('info','Coming Soon','2FA setup will be available soon.')">
                  Enable 2FA
                </button>
              </div>
              <div style="padding:14px;background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.15);border-radius:8px">
                <div style="font-size:13px;font-weight:600;margin-bottom:4px;color:var(--red)">Danger Zone</div>
                <div style="font-size:12px;color:var(--text-secondary)">Irreversible account actions</div>
                <button class="btn btn-sm" style="margin-top:10px;background:rgba(239,68,68,0.1);color:var(--red);border:1px solid rgba(239,68,68,0.25)" onclick="showToast('error','Contact Support','Please contact support to delete your account.')">
                  Delete Account
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</main>

<!-- ═══ DONATE MODAL ═══ -->
<div class="modal-backdrop" id="donate-modal">
  <div class="modal">
    <div class="modal-header">
      <div>
        <h3>Make a Donation</h3>
        <div style="font-size:12px;color:var(--text-secondary);margin-top:2px">Your contribution helps make a difference</div>
      </div>
      <button class="modal-close" onclick="closeModal()">×</button>
    </div>
    <div class="modal-body">
      <div class="modal-campaign-info">
        <div class="mc-label">Donating to</div>
        <div class="mc-title" id="mc-title">—</div>
        <div class="mc-progress" id="mc-progress"></div>
      </div>

      <div class="type-tabs">
        <button class="type-tab active" onclick="setDonType('cash',this)">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          Cash
        </button>
        <button class="type-tab" onclick="setDonType('item',this)">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7"/></svg>
          Item
        </button>
        <button class="type-tab" onclick="setDonType('service',this)">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
          Service
        </button>
      </div>

      <!-- Cash -->
      <div id="cash-fields">
        <label class="form-label2">Quick Amount</label>
        <div class="amount-presets">
          <button class="amount-btn" onclick="setAmount(100)">₱100</button>
          <button class="amount-btn" onclick="setAmount(250)">₱250</button>
          <button class="amount-btn" onclick="setAmount(500)">₱500</button>
          <button class="amount-btn" onclick="setAmount(1000)">₱1K</button>
        </div>
        <label class="form-label2">Custom Amount (₱)</label>
        <input type="number" class="form-control" id="donate-amount" min="10" step="0.01" placeholder="Enter amount (min ₱10)" oninput="clearPresets()">
      </div>

      <!-- Item -->
      <div id="item-fields" style="display:none">
        <label class="form-label2">Item Name</label>
        <input type="text" class="form-control" id="item-name" placeholder="e.g. Winter jackets, canned goods">
        <label class="form-label2">Quantity</label>
        <input type="number" class="form-control" id="item-qty" min="1" value="1" placeholder="1">
        <label class="form-label2">Description (optional)</label>
        <textarea class="form-control" id="item-desc" rows="2" placeholder="Condition, size, brand, etc."></textarea>
      </div>

      <!-- Service -->
      <div id="service-fields" style="display:none">
        <label class="form-label2">Service Description</label>
        <textarea class="form-control" id="service-desc" rows="3" placeholder="Describe the service you are offering (skills, labor, expertise…)"></textarea>
      </div>

      <div class="confirm-check-row">
        <input type="checkbox" id="confirm-check">
        <label for="confirm-check">I confirm this donation is genuine and I understand it will be recorded for transparency purposes.</label>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" id="submit-donate-btn" onclick="submitDonation()">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        Confirm Donation
      </button>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-wrap" id="toast-wrap"></div>

<script>
const CSRF = '<?= $_SESSION["csrf_token"] ?>';
</script>
<script src="/assets/js/user-dashboard.js"></script>
<!-- ═══ BOTTOM NAV (mobile) ═══ -->
<nav class="bottom-nav" id="bottom-nav">
  <button class="bottom-nav-btn active" data-bnav="overview" onclick="navMobile(this,'overview')">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    Home
  </button>
  <button class="bottom-nav-btn" data-bnav="campaigns" onclick="navMobile(this,'campaigns')">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    Campaigns
  </button>
  <button class="bottom-nav-btn" data-bnav="my-donations" onclick="navMobile(this,'my-donations')">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    Donations
  </button>
  <button class="bottom-nav-btn" data-bnav="notifications" onclick="navMobile(this,'notifications')">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    <span class="bnav-dot" id="bnav-notif-dot"></span>
    Alerts
  </button>
  <button class="bottom-nav-btn" data-bnav="profile" onclick="navMobile(this,'profile')">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    Profile
  </button>
</nav>

</body>
</html>
