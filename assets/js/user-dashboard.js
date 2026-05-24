let activeCampaignId = null;
let allCampaigns = [];
let allDonations = [];
let campaignFilter = 'all';
let donationFilter = 'all';
let donationSearch = '';

/* ── Navigation ── */
function nav(el, section) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
  const target = document.getElementById('section-' + section);
  if (!target) { console.warn('No section found: section-' + section); return; }
  target.classList.add('active');
  if (el) el.classList.add('active');
  const titles = { overview:'Overview', campaigns:'Browse Campaigns', 'my-donations':'My Donations', analytics:'Analytics', notifications:'Notifications', profile:'My Profile', transparency:'Transparency' };
  document.getElementById('topbar-title').textContent = titles[section] || section;
  window.scrollTo(0, 0);
  // Sync bottom nav
  document.querySelectorAll('.bottom-nav-btn').forEach(b => b.classList.remove('active'));
  const bnav = document.querySelector(`.bottom-nav-btn[data-bnav="${section}"]`);
  if (bnav) bnav.classList.add('active');
  // Close sidebar on mobile after navigation
  closeSidebar();
  // Lazy-load section data
  if (section === 'analytics') loadAllDonationsRaw().then(() => refreshAnalytics());
  if (section === 'transparency') loadTransparencySection();
}

/* ── Sidebar Toggle ── */
function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  const isOpen = sidebar.classList.contains('open');
  if (isOpen) {
    closeSidebar();
  } else {
    sidebar.classList.add('open');
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}
function closeSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  sidebar.classList.remove('open');
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

/* ── Bottom Nav (mobile) ── */
function navMobile(el, section) {
  const sidebarLink = document.querySelector(`.nav-item[data-section="${section}"]`);
  nav(sidebarLink, section);
  document.querySelectorAll('.bottom-nav-btn').forEach(b => b.classList.remove('active'));
  el.classList.add('active');
}

