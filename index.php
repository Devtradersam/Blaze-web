<?php
declare(strict_types=1);
require_once __DIR__ . '/api/bootstrap.php';
$csrf = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10100f"><meta name="description" content="BLAZE is a community vision for information, support and lasting impact across RCCG Oyo 12. Find your hub and register your interest.">
  <title>BLAZE — Build what comes next</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="announcement" aria-label="A new chapter begins — 18 December 2026, Christmas Concert"><div class="announcement-track" aria-hidden="true"><div class="announcement-copy"><?php for ($i = 0; $i < 5; $i++): ?><?php if ($i > 0): ?><span class="announcement-separator">·</span><?php endif; ?><span class="announcement-item"><span class="live-dot"></span><span>A new chapter begins</span><span class="announcement-date">18 December 2026 · Christmas Concert</span></span><?php endfor; ?></div></div></div>
<header class="site-header">
  <a class="brand" href="#home" aria-label="BLAZE home"><img src="assets/blaze-logo.jpeg" alt="BLAZE RCCG Oyo 12 Yaya"><span class="brand-word">BLAZE<span class="brand-period">.</span></span></a>
  <button class="menu-toggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
  <nav class="main-nav"><a href="#vision">The vision</a><a href="#hubs">Our hubs</a><a href="#leaders">Hub leaders</a><a href="#journey">Our journey</a><a href="#support">Support</a><a class="nav-cta" href="#register">Join the movement <span>↗</span></a></nav>
