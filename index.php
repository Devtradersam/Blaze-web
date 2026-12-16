<?php

declare(strict_types=1);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10100f">
  <meta name="description" content="BLAZE is a community vision for information, support and lasting impact across RCCG Oyo 12. Find your hub and register your interest.">
  <title>BLAZE — Build what comes next</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>">
</head>

<body>
  <div class="announcement" aria-label="A new chapter begins — 18 December 2026, Christmas Concert">
    <div class="announcement-track" aria-hidden="true">
      <div class="announcement-copy"><?php for ($i = 0; $i < 5; $i++): ?><?php if ($i > 0): ?><span class="announcement-separator">·</span><?php endif; ?><span class="announcement-item"><span class="live-dot"></span><span>A new chapter begins</span><span class="announcement-date">18 December 2026 · Christmas Concert</span></span><?php endfor; ?></div>
    </div>
  </div>
  <header class="site-header">
    <a class="brand" href="#home" aria-label="BLAZE home"><img src="assets/blaze-logo.jpeg" alt="BLAZE RCCG Oyo 12 Yaya"><span class="brand-word">BLAZE<span class="brand-period">.</span></span></a>
    <button class="menu-toggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
    <nav class="main-nav"><a href="#vision">The vision</a><a href="#hubs">Our hubs</a><a href="#leaders">Hub leaders</a><a href="#journey">Our journey</a><a href="#support">Support</a><a class="nav-cta" href="registration.php">Join the movement <span>↗</span></a></nav>
  </header>
  <main>
    <section class="hero" id="home">
      <div class="hero-glow"></div>
      <div class="hero-content">
        <div class="eyebrow"><span class="eyebrow-line"></span> RCCG OYO 12 · YAYA</div>
        <h1>Turn your<br>potential into <span class="accent-word">purpose<span class="spark">✳</span></span></h1>
        <p class="hero-copy">A community where young people learn, build and create opportunities together. Your next chapter starts here.</p>
        <div class="hero-actions"><a href="registration.php" class="button button-gold">Find your place <span>↗</span></a><a href="#vision" class="text-link"><span class="play">↓</span> Discover BLAZE</a></div>
        <div class="hero-note"><span class="note-icon">✦</span><span>A vision built on <strong>faith, skill and shared progress.</strong></span></div>
      </div>
      <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>
        <div class="orbit orbit-three"></div>
        <div class="sun-core"><span class="core-mark">B</span><span class="core-caption">IGNITE WHAT'S<br>POSSIBLE</span></div>
        <div class="orbit-tag tag-one"><i>✦</i> Learn</div>
        <div class="orbit-tag tag-two"><i>↗</i> Build</div>
        <div class="orbit-tag tag-three"><i>◉</i> Belong</div>
        <div class="art-caption"><span>01 / 05</span><span>GROW WITH PURPOSE</span></div>
      </div>
      <div class="hero-bottom"><span>SCROLL TO EXPLORE</span><span class="scroll-line"></span><span>01 — 05</span></div>
    </section>
    <section class="intro section-pad" id="vision">
      <div class="section-kicker">01 &nbsp; / &nbsp; THE VISION</div>
      <div class="intro-grid">
        <h2>We believe in<br><span>what we can build</span><br>together.</h2>
        <div class="intro-copy">
          <p class="large-copy">BLAZE is a growing community helping young people turn ideas into action through practical learning, meaningful support and shared opportunity.</p>
          <p>Rooted in RCCG Oyo 12, the vision is simple: create a place to grow, contribute and leave a track record that opens doors for others.</p><a class="arrow-link" href="#hubs">Explore the hubs <span>↗</span></a>
        </div>
      </div>
      <div class="stats-row">
        <div><strong>08</strong><span>HUBS TO EXPLORE</span></div>
        <div><strong>01</strong><span>COMMUNITY, MANY POSSIBILITIES</span></div>
        <div><strong>∞</strong><span>WAYS TO MAKE AN IMPACT</span></div>
      </div>
    </section>
    <section class="photo-stories" aria-labelledby="stories-title">
      <div class="photo-stories-inner">
        <div class="section-kicker">BLAZE, THROUGH THE YEARS</div>
        <div class="photo-stories-heading">
          <h2 id="stories-title">People show up.<br><span>Possibilities open.</span></h2>
          <p>Every gathering holds a story: new ideas, shared effort and progress worth celebrating.</p>
        </div>
        <div class="story-grid">
          <figure class="story-card story-card-tall"><img src="assets/images/community/economic-summit.jpg" alt="A young attendee listens during the BLAZE Economic Summit" loading="lazy">
            <figcaption>Listening. Asking. Growing.</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/summit-audience.jpg" alt="Attendees gathered for a BLAZE summit" loading="lazy">
            <figcaption>Making space for new ideas</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/summit-stage.jpg" alt="A BLAZE summit stage prepared for a gathering" loading="lazy">
            <figcaption>Gathered around a shared vision</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/community-celebration.jpg" alt="BLAZE community members celebrating an achievement" loading="lazy">
            <figcaption>Celebrating what we build</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/young-members.jpg" alt="Young people gathered at a BLAZE event" loading="lazy">
            <figcaption>In the room, learning together</figcaption>
          </figure>
        </div>
      </div>
    </section>
    <section class="photo-stories photo-stories-bright" aria-labelledby="milestones-title">
      <div class="photo-stories-inner">
        <div class="section-kicker">MOMENTS THAT MOVE US FORWARD</div>
        <div class="photo-stories-heading">
          <h2 id="milestones-title">Effort deserves<br><span>to be seen.</span></h2>
          <p>From first steps to proud milestones, these are the faces and moments behind the BLAZE community.</p>
        </div>
        <div class="story-grid story-grid-awards" aria-label="BLAZE milestone photos">
          <figure class="story-card story-card-tall"><img src="assets/images/community/dinner-awards.jpg" alt="BLAZE members presenting an award at a dinner event" loading="lazy">
            <figcaption>Recognizing talent</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/talent-awards.jpg" alt="Talent award recipients celebrate their achievement" loading="lazy">
            <figcaption>Hard work, celebrated</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/hub-recognition.jpg" alt="BLAZE team members at a hub event" loading="lazy">
            <figcaption>Building together</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/blaze-team.jpg" alt="BLAZE community members stand together after an event" loading="lazy">
            <figcaption>A community in motion</figcaption>
          </figure>
          <figure class="story-card"><img src="assets/images/community/student-support.jpg" alt="A student receives support at a BLAZE event" loading="lazy">
            <figcaption>Opening doors for others</figcaption>
          </figure>
        </div>
      </div>
    </section>
    <section class="hubs section-pad" id="hubs">
      <div class="section-heading">
        <div>
          <div class="section-kicker">02 &nbsp; / &nbsp; FIND YOUR HUB</div>
          <h2>What lights<br><span>you up?</span></h2>
        </div>
        <p>Bring what you know. Get curious about what you don't. There's room to learn, share and make something real.</p>
      </div>
      <div class="hub-grid">
        <a class="hub-card hub-arts" href="registration.php?hub=Arts%20%26%20Creativity"><span class="hub-number">01</span><span class="hub-icon">✳</span>
          <h3>Arts &<br>Creativity</h3><span class="hub-foot">Make ideas visible <b>↗</b></span>
        </a>
        <a class="hub-card hub-tech" href="registration.php?hub=Innovation%20%26%20Tech"><span class="hub-number">02</span><span class="hub-icon">⌘</span>
          <h3>Innovation<br>& Tech</h3><span class="hub-foot">Shape what’s next <b>↗</b></span>
        </a>
        <a class="hub-card hub-money" href="registration.php?hub=Financial%20Literacy"><span class="hub-number">03</span><span class="hub-icon">₦</span>
          <h3>Financial<br>Literacy</h3><span class="hub-foot">Build confidence with money <b>↗</b></span>
        </a>
        <a class="hub-card hub-estate" href="registration.php?hub=Real%20Estate"><span class="hub-number">04</span><span class="hub-icon">⌂</span>
          <h3>Real<br>Estate</h3><span class="hub-foot">Create lasting value <b>↗</b></span>
        </a>
        <a class="hub-card hub-trade" href="registration.php?hub=Trade%20%26%20Commerce"><span class="hub-number">05</span><span class="hub-icon">⇄</span>
          <h3>Trade &<br>Commerce</h3><span class="hub-foot">Turn exchange into growth <b>↗</b></span>
        </a>
        <a class="hub-card hub-craft" href="registration.php?hub=Technical%20Trades%20and%20Craftsmanship"><span class="hub-number">06</span><span class="hub-icon">⚒</span><h3>Technical Trades<br>&amp; Craftsmanship</h3><span class="hub-foot">Make skill your craft <b>↗</b></span></a>
        <a class="hub-card hub-research" href="registration.php?hub=Research"><span class="hub-number">07</span><span class="hub-icon">⌕</span><h3>Research</h3><span class="hub-foot">Explore what’s possible <b>↗</b></span></a>
        <a class="hub-card hub-agriculture" href="registration.php?hub=Agricultural"><span class="hub-number">08</span><span class="hub-icon">✳</span><h3>Agricultural</h3><span class="hub-foot">Grow new possibilities <b>↗</b></span></a>
      </div>
      <p class="hubs-footnote">Start with what you have. Grow into what you imagine.</p>
    </section>
    <section class="leaders section-pad" id="leaders">
      <div class="section-heading">
        <div>
          <div class="section-kicker">MEET THE PEOPLE BEHIND THE HUBS</div>
          <h2>Guided by people<br><span>who build.</span></h2>
        </div>
        <p>Get to know the leaders helping each hub turn ideas into action.</p>
      </div>
      <div class="leader-grid">
        <article class="leader-card">
          <div class="leader-photo leader-photo-arts"><img src="assets/images/2.webp" alt="Adekunle Fatunde, Arts and Creativity hub leader" loading="lazy"></div>
          <div class="leader-info"><span class="leader-hub">ARTS &amp; CREATIVITY</span>
            <h3>Adekunle Oluwatosin Fatunde</h3>
            <p>Additional profile details coming soon.</p>
          </div>
        </article>
        <article class="leader-card">
          <div class="leader-photo leader-photo-tech"><img src="assets/images/innovation-tech-leader.jpg" alt="Oyesanya Samuel, Innovation and Tech hub leader" loading="lazy"></div>
          <div class="leader-info"><span class="leader-hub">INNOVATION &amp; TECH</span>
            <h3>Oyesanya Samuel</h3>
            <p>CEO/Founder, Aether Industries, Food Subscribe, and Million Calls</p>
          </div>
        </article>
        <article class="leader-card">
          <div class="leader-photo leader-photo-money" role="img" aria-label="Portrait to be added for the Financial Literacy hub leader"><span>PHOTO</span></div>
          <div class="leader-info"><span class="leader-hub">FINANCIAL LITERACY</span>
            <h3>Paul</h3>
            <p>Hub leader</p>
          </div>
        </article>
        <article class="leader-card">
          <div class="leader-photo leader-photo-estate"><img src="assets/images/1.JPG" alt="Dickson Onajomo, Real Estate hub leader" loading="lazy"></div>
          <div class="leader-info"><span class="leader-hub">REAL ESTATE</span>
            <h3>Dickson Onajomo</h3>
            <p>Chief Executive Officer (CEO), The Flames Realm Nigeria Limited</p>
          </div>
        </article>
        <article class="leader-card">
          <div class="leader-photo leader-photo-trade" role="img" aria-label="Portrait to be added for the Trade and Commerce hub leader"><span>PHOTO</span></div>
          <div class="leader-info"><span class="leader-hub">TRADE &amp; COMMERCE</span>
            <h3>Mercy</h3>
            <p>Hub leader</p>
          </div>
        </article>
        <article class="leader-card">
          <div class="leader-photo leader-photo-craft"><img src="assets/images/4.jpeg" alt="Temitope Ajayi, Founder and CEO of Temmydee Technical Company" loading="lazy"></div>
          <div class="leader-info"><span class="leader-hub">TECHNICAL TRADES &amp; CRAFTSMANSHIP</span>
            <h3>Temitope Ajayi</h3>
            <p>Founder/CEO of TEMMYDEE TECHNICAL COMPANY</p>
          </div>
        </article>
        <article class="leader-card"><div class="leader-photo leader-photo-research" role="img" aria-label="Portrait pending for Research hub leader"><span>PHOTO PENDING</span></div><div class="leader-info"><span class="leader-hub">RESEARCH</span><h3>Dr. Samson Onyekwelu</h3><p>Hub leader</p></div></article>
        <article class="leader-card"><div class="leader-photo leader-photo-agriculture" role="img" aria-label="Portrait pending for Agricultural hub leader"><span>PHOTO PENDING</span></div><div class="leader-info"><span class="leader-hub">AGRICULTURAL</span><h3>Dr. Adeniji Alajo</h3><p>Hub leader</p></div></article>
      </div>
    </section>
    <section class="pyp-section" aria-labelledby="pyp-title">
      <div class="pyp-inner">
        <figure class="pyp-portrait"><img src="assets/images/community/pyp-portrait.png?v=2" alt="BLAZE PYP in a navy suit" loading="lazy"></figure>
        <div class="pyp-copy">
          <div class="section-kicker">From Provincial Youth Pastor’s desk</div>
          <h2 id="pyp-title">The PYP<br><span>speech.</span></h2>
          <blockquote class="pyp-quote pyp-speech" tabindex="0" aria-label="Scrollable Provincial Youth Pastor speech">
            <p>It is with great joy, profound optimism, and a strong sense of purpose that I welcome you to BLAZE legacy.com. This is a transformative initiative designed to empower BLAZE members (and other interested young adults) economically, intellectually, and strategically.</p>
            <p>We live in a world where opportunities abound, yet the ability to recognize, harness, and maximize these opportunities remains a defining factor between potential and achievement. In a rapidly evolving economic landscape, the future belongs not merely to those who dream, but to those who think strategically, collaborate intelligently, develop relevant competencies, and position themselves to create and sustain wealth.</p>
            <p>As a ministry committed to raising a generation of purposeful, responsible, and impactful young people, we recognize that spiritual development and economic empowerment are not mutually exclusive. Indeed, this vision is to nurture young people who are spiritually grounded, intellectually sound, professionally competent, financially independent, and socially influential.</p>
            <p>This is therefore much more than a conventional youth program. It is a deliberate investment in human capacity, a platform for strategic collaboration, and a movement towards sustainable financial advancement.</p>
            <p>Through our carefully structured hubs, each led by capable and committed leaders, we intend to create an ecosystem where ideas are nurtured, talents are developed, opportunities are explored, partnerships are forged, and collective intelligence is translated into tangible economic results. We believe that when individuals with diverse skills, experiences, resources, and aspirations come together with a common vision, extraordinary possibilities emerge.</p>
            <p>Our aspiration is to move beyond the limitations of isolated efforts and embrace the enormous possibilities of shared knowledge, strategic alliances, entrepreneurial innovation, investment consciousness, and mutual support. We desire to see BLAZE members and other interested young people transition from merely seeking opportunities to becoming creators of opportunities; from consuming economic value to generating it; and from individual success stories to a thriving community of financially empowered people.</p>
            <p>I invite every BLAZE member, young person, professional, entrepreneur, aspiring business owner, investor, and person of goodwill to join us on this exciting journey. Bring your ideas, your skills, your experiences, your networks, and your willingness to learn. Together, we can build something enduring, impactful, and generational.</p>
            <p>Our conviction is that <strong>the prosperity of a generation is not built by chance, but by vision, knowledge, discipline, collaboration, and deliberate action.</strong></p>
            <p>Welcome to BLAZE legacy hub, where potential meets opportunity, where ideas become enterprises, where collaboration produces advancement, and where young people are equipped to take their rightful place in shaping the economic future.</p>
            <p>Together, we will think strategically, grow exponentially, prosper collectively, and make lasting impact.</p>
            <p>Welcome aboard!</p>
          </blockquote>
          <div class="pyp-scroll-hint">Scroll here to continue reading <span>↓</span></div>
          <div class="pyp-name">Pastor Ayokunnumi Jesubunmi</div>
          <div class="pyp-role">Provincial Youth Pastor<br>Oyo Province 12 YAYA (BLAZE)</div>
        </div>
      </div>
    </section>
    <section class="quote-section">
      <div class="quote-mark">“</div>
      <blockquote>The vision will not wait.<br><span>It starts with what we have.</span></blockquote>
      <div class="quote-by"><span class="quote-rule"></span> A PRINCIPLE WE BUILD BY</div>
      <div class="quote-orb"><img src="assets/images/community/blaze-team.jpg" alt="BLAZE team members at the Economic Summit" loading="lazy"></div>
    </section>
    <section class="statement-section" aria-labelledby="statements-title">
      <div class="statement-inner">
        <div class="section-kicker">WHAT GUIDES US</div>
        <h2 id="statements-title">Vision &amp; mission</h2>
        <div class="statement-grid">
          <article class="statement-card"><span>01 / OUR VISION</span>
            <p>To build a thriving, united, and transformational BLAZE community that inspires excellence, develops future leaders, creates life-changing opportunities, and produces measurable and extraordinary impact across generations.</p>
          </article>
          <article class="statement-card"><span>02 / OUR MISSION</span>
            <p>To unite past and present BLAZE executives in a shared commitment to strategic thinking, purposeful collaboration, mentorship, resource mobilisation, and accountable action, developing and implementing short-, medium-, and long-term initiatives that empower members spiritually, academically, professionally, entrepreneurially, and socially.</p>
          </article>
        </div>
      </div>
    </section>
    <section class="strategy-section" aria-labelledby="strategy-title">
      <div class="strategy-inner">
        <div class="section-kicker">THE BLAZE LEGACY SUMMIT</div>
        <h2 id="strategy-title">A shared strategy.<br><span>A lasting legacy.</span></h2>
        <div class="strategy-objectives">
          <h3>Our strategic objectives</h3>
          <ul>
            <li><strong>Unity across generations:</strong> Build a strong bridge between past and present executives, preserving institutional knowledge and fostering enduring relationships.</li>
            <li><strong>Leadership development:</strong> Identify, mentor, and equip a new generation of competent, visionary, and responsible leaders.</li>
            <li><strong>Career and entrepreneurial advancement:</strong> Create platforms for career guidance, professional networking, skills acquisition, business development, and employment opportunities.</li>
            <li><strong>Member support and empowerment:</strong> Develop systems through which members can access relevant information, mentorship, resources, and support during critical stages of life.</li>
            <li><strong>Strategic growth and innovation:</strong> Encourage members to identify challenges, develop practical solutions, and create opportunities that produce tangible results.</li>
            <li><strong>Measurable and sustainable impact:</strong> Establish clear goals, performance indicators, timelines, responsible teams, and periodic reviews for every major initiative.</li>
          </ul>
        </div>
        <div class="strategy-phases">
          <h3>Our three-phase growth framework</h3>
          <div class="strategy-phase-grid">
            <article><span>SHORT TERM · 0–6 MONTHS</span><h4>Foundation and quick wins</h4><p>Reconnect past and present executives, map members’ skills and needs, establish a database, form working teams, launch mentorship connections, and identify initiatives that can deliver visible early results.</p></article>
            <article><span>MEDIUM TERM · 6–24 MONTHS</span><h4>Expansion and measurable growth</h4><p>Establish sustainable mentorship programmes, career and entrepreneurship initiatives, skills-development opportunities, strategic partnerships, and structured member-support systems.</p></article>
            <article><span>LONG TERM · 2–5 YEARS AND BEYOND</span><h4>Institutionalisation and generational impact</h4><p>Build a sustainable BLAZE development ecosystem with established partnerships, enduring programmes, successful member-led ventures, a strong leadership succession system, and an expanding network of people positively influencing society.</p></article>
          </div>
        </div>
      </div>
    </section>
    <section class="journey section-pad" id="journey">
      <div class="section-kicker">03 &nbsp; / &nbsp; THE JOURNEY</div>
      <div class="journey-heading">
        <h2>Small steps.<br><span>Lasting momentum.</span></h2>
        <p>We grow through learning, action and regular reflection. Every season gives us a stronger foundation for the next.</p>
      </div>
      <div class="timeline">
        <div class="timeline-line"></div>
        <article class="phase">
          <div class="phase-dot">01</div>
          <div class="phase-meta">FIRST TWO MONTHS <span>·</span> ORIENTATION</div>
          <h3>Get grounded</h3>
          <p>Build a shared foundation in your hub and learn the basics together.</p><span class="phase-status">THE FOUNDATION</span>
        </article>
        <article class="phase">
          <div class="phase-dot">02</div>
          <div class="phase-meta">NEXT <span>·</span> DISCOVERY</div>
          <h3>Find the opportunity</h3>
          <p>Explore your interests, shape ideas and decide what to build.</p><span class="phase-status">THE POSSIBILITY</span>
        </article>
        <article class="phase">
          <div class="phase-dot">03</div>
          <div class="phase-meta">THEN <span>·</span> ACTION</div>
          <h3>Make it real</h3>
          <p>Put plans into motion and make the most of the opportunities we create.</p><span class="phase-status">THE MOMENTUM</span>
        </article>
      </div>
    </section>
    <section class="community">
      <div class="community-inner">
        <div class="section-kicker">BUILT BY PEOPLE, FOR PEOPLE</div>
        <h2>Bring your spark.<br><span>We'll build from there.</span></h2>
        <p>Every member brings a different strength. Progress happens when we learn from each other, show up and keep moving.</p><a href="registration.php" class="button button-dark">Become part of BLAZE <span>↗</span></a>
        <div class="community-stamp">B<br><small>GROW TOGETHER</small></div>
      </div>
    </section>
    <section class="support section-pad" id="support">
      <div class="support-left">
        <div class="section-kicker">04 &nbsp; / &nbsp; HELP THE VISION GROW</div>
        <h2>Good things grow<br>with <span>your support.</span></h2>
      </div>
      <div class="support-right">
        <p>Every contribution helps create more room for learning, collaboration and opportunity across our hubs.</p>
        <p class="support-note">Want to support BLAZE? Register your interest and choose “I’d like to support” — our team will share the right next step with you.</p><a class="arrow-link" href="registration.php?involvement=I%27d%20like%20to%20support">Start a conversation <span>↗</span></a>
      </div>
    </section>
    <section class="register section-pad" id="register">
      <div class="register-intro">
        <div class="section-kicker">05 &nbsp; / &nbsp; YOUR NEXT CHAPTER</div>
        <h2>Let's make<br><span>it happen.</span></h2>
        <p>Tell us a little about yourself. We’ll get in touch about getting involved with BLAZE.</p>
        <div class="form-aside"><span>✦</span> Come as you are.<br>There’s space to grow.</div>
      </div>
      <div class="register-invitation">
        <p>Ready to find your place in the BLAZE community? Tell us a little about yourself and our team will get in touch.</p><a href="registration.php" class="button button-gold">Go to registration <span>↗</span></a>
      </div>
    </section>
  </main>
  <footer class="site-footer"><a class="footer-brand" href="#home"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span class="brand-period">.</span></span></a>
    <p>A community of possibility.<br>RCCG Oyo 12 · YAYA</p><a class="back-top" href="#home">BACK TO TOP ↑</a>
    <div class="footer-line"></div><span class="copyright">© 2026 BLAZE · BUILT WITH PURPOSE</span><a href="admin.php" class="admin-link">Team access</a>
  </footer>
  <a class="whats-new-bot" href="whats-new.php" aria-label="Check what's new at BLAZE"><span class="whats-new-label">Check what’s new <b>↗</b></span><span class="update-robot" aria-hidden="true"><i class="robot-antenna"></i><i class="robot-head"><b></b><b></b><em></em></i><i class="robot-body">✦</i><i class="robot-arm"></i><i class="robot-leg robot-leg-left"></i><i class="robot-leg robot-leg-right"></i></span></a>
  <script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>" defer></script>
</body>

</html>
