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
  <title>DonateHub – Giving Generosity, Transforming Lives</title>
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
      <a href="about.php">About</a>
      <a href="projects.php">Projects</a>
    </nav>
    <div class="nav-actions">
      <span class="nav-username" id="navUsername"></span>
      <a href="/../public/login.php" class="btn-outline" id="navSignin">SIGN IN</a>

    </div>
    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero">
  <div class="hero-bg">
    <img src="images/main.jpeg" alt="Community volunteers" onerror="this.style.display='none'"/>
  </div>
  <div class="hero-body">
    <h1 class="hero-title">GIVING GENEROSITY<br>TRANSFORMING LIVES</h1>
    <p class="hero-desc">
      Rooted in Bayanihan, <span class="hl">UMDC</span> connects local donors with Batangueños in need. Give
      money or goods through our simple platform to help our community thrive, not just survive.
    </p>
    <a href="goal.php" class="btn-learn">Learn more</a>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     SIGN UP MODAL
     Opened by: .signup-btn  (handled in script.js)
════════════════════════════════════════════════ -->
<div class="modal-bg" id="signupModal">
  <div class="modal-box modal-form-box">
    <button class="modal-close-x" aria-label="Close">&times;</button>
    <div class="modal-icon">👋</div>
    <h3>Create Your Account</h3>
    <p class="modal-sub">Sign up to donate and support your community.</p>

    <div class="modal-alert modal-alert-error" id="signupError" style="display:none;"></div>

    <form id="signupForm">
      <div class="modal-field">
        <label for="su_name">Full Name</label>
        <input type="text" id="su_name" placeholder="Your full name" required/>
      </div>
      <div class="modal-field">
        <label for="su_email">Email Address</label>
        <input type="email" id="su_email" placeholder="you@email.com" required/>
      </div>
      <div class="modal-field">
        <label for="su_password">Password</label>
        <div class="modal-pw-wrap">
          <input type="password" id="su_password" placeholder="At least 6 characters" required/>
          <button type="button" class="modal-pw-toggle">Show</button>
        </div>
      </div>
      <button type="submit" class="btn-modal-submit">Create Account</button>
    </form>

    <p class="modal-switch">
      Already signed up?
      <button type="button" class="modal-link-btn">Go to Donate →</button>
    </p>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     DONATE MODAL
     Opened by: .donate-btn  (handled in script.js)
════════════════════════════════════════════════ -->
<div class="modal-bg" id="donateModal">
  <div class="modal-box modal-form-box">
    <button class="modal-close-x" aria-label="Close">&times;</button>
    <div class="modal-icon">💚</div>
    <h3>Make a Donation</h3>
    <p class="modal-sub" id="donateGreeting">Your generosity makes a real difference.</p>

    <div class="modal-alert modal-alert-success" id="donateSuccess" style="display:none;"></div>
    <div class="modal-alert modal-alert-error"   id="donateError"   style="display:none;"></div>

    <form id="donateForm">
      <div class="modal-field">
        <label for="d_amount">Amount (₱)</label>
        <div class="quick-wrap">
          <button type="button" class="quick-btn" data-val="100">₱100</button>
          <button type="button" class="quick-btn" data-val="250">₱250</button>
          <button type="button" class="quick-btn" data-val="500">₱500</button>
          <button type="button" class="quick-btn" data-val="1000">₱1,000</button>
        </div>
        <input type="number" id="d_amount" min="1" placeholder="Or enter a custom amount"/>
      </div>

      <div class="modal-field">
        <label>Donation Type</label>
        <div class="type-wrap">
          <button type="button" class="type-btn active" data-type="money">💵 Money</button>
          <button type="button" class="type-btn"        data-type="goods">📦 Goods</button>
        </div>
        <input type="hidden" id="d_type" value="money"/>
      </div>

      <div class="modal-field" id="goodsField" style="display:none;">
        <label for="d_goods">Describe the Goods</label>
        <input type="text" id="d_goods" placeholder="e.g. 10 kg rice, school supplies, canned goods"/>
      </div>

      <div class="modal-field">
        <label for="d_message">
          Message <span style="font-weight:400; color:#999; font-size:0.8rem;">(optional)</span>
        </label>
        <textarea id="d_message" rows="2" placeholder="Leave a message of support..."></textarea>
      </div>

      <button type="submit" class="btn-modal-submit">Submit Donation</button>
    </form>
  </div>
</div>
<script src="script.js"></script>
</body>
</html>