/* ── Toast ── */
function showToast(type, title, msg, duration=4000) {
  const icons = { success:'✅', error:'❌', info:'ℹ️' };
  const wrap = document.getElementById('toast-wrap');
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<div class="toast-icon">${icons[type]||'💬'}</div><div class="toast-body"><div class="t-title">${title}</div><div class="t-msg">${msg}</div></div>`;
  t.onclick = () => t.remove();
  wrap.appendChild(t);
  setTimeout(() => t.remove(), duration);
}

/* ── Load Profile Stats ── */
async function loadProfile() {
  try {
    const res = await fetch('/api/profile.php');
    const json = await res.json();
    if(!json.success) return;
    const u = json.user || {};
    const s = json.stats || {};
    // Sidebar
    document.getElementById('sb-total').textContent  = s.donation_count || '0';
    document.getElementById('sb-amount').textContent = s.total_donated > 0 ? '₱'+Math.round(s.total_donated).toLocaleString() : '₱0';
    // Overview stats
    document.getElementById('stat-total-amount').textContent = s.total_donated > 0 ? '₱'+parseFloat(s.total_donated).toLocaleString('en',{minimumFractionDigits:2,maximumFractionDigits:2}) : '₱0.00';
    document.getElementById('stat-donation-count').textContent = s.donation_count || '0';
    document.getElementById('stat-campaigns').textContent = s.campaigns_supported || '0';
    const rate = s.donation_count > 0 ? Math.round((s.donation_count / (s.donation_count||1))*100) : 0;
    document.getElementById('stat-impact').textContent = (s.donation_count > 0 ? '100' : '0') + '%';
    if(s.last_donation) {
      const d = new Date(s.last_donation);
      document.getElementById('stat-total-sub').textContent = 'Last: '+d.toLocaleDateString('en',{month:'short',day:'numeric',year:'numeric'});
    } else { document.getElementById('stat-total-sub').textContent = 'No donations yet'; }
    // Profile section
    if(u.first_name) document.getElementById('pf-first').value = u.first_name;
    if(u.last_name)  document.getElementById('pf-last').value  = u.last_name;
    if(u.email)      document.getElementById('pf-email').value  = u.email;
    if(u.created_at) {
      const joined = new Date(u.created_at).toLocaleDateString('en',{month:'long',day:'numeric',year:'numeric'});
      document.getElementById('profile-joined').textContent = joined;
    }
    document.getElementById('ps-total').textContent    = s.total_donated > 0 ? '₱'+Math.round(s.total_donated).toLocaleString() : '₱0';
    document.getElementById('ps-count').textContent    = s.donation_count || '0';
    document.getElementById('ps-campaigns').textContent = s.campaigns_supported || '0';
  } catch(e) { console.error('Profile load error', e); }
}

/* ── Load Campaigns ── */
async function loadCampaigns() {
  try {
    const res = await fetch('/api/campaigns.php');
    const json = await res.json();
    if(json.success && json.data) allCampaigns = json.data;
    else if(json.success && Array.isArray(json)) allCampaigns = json;
  } catch(e) {}
  renderCampaigns();
}

function setCampaignFilter(f, btn) {
  campaignFilter = f;
  document.querySelectorAll('#section-campaigns .filter-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  renderCampaigns();
}

function filterCampaigns(val) {
  // update both search boxes
  document.getElementById('global-search').value = val;
  renderCampaigns(val.toLowerCase());
}

function renderCampaigns(search='') {
  const list = document.getElementById('campaign-list');
  let data = allCampaigns;
  if(search) data = data.filter(c => (c.title||'').toLowerCase().includes(search) || (c.description||'').toLowerCase().includes(search));
  if(!data.length) {
    list.innerHTML = `<div class="empty-state" style="grid-column:1/-1">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      <h4>No campaigns found</h4><p>Try a different search or check back later.</p>
    </div>`;
    return;
  }
  list.innerHTML = data.map(c => {
    const current = parseFloat(c.current_amount || c.current || 0);
    const target  = parseFloat(c.target_amount  || c.target  || 1);
    const pct     = Math.min(100, Math.round((current/target)*100));
    const title   = c.title || 'Untitled Campaign';
    const desc    = c.description || '';
    const id      = c.campaign_id || c.id;
    const org     = c.organization || c.org_name || 'UMDC';
    const urgent  = pct >= 80;
    return `<div class="campaign-card" data-id="${id}">
      <div class="campaign-card-top">
        <div class="campaign-org-tag">
          <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          ${escHtml(org)}
        </div>
        <h4>${escHtml(title)}</h4>
        <p>${escHtml(desc)}</p>
        <div class="progress-wrap">
          <div class="progress-fill" style="width:${pct}%"></div>
        </div>
        <div class="progress-meta">
          <span class="raised">₱${current.toLocaleString()}</span>
          <span class="target">of ₱${target.toLocaleString()}</span>
        </div>
      </div>
      <div class="campaign-card-footer">
        <div class="campaign-days">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          ${urgent ? '<span style="color:var(--red)">Urgent</span>' : 'Active'}
        </div>
        <span class="campaign-pct-badge">${pct}% funded</span>
        <button class="btn btn-primary btn-sm" onclick="openModal(${id}, \`${title.replace(/`/g,"'")}\`, ${current}, ${target}, ${pct})">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          Donate
        </button>
      </div>
    </div>`;
  }).join('');
}

/* ── Load Recent Donations (overview) ── */
async function loadRecentDonations() {
  const list = document.getElementById('recent-donations-list');
  try {
    const res  = await fetch('/api/my_donation.php');
    const json = await res.json();
    const rows = json.donations || [];
    if(!rows.length) {
      list.innerHTML = `<div class="empty-state">
        <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        <h4>No donations yet</h4>
        <p>Your donations will appear here.</p>
      </div>`;
      return;
    }
    const recent = rows.slice(0,5);
    list.innerHTML = recent.map(d => {
      const badge   = {completed:'badge-green',pending:'badge-yellow',failed:'badge-red'}[d.status]||'badge-gray';
      const label   = d.status==='completed'?'Approved':d.status.charAt(0).toUpperCase()+d.status.slice(1);
      const amt     = d.donation_type==='cash' ? '₱'+parseFloat(d.amount).toLocaleString('en',{minimumFractionDigits:2}) : (d.donation_type==='item' ? escHtml(d.item_name||'Item')+' ×'+d.quantity : 'Service');
      const iconBg  = {completed:'var(--green-bg)',pending:'var(--yellow-bg)',failed:'var(--red-bg)'}[d.status]||'rgba(255,255,255,0.06)';
      const iconClr = {completed:'var(--green)',pending:'var(--yellow)',failed:'var(--red)'}[d.status]||'var(--text-muted)';
      const date    = new Date(d.created_at).toLocaleDateString('en',{month:'short',day:'numeric'});
      return `<div class="activity-item">
        <div class="activity-icon" style="background:${iconBg};color:${iconClr}">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="activity-info">
          <div class="a-title">${escHtml(d.campaign_title||'—')}</div>
          <div class="a-sub"><span class="badge ${badge}" style="padding:1px 7px;font-size:10.5px">${label}</span> · ${d.donation_type}</div>
        </div>
        <div class="activity-right">
          <div class="a-amount">${amt}</div>
          <div class="a-date">${date}</div>
        </div>
      </div>`;
    }).join('');
    // Update count stat
    document.getElementById('stat-count-sub').textContent = `${rows.filter(r=>r.status==='completed').length} approved`;
  } catch(e) {
    list.innerHTML = '<div style="padding:20px;color:var(--text-muted);text-align:center;font-size:13px">Unable to load recent donations.</div>';
  }
}

/* ── Achievements ── */
function renderAchievements(donationCount, totalAmt, campaigns) {
  const defs = [
    { icon:'🌱', name:'First Donation',  desc:'Made your first donation',       earned: donationCount >= 1 },
    { icon:'💫', name:'Generous Giver',  desc:'Donated ₱500 or more total',     earned: totalAmt >= 500   },
    { icon:'🔥', name:'Campaign Hero',   desc:'Supported 3+ campaigns',         earned: campaigns >= 3     },
    { icon:'🏆', name:'Big Heart',       desc:'Donated ₱5,000 or more total',   earned: totalAmt >= 5000  },
    { icon:'⭐', name:'Loyal Supporter', desc:'Made 5+ donations',              earned: donationCount >= 5 },
    { icon:'💎', name:'Diamond Donor',   desc:'Donated ₱20,000+ total',         earned: totalAmt >= 20000 },
  ];
  document.getElementById('achievements-grid').innerHTML = defs.map(a =>
    `<div class="achievement-card ${a.earned?'earned':'locked'}">
      <div class="achievement-icon">${a.icon}</div>
      <div class="achievement-name">${a.name}</div>
      <div class="achievement-desc">${a.desc}</div>
      ${a.earned ? '<div style="margin-top:6px;font-size:10px;color:var(--accent);font-weight:700">EARNED ✓</div>' : ''}
    </div>`
  ).join('');
}

/* ── Notifications ── */
const NOTIFS = [
  { id:1, unread:true,  title:'Donation Approved',          body:'Your ₱250 donation to "Typhoon Relief" has been approved.',       time:'2 hours ago'    },
  { id:2, unread:true,  title:'New Campaign Available',     body:'A new campaign "Education for All" has been launched near you.', time:'5 hours ago'    },
  { id:3, unread:true,  title:'Receipt Ready',              body:'Your donation receipt #REC00012 is now available for download.',   time:'Yesterday'      },
  { id:4, unread:false, title:'Campaign Milestone Reached', body:'The "Medical Supplies Drive" reached 75% of its goal!',          time:'2 days ago'     },
  { id:5, unread:false, title:'Thank You!',                  body:'UMDC thanks you for your continued generosity and support.',      time:'3 days ago'     },
];

function renderNotifications() {
  const unread = NOTIFS.filter(n => n.unread).length;
  document.getElementById('notif-count').textContent = unread;
  document.getElementById('notif-indicator').style.display = unread ? '' : 'none';
  document.getElementById('notif-list').innerHTML = NOTIFS.map(n => `
    <div class="notif-item ${n.unread?'unread':''}" onclick="readNotif(${n.id},this)">
      <div class="notif-dot2 ${n.unread?'':'read'}"></div>
      <div class="notif-content">
        <div class="n-title">${n.title}</div>
        <div class="n-body">${n.body}</div>
        <div class="n-time">${n.time}</div>
      </div>
    </div>
  `).join('');
}
function readNotif(id, el) {
  const n = NOTIFS.find(n=>n.id===id);
  if(n) n.unread = false;
  el.classList.remove('unread');
  el.querySelector('.notif-dot2').className = 'notif-dot2 read';
  const unread = NOTIFS.filter(n=>n.unread).length;
  document.getElementById('notif-count').textContent = unread;
  if(!unread) document.getElementById('notif-indicator').style.display = 'none';
}
function markAllRead() {
  NOTIFS.forEach(n => n.unread = false);
  renderNotifications();
  showToast('success','Done','All notifications marked as read.');
}

/* ── Donation filter (table) ── */
function setDonFilter(f, btn) {
  donationFilter = f;
  document.querySelectorAll('#section-my-donations .filter-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  applyDonFilter();
}
function filterDonations(val) {
  donationSearch = val.toLowerCase();
  applyDonFilter();
}
function applyDonFilter() {
  document.querySelectorAll('#donation-table tr').forEach(row => {
    const status = row.dataset.status || '';
    const search = row.dataset.search || '';
    const matchFilter = donationFilter === 'all' || status === donationFilter;
    const matchSearch = !donationSearch || search.includes(donationSearch);
    row.style.display = (matchFilter && matchSearch) ? '' : 'none';
  });
}

/* ── Modal ── */
function openModal(id, title, current, target, pct) {
  activeCampaignId = id;
  document.getElementById('mc-title').textContent = title;
  document.getElementById('mc-progress').textContent = `₱${(current||0).toLocaleString()} raised of ₱${(target||0).toLocaleString()} goal (${pct||0}% funded)`;
  document.getElementById('donate-modal').classList.add('open');
}
function closeModal() {
  document.getElementById('donate-modal').classList.remove('open');
  document.getElementById('confirm-check').checked = false;
  document.getElementById('donate-amount').value = '';
  clearPresets();
}

/* ── Donation type tabs ── */
function setDonType(type, btn) {
  document.querySelectorAll('.type-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('cash-fields').style.display    = type==='cash'    ? '' : 'none';
  document.getElementById('item-fields').style.display    = type==='item'    ? '' : 'none';
  document.getElementById('service-fields').style.display = type==='service' ? '' : 'none';
}

/* ── Amount presets ── */
function setAmount(val) {
  document.getElementById('donate-amount').value = val;
  document.querySelectorAll('.amount-btn').forEach(b => b.classList.toggle('active', b.textContent === (val>=1000?'₱'+val/1000+'K':'₱'+val)));
}
function clearPresets() {
  document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
}

/* ── Submit Donation ── */
async function submitDonation() {
  const activeTab = document.querySelector('.type-tab.active');
  const type = activeTab ? (activeTab.textContent.trim().toLowerCase().includes('cash')?'cash': activeTab.textContent.trim().toLowerCase().includes('item')?'item':'service') : 'cash';

  if(!document.getElementById('confirm-check').checked) {
    showToast('error','Confirmation Required','Please check the confirmation box before proceeding.'); return;
  }
  const body = new FormData();
  body.append('action','donate'); body.append('csrf_token',CSRF);
  body.append('campaign_id',activeCampaignId); body.append('donation_type',type);
  if(type==='cash') {
    const amt = parseFloat(document.getElementById('donate-amount').value);
    if(!amt||amt<10){ showToast('error','Invalid Amount','Minimum cash donation is ₱10.00'); return; }
    body.append('amount',amt);
  } else if(type==='item') {
    const name = document.getElementById('item-name').value.trim();
    if(!name){ showToast('error','Missing Info','Please enter an item name.'); return; }
    body.append('item_name',name); body.append('item_qty',document.getElementById('item-qty').value||1);
    body.append('item_desc',document.getElementById('item-desc').value);
  } else {
    const desc = document.getElementById('service-desc').value.trim();
    if(!desc){ showToast('error','Missing Info','Please describe the service you are offering.'); return; }
    body.append('service_desc',desc);
  }
  const btn = document.getElementById('submit-donate-btn');
  btn.disabled = true; btn.textContent = 'Submitting…';
  try {
    const res  = await fetch('/api/donate.php', { method:'POST', body });
    const json = await res.json();
    if(json.success) {
      closeModal();
      showToast('success','Donation Submitted!','Your donation has been recorded and will be processed shortly.');
      setTimeout(() => location.reload(), 2500);
    } else {
      if(json.checkout_url) { window.location.href = json.checkout_url; return; }
      showToast('error','Submission Failed', json.error||json.message||'Please try again.');
    }
  } catch(e) { showToast('error','Network Error','Please check your connection and try again.'); }
  finally { btn.disabled = false; btn.innerHTML = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg> Confirm Donation'; }
}

/* ── Update Profile ── */
async function updateProfile(e) {
  e.preventDefault();
  const btn = document.getElementById('save-profile-btn');
  btn.disabled = true; btn.textContent = 'Saving…';
  const fd = new FormData(e.target);
  try {
    const res  = await fetch('/api/update_profile.php', { method:'POST', body: fd });
    const json = await res.json();
    if(json.success) showToast('success','Profile Updated','Your information has been saved successfully.');
    else showToast('error','Update Failed', json.message||'Please try again.');
  } catch(e) { showToast('error','Network Error','Please try again.'); }
  finally { btn.disabled = false; btn.innerHTML = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Save Changes'; }
}

/* ── Close modal on backdrop click ── */
document.getElementById('donate-modal').addEventListener('click', function(e){ if(e.target===this) closeModal(); });

/* ── Escape HTML ── */
function escHtml(s){ const d=document.createElement('div'); d.textContent=String(s); return d.innerHTML; }

/* ══════════════════════════════════════════
   ANALYTICS
══════════════════════════════════════════ */
let analyticsData   = [];  // raw donations array from API
let analyticsPeriod = '1d';
let analyticsFrom   = null;
let analyticsTo     = null;
let chartType       = 'bar';
let mainChart       = null;
let typeChart       = null;
let statusChart     = null;
let customRangeOpen = false;

/* Chart.js loaded lazily */
function ensureChartJs(cb) {
  if (window.Chart) { cb(); return; }
  const s = document.createElement('script');
  s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js';
  s.onload = cb;
  document.head.appendChild(s);
}

async function loadAnalyticsData() {
  if (analyticsData.length) return;          // cached
  try {
    const res  = await fetch('/api/my_donation.php');
    const json = await res.json();
    analyticsData = (json.donations || []).filter(d => d.donation_type === 'cash');
  } catch(e) { analyticsData = []; }
}

function filterByPeriod(rows, period, from, to) {
  const now  = new Date();
  let start  = null;
  let end    = new Date(now);
  end.setHours(23,59,59,999);

  if (from && to) {
    start = new Date(from); start.setHours(0,0,0,0);
    end   = new Date(to);   end.setHours(23,59,59,999);
  } else {
    switch(period) {
      case '1d': start = new Date(now); start.setHours(0,0,0,0); break;
      case '7d': start = new Date(now); start.setDate(now.getDate()-6); start.setHours(0,0,0,0); break;
      case '1m': start = new Date(now); start.setMonth(now.getMonth()-1); start.setHours(0,0,0,0); break;
      case '3m': start = new Date(now); start.setMonth(now.getMonth()-3); start.setHours(0,0,0,0); break;
      case '1y': start = new Date(now); start.setFullYear(now.getFullYear()-1); start.setHours(0,0,0,0); break;
      default:   start = null; break;
    }
  }
  return rows.filter(r => {
    const d = new Date(r.created_at);
    return (!start || d >= start) && d <= end;
  });
}

function buildTimeSeries(rows, period, from, to) {
  /* Generate bucket labels + aggregate amounts */
  const now    = new Date();
  let labels   = [];
  let buckets  = {};

  const fmtDate = d => d.toISOString().slice(0,10);

  let bucketer;
  let spanDays = 1;

  if (from && to) {
    const d0 = new Date(from); const d1 = new Date(to);
    spanDays = Math.round((d1-d0)/86400000) + 1;
  } else {
    spanDays = { '1d':1, '7d':7, '1m':30, '3m':90, '1y':365 }[period] ?? 3650;
  }

  if (spanDays <= 1) {
    // hourly
    for (let h = 0; h < 24; h++) {
      const lbl = `${String(h).padStart(2,'0')}:00`;
      labels.push(lbl); buckets[lbl] = 0;
    }
    bucketer = r => `${String(new Date(r.created_at).getHours()).padStart(2,'0')}:00`;
  } else if (spanDays <= 31) {
    // daily
    const start = from ? new Date(from) : (() => { const d=new Date(now); d.setDate(d.getDate()-(spanDays-1)); return d; })();
    for (let i = 0; i < spanDays; i++) {
      const d = new Date(start); d.setDate(start.getDate()+i);
      const lbl = d.toLocaleDateString('en',{month:'short',day:'numeric'});
      labels.push(lbl); buckets[lbl] = 0;
    }
    bucketer = r => new Date(r.created_at).toLocaleDateString('en',{month:'short',day:'numeric'});
  } else if (spanDays <= 365) {
    // weekly
    const start = from ? new Date(from) : (() => { const d=new Date(now); d.setDate(d.getDate()-(spanDays-1)); return d; })();
    let cur = new Date(start);
    while (cur <= (to ? new Date(to) : now)) {
      const lbl = 'W/'+cur.toLocaleDateString('en',{month:'short',day:'numeric'});
      labels.push(lbl); buckets[lbl] = 0;
      cur.setDate(cur.getDate()+7);
    }
    bucketer = r => {
      const rd = new Date(r.created_at);
      const start2 = from ? new Date(from) : (() => { const d=new Date(now); d.setDate(d.getDate()-(spanDays-1)); return d; })();
      let cur2 = new Date(start2); let lbl2 = 'W/'+cur2.toLocaleDateString('en',{month:'short',day:'numeric'});
      while (cur2 <= rd) { lbl2 = 'W/'+cur2.toLocaleDateString('en',{month:'short',day:'numeric'}); cur2.setDate(cur2.getDate()+7); }
      return lbl2;
    };
  } else {
    // monthly
    const start = from ? new Date(from) : (() => { const d=new Date(now); d.setFullYear(d.getFullYear()-1); return d; })();
    let cur = new Date(start.getFullYear(), start.getMonth(), 1);
    const endD = to ? new Date(to) : now;
    while (cur <= endD) {
      const lbl = cur.toLocaleDateString('en',{month:'short',year:'numeric'});
      labels.push(lbl); buckets[lbl] = 0;
      cur.setMonth(cur.getMonth()+1);
    }
    bucketer = r => { const d=new Date(r.created_at); return d.toLocaleDateString('en',{month:'short',year:'numeric'}); };
  }

  rows.forEach(r => {
    const key = bucketer(r);
    if (key in buckets) buckets[key] += parseFloat(r.amount||0);
    else {
      // find nearest bucket
      const vals = Object.keys(buckets);
      if (vals.length) buckets[vals[vals.length-1]] += parseFloat(r.amount||0);
    }
  });

  return { labels, values: labels.map(l => +(buckets[l]||0).toFixed(2)) };
}

function destroyChart(ref) { try { if(ref) ref.destroy(); } catch(e){} return null; }

function renderMainChart(rows) {
  const { labels, values } = buildTimeSeries(rows, analyticsPeriod, analyticsFrom, analyticsTo);
  const ctx = document.getElementById('donation-chart').getContext('2d');
  mainChart = destroyChart(mainChart);

  const accent   = '#f97316';
  const accentBg = 'rgba(249,115,22,0.15)';
  const gridClr  = 'rgba(255,255,255,0.05)';
  const txtClr   = '#8b92a7';

  const datasets = [{
    label: 'Amount (₱)',
    data: values,
    backgroundColor: chartType === 'line' ? accentBg : values.map(() => accentBg),
    borderColor: accent,
    borderWidth: chartType === 'bar' ? 0 : 2,
    borderRadius: chartType === 'bar' ? 6 : 0,
    fill: chartType === 'area',
    tension: 0.4,
    pointBackgroundColor: accent,
    pointRadius: chartType === 'bar' ? 0 : 4,
    pointHoverRadius: 6,
  }];

  mainChart = new Chart(ctx, {
    type: chartType === 'area' ? 'line' : chartType,
    data: { labels, datasets },
    options: {
      responsive: true, maintainAspectRatio: false, animation: { duration: 500 },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1f2e', borderColor: 'rgba(255,255,255,0.1)', borderWidth: 1,
          titleColor: '#e8eaf0', bodyColor: '#8b92a7', padding: 12,
          callbacks: { label: ctx => '  ₱' + ctx.parsed.y.toLocaleString('en',{minimumFractionDigits:2}) }
        }
      },
      scales: {
        x: { grid: { color: gridClr }, ticks: { color: txtClr, maxTicksLimit: 10 } },
        y: { grid: { color: gridClr }, ticks: { color: txtClr, callback: v => '₱'+v.toLocaleString() }, beginAtZero: true }
      }
    }
  });
}

function renderDonut(canvasId, labels, values, colors) {
  const ctx = document.getElementById(canvasId).getContext('2d');
  return new Chart(ctx, {
    type: 'doughnut',
    data: { labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 0, hoverOffset: 4 }] },
    options: {
      responsive: true, maintainAspectRatio: false, animation: { duration: 400 },
      plugins: {
        legend: { display: false },
        tooltip: { backgroundColor:'#1a1f2e', titleColor:'#e8eaf0', bodyColor:'#8b92a7', padding:10, borderColor:'rgba(255,255,255,0.1)', borderWidth:1 }
      },
      cutout: '65%'
    }
  });
}

function renderBreakdowns(allRows, filteredRows) {
  // Type breakdown
  const types = ['cash','item','service'];
  const typeColors = ['#f97316','#3b82f6','#a855f7'];
  const typeCounts = types.map(t => filteredRows.filter(r=>r.donation_type===t).length);
  typeChart = destroyChart(typeChart);
  typeChart = renderDonut('type-chart', types.map(t=>t.charAt(0).toUpperCase()+t.slice(1)), typeCounts, typeColors);
  const total = typeCounts.reduce((a,b)=>a+b,0)||1;
  document.getElementById('type-breakdown').innerHTML = types.map((t,i) => `
    <div class="breakdown-item">
      <div class="breakdown-dot" style="background:${typeColors[i]}"></div>
      <div><div class="breakdown-label">${t.charAt(0).toUpperCase()+t.slice(1)}</div><div class="breakdown-sub">${Math.round(typeCounts[i]/total*100)}% of total</div></div>
      <div class="breakdown-val">${typeCounts[i]}</div>
    </div>`).join('');

  // Status breakdown
  const statuses = ['completed','pending','failed'];
  const statusColors = ['#22c55e','#f59e0b','#ef4444'];
  const statusLabels = ['Approved','Pending','Failed'];
  const statusCounts = statuses.map(s => filteredRows.filter(r=>r.status===s).length);
  statusChart = destroyChart(statusChart);
  statusChart = renderDonut('status-chart', statusLabels, statusCounts, statusColors);
  const stotal = statusCounts.reduce((a,b)=>a+b,0)||1;
  document.getElementById('status-breakdown').innerHTML = statuses.map((s,i) => `
    <div class="breakdown-item">
      <div class="breakdown-dot" style="background:${statusColors[i]}"></div>
      <div><div class="breakdown-label">${statusLabels[i]}</div><div class="breakdown-sub">${Math.round(statusCounts[i]/stotal*100)}%</div></div>
      <div class="breakdown-val">${statusCounts[i]}</div>
    </div>`).join('');
}

function updateAnalyticsSummary(rows) {
  const cashRows  = rows.filter(r => r.donation_type === 'cash');
  const total     = cashRows.reduce((s,r) => s+parseFloat(r.amount||0), 0);
  const count     = rows.length;
  const avg       = cashRows.length ? total/cashRows.length : 0;
  document.getElementById('cs-total').textContent = '₱'+total.toLocaleString('en',{minimumFractionDigits:2,maximumFractionDigits:2});
  document.getElementById('cs-count').textContent = count;
  document.getElementById('cs-avg').textContent   = cashRows.length ? '₱'+avg.toLocaleString('en',{minimumFractionDigits:2,maximumFractionDigits:2}) : '—';
  // Period label
  const periodLabels = {'1d':'Today','7d':'Last 7 Days','1m':'Last 30 Days','3m':'Last 3 Months','1y':'Last Year','all':'All Time'};
  document.getElementById('chart-period-label').textContent = analyticsFrom ? 'Custom Date Range' : (periodLabels[analyticsPeriod]||'');
  document.getElementById('chart-period-sub').textContent   = `${count} donation${count===1?'':'s'} · ₱${total.toLocaleString('en',{minimumFractionDigits:2})} total`;
}

async function refreshAnalytics() {
  await loadAnalyticsData();
  ensureChartJs(() => {
    const filtered = filterByPeriod(analyticsData, analyticsPeriod, analyticsFrom, analyticsTo);
    // For breakdowns, use all donations (not just cash)
    const allFiltered = filterByPeriod(allDonationsRaw, analyticsPeriod, analyticsFrom, analyticsTo);
    renderMainChart(filtered);
    renderBreakdowns(analyticsData, allFiltered);
    updateAnalyticsSummary(allFiltered);
  });
}
let allDonationsRaw = [];

async function loadAllDonationsRaw() {
  if (allDonationsRaw.length) return;
  try {
    const res = await fetch('/api/my_donation.php');
    const j   = await res.json();
    allDonationsRaw = j.donations || [];
  } catch { allDonationsRaw = []; }
}

function setAnalyticsPeriod(period, btn) {
  analyticsPeriod = period; analyticsFrom = null; analyticsTo = null;
  document.querySelectorAll('.analytics-filter-bar .filter-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  if (customRangeOpen) toggleCustomRange();
  refreshAnalytics();
}

function toggleCustomRange() {
  customRangeOpen = !customRangeOpen;
  document.getElementById('custom-range-row').style.display = customRangeOpen ? 'flex' : 'none';
  document.getElementById('custom-range-btn').classList.toggle('active', customRangeOpen);
  if (customRangeOpen) {
    // default: last 30 days
    const to = new Date(); const from = new Date(); from.setDate(from.getDate()-29);
    document.getElementById('range-from').value = from.toISOString().slice(0,10);
    document.getElementById('range-to').value   = to.toISOString().slice(0,10);
  }
}

function applyCustomRange() {
  const from = document.getElementById('range-from').value;
  const to   = document.getElementById('range-to').value;
  if (!from || !to) { showToast('error','Invalid Range','Please select both start and end dates.'); return; }
  if (new Date(from) > new Date(to)) { showToast('error','Invalid Range','Start date must be before end date.'); return; }
  analyticsFrom = from; analyticsTo = to;
  document.querySelectorAll('.analytics-filter-bar .filter-pill').forEach(p => p.classList.remove('active'));
  document.getElementById('custom-range-btn').classList.add('active');
  refreshAnalytics();
}

function setChartType(type, btn) {
  chartType = type;
  document.querySelectorAll('.chart-type-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const filtered = filterByPeriod(analyticsData, analyticsPeriod, analyticsFrom, analyticsTo);
  ensureChartJs(() => renderMainChart(filtered));
}

/* ══════════════════════════════════════════
   PROFILE PHOTO UPLOAD
══════════════════════════════════════════ */
function handleAvatarUpload(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) { showToast('error','File Too Large','Please choose an image under 5MB.'); return; }

  // Show preview immediately using FileReader
  const reader = new FileReader();
  reader.onload = function(e) {
    const avatarEl = document.getElementById('profile-avatar-display');
    // Replace initials with img
    avatarEl.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%" alt="Avatar">`;
    // Also update sidebar avatar
    const sidebarAv = document.querySelector('.sidebar-user-card .avatar-lg');
    if (sidebarAv) sidebarAv.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%" alt="Avatar">`;
  };
  reader.readAsDataURL(file);

  // Upload to server
  const prog = document.getElementById('avatar-progress');
  prog.style.display = 'block';
  const fd = new FormData();
  fd.append('avatar', file);
  fd.append('csrf_token', CSRF);

  fetch('/api/upload_avatar.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(j => {
      prog.style.display = 'none';
      if (j.success) showToast('success','Photo Updated','Your profile photo has been saved.');
      else showToast('info','Preview Only', 'Photo previewed locally. Server upload endpoint not yet configured.');
    })
    .catch(() => {
      prog.style.display = 'none';
      showToast('info','Preview Only','Photo previewed locally. Connect /api/upload_avatar.php to persist.');
    });
}

