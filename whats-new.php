<?php
declare(strict_types=1);
require_once __DIR__ . '/api/bootstrap.php';
$updates = [];
$updatesError = false;
try {
    $updates = db()->query('SELECT title, body, image_path, created_at FROM updates WHERE published = 1 ORDER BY created_at DESC, id DESC')->fetchAll();
} catch (Throwable $error) {
    error_log('BLAZE public updates could not load: ' . $error->getMessage());
    $updatesError = true;
}
function updateDate(string $date): string
{
    $time = strtotime($date);
    return $time ? date('F j, Y', $time) : $date;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10100f"><meta name="description" content="The latest news, milestones and updates from the BLAZE community.">
  <title>What's new · BLAZE</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="updates-page">
<header class="site-header"><a class="brand" href="./" aria-label="BLAZE home"><img src="assets/blaze-logo.jpeg" alt="BLAZE RCCG Oyo 12 Yaya"><span class="brand-word">BLAZE<span class="brand-period">.</span></span></a><nav class="main-nav"><a href="./#vision">The vision</a><a href="./#hubs">Our hubs</a><a href="./#leaders">Hub leaders</a><a href="registration.php" class="nav-cta">Join the movement <span>↗</span></a></nav></header>
<main>
  <section class="updates-hero"><div class="section-kicker">BLAZE COMMUNITY · THE LATEST</div><h1>What's<br><span>new?</span></h1><p>Stories, milestones and announcements from across our hubs.</p><a class="arrow-link" href="./">← Back to BLAZE</a></section>
  <section class="updates-feed section-pad" aria-label="Latest updates">
    <?php if ($updatesError): ?><div class="updates-empty"><span>!</span><h2>Updates are temporarily unavailable.</h2><p>Check the MySQL details in <code>db.php</code> and confirm that <code>schema.sql</code> has been imported in phpMyAdmin.</p></div><?php elseif (!$updates): ?><div class="updates-empty"><span>✳</span><h2>Our story is just getting started.</h2><p>Check back soon for news and updates from the BLAZE community.</p></div><?php else: ?>
      <?php foreach ($updates as $update): ?><article class="public-update"><div class="public-update-copy"><div class="section-kicker"><?= e(updateDate((string)$update['created_at'])) ?> <span>·</span> BLAZE UPDATE</div><h2><?= e($update['title']) ?></h2><p><?= nl2br(e((string)$update['body'])) ?></p></div><?php if ($update['image_path']): ?><img class="public-update-image" src="<?= e((string)$update['image_path']) ?>" alt="Photo for <?= e((string)$update['title']) ?>" loading="lazy"><?php endif; ?></article><?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>
<footer class="site-footer"><a class="footer-brand" href="./"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span class="brand-period">.</span></span></a><p>A community of possibility.<br>RCCG Oyo 12 · YAYA</p><a class="back-top" href="./">BACK TO BLAZE ↗</a><div class="footer-line"></div><span class="copyright">© 2026 BLAZE · BUILT WITH PURPOSE</span></footer>
</body></html>
