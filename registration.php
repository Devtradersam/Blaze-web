<?php

declare(strict_types=1);
require_once __DIR__ . '/api/bootstrap.php';
$csrf = csrf_token();
$hubs = ['Arts & Creativity', 'Innovation & Tech', 'Financial Literacy', 'Real Estate', 'Trade & Commerce', 'Technical Trades and Craftsmanship', 'Research', 'Agricultural', "I'm still exploring"];
$ways = ['Learn and grow', 'Share my skills', 'Join a project', "I'd like to support", "I'm still exploring"];
$selectedHub = (string)($_GET['hub'] ?? '');
$selectedWay = (string)($_GET['involvement'] ?? '');
if (!in_array($selectedHub, $hubs, true)) $selectedHub = '';
if (!in_array($selectedWay, $ways, true)) $selectedWay = '';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10100f">
  <meta name="description" content="Register your interest in joining the BLAZE community.">
  <title>Join the movement · BLAZE</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>">
</head>

<body class="registration-page">
  <header class="site-header"><a class="brand" href="./" aria-label="BLAZE home"><img src="assets/blaze-logo.jpeg" alt="BLAZE RCCG Oyo 12 Yaya"><span class="brand-word">BLAZE<span class="brand-period">.</span></span></a>
    <nav class="main-nav"><a href="./#vision">The vision</a><a href="./#hubs">Our hubs</a><a href="whats-new.php">What's new</a><a class="nav-cta" href="./">Back to BLAZE <span>↗</span></a></nav>
  </header>
  <main>
    <section class="register registration-section section-pad" id="register">
      <div class="register-intro">
        <div class="section-kicker">BLAZE COMMUNITY · YOUR NEXT CHAPTER</div>
        <h1>Join the<br><span>movement.</span></h1>
        <p>Tell us a little about yourself. Our team will get in touch about getting involved with BLAZE.</p>
        <div class="form-aside"><span>✦</span> Come as you are.<br>There’s space to grow.</div>
      </div>
      <form id="registration-form" class="registration-form" action="api/register.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div class="form-row"><label>YOUR NAME<input name="name" autocomplete="name" placeholder="e.g. Tolu Adebayo" required maxlength="100"></label><label>PHONE NUMBER<input name="phone" autocomplete="tel" type="tel" placeholder="e.g. 080 1234 5678" required maxlength="30"></label></div>
        <label>EMAIL ADDRESS<input name="email" autocomplete="email" type="email" placeholder="you@example.com" required maxlength="254"></label>
        <div class="form-row"><label>YOUR AREA / COMMUNITY<input name="community" placeholder="Where are you based?" maxlength="100"></label><label>CHOOSE A HUB<select name="hub" required>
              <option value="">Select a hub</option><?php foreach ($hubs as $hub): ?><option value="<?= e($hub) ?>" <?= $selectedHub === $hub ? 'selected' : '' ?>><?= e($hub) ?></option><?php endforeach; ?>
            </select></label></div>
        <label>HOW WOULD YOU LIKE TO GET INVOLVED?<select name="involvement" required>
            <option value="">Choose one</option><?php foreach ($ways as $way): ?><option value="<?= e($way) ?>" <?= $selectedWay === $way ? 'selected' : '' ?>><?= e($way) ?></option><?php endforeach; ?>
          </select></label>
        <label class="consent"><input type="checkbox" name="consent" value="yes" required><span>I agree to be contacted by the BLAZE team about my registration.</span></label>
        <div class="trap" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <button class="button button-gold submit-button" type="submit">Send my registration <span>↗</span></button>
        <p class="form-status" aria-live="polite"></p>
        <p class="privacy-note">Your details are only used to follow up on this registration.</p>
      </form>
    </section>
  </main>
  <footer class="site-footer"><a class="footer-brand" href="./"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span class="brand-period">.</span></span></a>
    <p>A community of possibility.<br>RCCG Oyo 12 · YAYA</p><a class="back-top" href="./">BACK TO BLAZE ↗</a>
    <div class="footer-line"></div><span class="copyright">© 2026 BLAZE · BUILT WITH PURPOSE</span>
  </footer>
  <script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>" defer></script>
</body>

</html>