/* ── Init ── */
async function init() {
  renderNotifications();
  const profRes = loadProfile();
  await loadCampaigns();
  await loadRecentDonations();
  await loadAllDonationsRaw();
  await profRes;
  // After data loads, compute achievements
  try {
    const res = await fetch('/api/profile.php');
    const j   = await res.json();
    if(j.success) renderAchievements(j.stats?.donation_count||0, parseFloat(j.stats?.total_donated||0), j.stats?.campaigns_supported||0);
    else renderAchievements(0,0,0);
  } catch { renderAchievements(0,0,0); }
}

// Lazy-load analytics when section is first opened
// Lazy-load transparency when section is first opened
let _transparencyLoaded = false;
async function loadTransparencySection() {
  if (_transparencyLoaded) return;
  _transparencyLoaded = true;
  try {
    const res = await fetch('/api/transparency.php');
    const data = await res.json();
    if (!data.success) throw new Error(data.message);
    document.getElementById('tr-total-donations').textContent = data.total_donations > 0
      ? '₱' + parseFloat(data.total_donations).toLocaleString('en', {minimumFractionDigits:2, maximumFractionDigits:2})
      : '₱0.00';
    document.getElementById('tr-total-donors').textContent = data.total_donors || '0';
    document.getElementById('tr-active-campaigns').textContent = data.active_campaigns || '0';
    document.getElementById('tr-successful-campaigns').textContent = data.successful_campaigns || '0';
    const tbody = document.getElementById('transparency-ledger');
    if (!data.transactions || data.transactions.length === 0) {
      tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">No transactions yet.</td></tr>';
    } else {
      tbody.innerHTML = data.transactions.map(t => {
        const shortHash = t.public_hash.substring(0, 12) + '…';
        return `<tr>
          <td><code style="font-size:12px;color:var(--accent)">${shortHash}</code></td>
          <td>${escapeHtml(t.campaign_title)}</td>
          <td>₱${parseFloat(t.amount).toLocaleString('en',{minimumFractionDigits:2})}</td>
          <td>${new Date(t.created_at).toLocaleDateString()}</td>
          <td><button class="btn btn-ghost btn-sm" onclick="window.open('/public/verify.php?hash=${t.public_hash}','_blank','width=600,height=400')">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Verify
          </button></td>
        </tr>`;
      }).join('');
    }
  } catch(err) {
    console.error('Transparency load error:', err);
    const tbody = document.getElementById('transparency-ledger');
    if (tbody) tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--red);padding:32px">Failed to load transparency data.</td></tr>';
  }
}

init();