</header>
<main>
  <section class="hero" id="home">
    <div class="hero-glow"></div><div class="hero-content">
      <div class="eyebrow"><span class="eyebrow-line"></span> RCCG OYO 12 · YAYA</div>
      <h1>Turn your<br>potential into <span class="accent-word">purpose<span class="spark">✳</span></span></h1>
      <p class="hero-copy">A community where young people learn, build and create opportunities together. Your next chapter starts here.</p>
      <div class="hero-actions"><a href="#register" class="button button-gold">Find your place <span>↗</span></a><a href="#vision" class="text-link"><span class="play">↓</span> Discover BLAZE</a></div>
      <div class="hero-note"><span class="note-icon">✦</span><span>A vision built on <strong>faith, skill and shared progress.</strong></span></div>
    </div>
    <div class="hero-art" aria-label="BLAZE community vision graphic">
      <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit orbit-three"></div>
      <div class="sun-core"><span class="core-mark">B</span><span class="core-caption">IGNITE WHAT'S<br>POSSIBLE</span></div>
      <div class="orbit-tag tag-one"><i>✦</i> Learn</div><div class="orbit-tag tag-two"><i>↗</i> Build</div><div class="orbit-tag tag-three"><i>◉</i> Belong</div>
      <div class="art-caption"><span>01 / 05</span><span>GROW WITH PURPOSE</span></div>
    </div>
    <div class="hero-bottom"><span>SCROLL TO EXPLORE</span><span class="scroll-line"></span><span>01 — 05</span></div>
  </section>
  <section class="intro section-pad" id="vision"><div class="section-kicker">01 &nbsp; / &nbsp; THE VISION</div><div class="intro-grid"><h2>We believe in<br><span>what we can build</span><br>together.</h2><div class="intro-copy"><p class="large-copy">BLAZE is a growing community helping young people turn ideas into action through practical learning, meaningful support and shared opportunity.</p><p>Rooted in RCCG Oyo 12, the vision is simple: create a place to grow, contribute and leave a track record that opens doors for others.</p><a class="arrow-link" href="#hubs">Explore the hubs <span>↗</span></a></div></div><div class="stats-row"><div><strong>05</strong><span>HUBS TO EXPLORE</span></div><div><strong>01</strong><span>COMMUNITY, MANY POSSIBILITIES</span></div><div><strong>∞</strong><span>WAYS TO MAKE AN IMPACT</span></div></div></section>
  <section class="hubs section-pad" id="hubs"><div class="section-heading"><div><div class="section-kicker">02 &nbsp; / &nbsp; FIND YOUR HUB</div><h2>What lights<br><span>you up?</span></h2></div><p>Bring what you know. Get curious about what you don't. There's room to learn, share and make something real.</p></div>
    <div class="hub-grid">
      <a class="hub-card hub-arts" href="#register" data-hub="Arts & Creativity"><span class="hub-number">01</span><span class="hub-icon">✳</span><h3>Arts &<br>Creativity</h3><span class="hub-foot">Make ideas visible <b>↗</b></span></a>
      <a class="hub-card hub-tech" href="#register" data-hub="Innovation & Tech"><span class="hub-number">02</span><span class="hub-icon">⌘</span><h3>Innovation<br>& Tech</h3><span class="hub-foot">Shape what’s next <b>↗</b></span></a>
      <a class="hub-card hub-money" href="#register" data-hub="Financial Literacy"><span class="hub-number">03</span><span class="hub-icon">₦</span><h3>Financial<br>Literacy</h3><span class="hub-foot">Build confidence with money <b>↗</b></span></a>
      <a class="hub-card hub-estate" href="#register" data-hub="Real Estate"><span class="hub-number">04</span><span class="hub-icon">⌂</span><h3>Real<br>Estate</h3><span class="hub-foot">Create lasting value <b>↗</b></span></a>
      <a class="hub-card hub-trade" href="#register" data-hub="Trade & Commerce"><span class="hub-number">05</span><span class="hub-icon">⇄</span><h3>Trade &<br>Commerce</h3><span class="hub-foot">Turn exchange into growth <b>↗</b></span></a>
    </div><p class="hubs-footnote">Start with what you have. Grow into what you imagine.</p>
  </section>
  <section class="leaders section-pad" id="leaders"><div class="section-heading"><div><div class="section-kicker">MEET THE PEOPLE BEHIND THE HUBS</div><h2>Guided by people<br><span>who build.</span></h2></div><p>Get to know the leaders helping each hub turn ideas into action.</p></div>
    <div class="leader-grid">
      <article class="leader-card"><div class="leader-photo leader-photo-arts" role="img" aria-label="Portrait to be added for the Arts and Creativity hub leader"><span>PHOTO</span></div><div class="leader-info"><span class="leader-hub">ARTS &amp; CREATIVITY</span><h3>Leader name</h3><p>Founder of the Arts &amp; Creativity Hub.</p></div></article>
      <article class="leader-card"><div class="leader-photo leader-photo-tech" role="img" aria-label="Portrait to be added for the Innovation and Tech hub leader"><span>PHOTO</span></div><div class="leader-info"><span class="leader-hub">INNOVATION &amp; TECH</span><h3>Leader name</h3><p>Founder of the Innovation &amp; Tech Hub.</p></div></article>
      <article class="leader-card"><div class="leader-photo leader-photo-money" role="img" aria-label="Portrait to be added for the Financial Literacy hub leader"><span>PHOTO</span></div><div class="leader-info"><span class="leader-hub">FINANCIAL LITERACY</span><h3>Leader name</h3><p>Founder of the Financial Literacy Hub.</p></div></article>
      <article class="leader-card"><div class="leader-photo leader-photo-estate" role="img" aria-label="Portrait to be added for the Real Estate hub leader"><span>PHOTO</span></div><div class="leader-info"><span class="leader-hub">REAL ESTATE</span><h3>Leader name</h3><p>Founder of the Real Estate Hub.</p></div></article>
      <article class="leader-card"><div class="leader-photo leader-photo-trade" role="img" aria-label="Portrait to be added for the Trade and Commerce hub leader"><span>PHOTO</span></div><div class="leader-info"><span class="leader-hub">TRADE &amp; COMMERCE</span><h3>Leader name</h3><p>Founder of the Trade &amp; Commerce Hub.</p></div></article>
    </div>
  </section>
  <section class="quote-section"><div class="quote-mark">“</div><blockquote>The vision will not wait.<br><span>It starts with what we have.</span></blockquote><div class="quote-by"><span class="quote-rule"></span> A PRINCIPLE WE BUILD BY</div><div class="quote-orb"></div></section>
  <section class="journey section-pad" id="journey"><div class="section-kicker">03 &nbsp; / &nbsp; THE JOURNEY</div><div class="journey-heading"><h2>Small steps.<br><span>Lasting momentum.</span></h2><p>We grow through learning, action and regular reflection. Every season gives us a stronger foundation for the next.</p></div>
    <div class="timeline"><div class="timeline-line"></div><article class="phase"><div class="phase-dot">01</div><div class="phase-meta">FIRST TWO MONTHS <span>·</span> ORIENTATION</div><h3>Get grounded</h3><p>Build a shared foundation in your hub and learn the basics together.</p><span class="phase-status">THE FOUNDATION</span></article><article class="phase"><div class="phase-dot">02</div><div class="phase-meta">NEXT <span>·</span> DISCOVERY</div><h3>Find the opportunity</h3><p>Explore your interests, shape ideas and decide what to build.</p><span class="phase-status">THE POSSIBILITY</span></article><article class="phase"><div class="phase-dot">03</div><div class="phase-meta">THEN <span>·</span> ACTION</div><h3>Make it real</h3><p>Put plans into motion and make the most of the opportunities we create.</p><span class="phase-status">THE MOMENTUM</span></article></div>
  </section>
  <section class="community"><div class="community-inner"><div class="section-kicker">BUILT BY PEOPLE, FOR PEOPLE</div><h2>Bring your spark.<br><span>We'll build from there.</span></h2><p>Every member brings a different strength. Progress happens when we learn from each other, show up and keep moving.</p><a href="#register" class="button button-dark">Become part of BLAZE <span>↗</span></a><div class="community-stamp">B<br><small>GROW TOGETHER</small></div></div></section>
  <section class="support section-pad" id="support"><div class="support-left"><div class="section-kicker">04 &nbsp; / &nbsp; HELP THE VISION GROW</div><h2>Good things grow<br>with <span>your support.</span></h2></div><div class="support-right"><p>Every contribution helps create more room for learning, collaboration and opportunity across our hubs.</p><p class="support-note">Want to support BLAZE? Register your interest and choose “I’d like to support” — our team will share the right next step with you.</p><a class="arrow-link" href="#register">Start a conversation <span>↗</span></a></div></section>
  <section class="register section-pad" id="register"><div class="register-intro"><div class="section-kicker">05 &nbsp; / &nbsp; YOUR NEXT CHAPTER</div><h2>Let's make<br><span>it happen.</span></h2><p>Tell us a little about yourself. We’ll get in touch about getting involved with BLAZE.</p><div class="form-aside"><span>✦</span> Come as you are.<br>There’s space to grow.</div></div><form id="registration-form" class="registration-form" action="api/register.php" method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>"><div class="form-row"><label>YOUR NAME<input name="name" autocomplete="name" placeholder="e.g. Tolu Adebayo" required maxlength="100"></label><label>PHONE NUMBER<input name="phone" autocomplete="tel" type="tel" placeholder="e.g. 080 1234 5678" required maxlength="30"></label></div><label>EMAIL ADDRESS <span class="optional">OPTIONAL</span><input name="email" autocomplete="email" type="email" placeholder="you@example.com" maxlength="254"></label><div class="form-row"><label>YOUR AREA / COMMUNITY<input name="community" placeholder="Where are you based?" maxlength="100"></label><label>CHOOSE A HUB<select name="hub" required><option value="">Select a hub</option><option>Arts & Creativity</option><option>Innovation & Tech</option><option>Financial Literacy</option><option>Real Estate</option><option>Trade & Commerce</option><option>I'm still exploring</option></select></label></div><label>HOW WOULD YOU LIKE TO GET INVOLVED?<select name="involvement" required><option value="">Choose one</option><option>Learn and grow</option><option>Share my skills</option><option>Join a project</option><option>I'd like to support</option><option>I'm still exploring</option></select></label><label class="consent"><input type="checkbox" name="consent" value="yes" required><span>I agree to be contacted by the BLAZE team about my registration.</span></label><div class="trap" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div><button class="button button-gold submit-button" type="submit">Send my registration <span>↗</span></button><p class="form-status" aria-live="polite"></p><p class="privacy-note">Your details are only used to follow up on this registration.</p></form></section>
</main>
<footer class="site-footer"><a class="footer-brand" href="#home"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span class="brand-period">.</span></span></a><p>A community of possibility.<br>RCCG Oyo 12 · YAYA</p><a class="back-top" href="#home">BACK TO TOP ↑</a><div class="footer-line"></div><span class="copyright">© 2026 BLAZE · BUILT WITH PURPOSE</span><a href="admin/" class="admin-link">Team access</a></footer>
<a class="whats-new-bot" href="whats-new.php" aria-label="Check what's new at BLAZE"><span class="whats-new-label">Check what’s new <b>↗</b></span><span class="update-robot" aria-hidden="true"><i class="robot-antenna"></i><i class="robot-head"><b></b><b></b><em></em></i><i class="robot-body">✦</i><i class="robot-arm"></i><i class="robot-leg robot-leg-left"></i><i class="robot-leg robot-leg-right"></i></span></a>
<script src="assets/app.js" defer></script>
</body></html>
