<?php
require_once __DIR__ . '/../Config/security.php';
umdc_session_start();
$isLoggedIn  = isLoggedIn();
$sessionName = $isLoggedIn ? ($_SESSION['user_name'] ?? '') : '';
$userRole    = $isLoggedIn ? currentRole() : '';
$dashLink    = match($userRole) {
    'admin'        => '/dashboard/admin.php?_sess=UMDC_ADMIN',
    'organization' => '/dashboard/organization.php?_sess=UMDC_ORG',
    default        => '/dashboard/user.php?_sess=UMDC_USER',
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About | DonateHub</title>
  <link rel="stylesheet" href="/../assets/css/Homepage.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet"/>
</head>
<body>

<!-- ═══════════ NAVBAR ═══════════ -->
<header class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">
      <span class="logo-top">UMDC</span>
      <span class="logo-sub">United Management Donation Center</span>
    </a>
    <nav class="nav-links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="goal.php">GOAL</a>
      <a href="about.php" class="active">About</a>
      <a href="projects.php">Projects</a>
    </nav>
    <div class="nav-actions">
      <?php if ($isLoggedIn): ?>
        <a href="<?= htmlspecialchars($dashLink) ?>" class="btn-outline"><?= htmlspecialchars($sessionName) ?> &rsaquo; Dashboard</a>
        <a href="/Auth/logout.php?_sess=<?= urlencode($userRole === 'admin' ? 'UMDC_ADMIN' : ($userRole === 'organization' ? 'UMDC_ORG' : 'UMDC_USER')) ?>" class="btn-green">LOGOUT</a>
      <?php else: ?>
        <a href="/../public/login.php" class="btn-outline" id="navSignin">SIGN IN</a>
      <?php endif; ?>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="ph-bg"><img src="images/sample1.jpg" alt="" onerror="this.style.display='none'"/></div>
  <div class="ph-overlay dark"></div>
  <div class="ph-body">
    <h1 class="green-txt">WHAT IS IT ABOUT?</h1>
    <p>
      <span class="hl">UMDC</span> is built on the spirit of Bayanihan, bringing compassionate Batangueños together to support communities in need across Batangas. 
      Through simple, transparent, and meaningful acts of giving, we aim to ensure that no one faces hardship alone.
    </p>
  </div>
</section>

<!-- ═══════════ INTRO ═══════════ -->
<section class="sec" style="background:#fff;">
  <div class="container">
    <p class="about-intro">
     <span class="hl">our goal is simple: </span>to empower Batangueño communities by connecting
      them with the resources and support they need to thrive. Through the spirit of Bayanihan, we bring
      people together—linking those who want to help with those who need it most across Batangas.
    </p>
  </div>
</section>

<!-- ═══════════ MOTIVATION & OBJECTIVES ═══════════ -->
<section class="sec motiv-bg">
  <div class="container">
    <div class="motiv-grid">
      <div class="motiv-photos">
        <div class="motiv-photo">
          <img src="images/donation.jpg" alt="Helping hands" onerror="this.parentElement.style.background='#ccc'"/>
        </div>
        <div class="motiv-photo">
          <img src="images/community-support.jpg" alt="Community support" onerror="this.parentElement.style.background='#ccc'"/>
        </div>
      </div>
      <div class="motiv-text">
        <h2>Our Motivation</h2>
        <p>DonateHub is rooted in the Batangueño spirit of Bayanihan. We created this platform because we believe no one in our community should face hardship alone. We saw a gap between those who want to help and those who truly need it, and our goal is to bridge that gap. Through a modern and reliable platform, "extra" resources—whether money or goods—are transformed into meaningful support, helping Batangueños not just survive, but thrive.</p>
        <h2>Our Objectives</h2>
        <p>To bring this vision to life, we focus on four key pillars. We simplify giving through a user-friendly platform for donating money or goods like clothing and school supplies. We ensure direct local impact by keeping support within Batangas communities. We promote transparency by providing clear updates to donors. Lastly, we strengthen community resilience by encouraging consistent, long-term support that helps Batangas grow stronger together.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ TEAM ═══════════ -->
<section class="sec" style="background:#fff;">
  <div class="container">
    <h2 class="sec-title" style="text-align:center;">Our Team</h2>
    <div class="team-row">

      <div class="team-card">
        <div class="team-avatar">
          <img src="images/aldrich.png" alt="Aldrich Malijan" onerror="this.style.display='none'"/>
          <span class="avatar-txt">AM</span>
        </div>
        <p class="team-name">Aldrich Malijan</p>
      </div>

      <div class="team-card">
        <div class="team-avatar">
          <img src="images/odcc.jpg" alt="Jhon Odhiessezy" onerror="this.style.display='none'"/>
          <span class="avatar-txt">JO</span>
        </div>
        <p class="team-name">Jhon Odhiessezy</p>
      </div>

      <div class="team-card">
        <div class="team-avatar">
          <img src="images/jobert.jpg" alt="Roberto Zamora" onerror="this.style.display='none'"/>
          <span class="avatar-txt">RZ</span>
        </div>
        <p class="team-name">Roberto Zamora</p>
      </div>

      <div class="team-card">
        <div class="team-avatar">
          <img src="images/rap.jpg" alt="Ralph Laurence Navarez" onerror="this.style.display='none'"/>
          <span class="avatar-txt">RN</span>
        </div>
        <p class="team-name">Ralph Laurence Navarez</p>
      </div>

      <div class="team-card">
        <div class="team-avatar">
          <img src="images/ken.jpg" alt="Kenneth Tenorio" onerror="this.style.display='none'"/>
          <span class="avatar-txt">KT</span>
        </div>
        <p class="team-name">Kenneth Tenorio</p>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════ QUOTE ═══════════ -->
<section class="sec" style="background:#fff;">
  <div class="container">
    <blockquote class="quote-card">
      <p>"Even in the face of hardship and disaster, Batangueño communities continue to rise with strength and resilience. I'm proud that DonateHub (UMDC) plays a role in this journey—bringing people together, inspiring generosity, and building a future rooted in bayanihan and hope."</p>
      <cite>– DonateHub Team</cite>
    </blockquote>
  </div>
</section>

<!-- ═══════════ LOGIN MODAL ═══════════ -->
<div class="modal-bg" id="loginModal">
  <div class="modal-box">
    <div class="modal-icon">🔒</div>
    <h3>Sign In Required</h3>
    <p>To donate and support our community, please sign in or create an account first.</p>
    <div class="modal-btns">
      <a href="login.php" class="btn-modal-yes">Sign In</a>
      <button class="btn-modal-no">Not Now</button>
    </div>
  </div>
</div>

<!-- ═══════════ FOOTER ═══════════ -->
<footer class="site-footer">
  <div class="footer-inner">
    <a href="index.php" class="footer-brand nav-logo">
      <span class="logo-top">UMDC</span>
      <span class="logo-sub">DonateHub</span>
    </a>
    <nav class="footer-links">
      <a href="goal.php">Goal</a>
      <a href="about.php">About</a>
      <a href="projects.php">Projects</a>
    </nav>
  </div>
  <div class="footer-bottom">
    © 2026 <a href="index.php" class="footer-umdc">UMDC</a>. All rights reserved.
  </div>
</footer>

<script src="/../assets/js/Homepage.js"></script>
</body>
</html>
