<?php
declare(strict_types=1);
require_once __DIR__ . '/../api/bootstrap.php';
$passwordConfigured = (string)getenv('BLAZE_ADMIN_PASSWORD') !== '';
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $loginError = 'This form expired. Refresh and try again.';
    } elseif (!$passwordConfigured) {
        $loginError = 'Admin access is not configured. Set BLAZE_ADMIN_PASSWORD on the server.';
    } elseif (hash_equals((string)getenv('BLAZE_ADMIN_PASSWORD'), (string)($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: /admin/');
        exit;
    } else {
        usleep(350000);
        $loginError = 'That password did not match. Please try again.';
    }
}
if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
    }
    session_destroy();
    header('Location: /admin/');
    exit;
}
$loggedIn = !empty($_SESSION['admin_authenticated']);
$csrf = csrf_token();
if ($loggedIn && isset($_GET['export'])) {
    $rows = db()->query('SELECT id, name, phone, email, community, hub, involvement, created_at FROM registrations ORDER BY created_at DESC, id DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="blaze-registrations-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Area / community', 'Hub', 'Involvement', 'Registered']);
    foreach ($rows as $row) fputcsv($out, array_values($row));
    fclose($out);
    exit;
}
$registrations = [];
$total = $today = $hubCounts = [];
$hubFilter = trim((string)($_GET['hub'] ?? ''));
$query = trim((string)($_GET['q'] ?? ''));
if ($loggedIn) {
    $pdo = db();
    $total = (int)$pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
    $today = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE date(created_at, 'localtime') = date('now', 'localtime')")->fetchColumn();
    $hubCounts = $pdo->query('SELECT hub, COUNT(*) AS total FROM registrations GROUP BY hub ORDER BY total DESC')->fetchAll();
    $where = []; $params = [];
    if ($hubFilter !== '') { $where[] = 'hub = :hub'; $params[':hub'] = $hubFilter; }
    if ($query !== '') { $where[] = '(name LIKE :q OR phone LIKE :q OR email LIKE :q OR community LIKE :q)'; $params[':q'] = '%' . $query . '%'; }
    $sql = 'SELECT id, name, phone, email, community, hub, involvement, created_at FROM registrations' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC, id DESC LIMIT 250';
    $stmt = $pdo->prepare($sql); $stmt->execute($params); $registrations = $stmt->fetchAll();
}
function adminDate(string $date): string { $time = strtotime($date . ' UTC'); return $time ? date('M j, Y · g:i a', $time) : $date; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= $loggedIn ? 'Registrations' : 'Team access' ?> · BLAZE</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="../assets/admin.css"></head><body>
<?php if (!$loggedIn): ?>
<main class="login-wrap"><a class="login-brand" href="../"><img src="../assets/blaze-logo.jpeg" alt=""><span>BLAZE<span>.</span></span></a><div class="login-card"><div class="eyebrow">TEAM WORKSPACE</div><h1>Welcome<br>back.</h1><p>Sign in to view BLAZE registrations.</p><?php if (!$passwordConfigured): ?><div class="notice">Admin access is not configured yet. Set the <code>BLAZE_ADMIN_PASSWORD</code> environment variable on your server.</div><?php endif; ?><?php if ($loginError): ?><div class="error-message"><?= e($loginError) ?></div><?php endif; ?><form method="post"><input type="hidden" name="action" value="login"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><label>ADMIN PASSWORD<input type="password" name="password" required autocomplete="current-password" autofocus></label><button class="button" type="submit">Sign in <span>↗</span></button></form><a class="back-link" href="../">← Back to BLAZE</a></div><p class="login-foot">PRIVATE TEAM ACCESS · BLAZE 2026</p></main>
<?php else: ?>
<header class="dash-header"><a class="dash-brand" href="../"><img src="../assets/blaze-logo.jpeg" alt=""><span>BLAZE<span>.</span></span></a><div class="header-right"><span class="secure-label"><i></i> PRIVATE TEAM VIEW</span><a href="?logout=1" class="logout">Sign out ↗</a></div></header>
<main class="dashboard"><div class="dash-top"><div><div class="eyebrow">BLAZE · TEAM DASHBOARD</div><h1>Registrations<span>.</span></h1><p>People ready to learn, contribute and grow with the community.</p></div><a class="export-button" href="?export=1">↓ <span>Export CSV</span></a></div>
<section class="metric-grid"><article class="metric metric-dark"><span>TOTAL REGISTRATIONS</span><strong><?= number_format($total) ?></strong><small>All submissions received</small><b class="metric-mark">↗</b></article><article class="metric"><span>RECEIVED TODAY</span><strong><?= number_format($today) ?></strong><small>New registrations today</small><b class="metric-mark">✳</b></article><article class="metric"><span>HUBS REPRESENTED</span><strong><?= count($hubCounts) ?></strong><small>With at least one registration</small><b class="metric-mark">⌘</b></article></section>
<section class="hub-summary"><div class="summary-head"><div><div class="eyebrow">COMMUNITY SNAPSHOT</div><h2>Interest by hub</h2></div><span><?= count($hubCounts) ?> active <?= count($hubCounts) === 1 ? 'hub' : 'hubs' ?></span></div><?php if (!$hubCounts): ?><p class="empty-note">Hub interest will show here when registrations come in.</p><?php else: $maxHub = max(array_map(static fn($r) => (int)$r['total'], $hubCounts)); ?><div class="hub-bars"><?php foreach ($hubCounts as $item): ?><div class="hub-bar-row"><span><?= e($item['hub']) ?></span><div class="bar-track"><i style="width:<?= max(5, (int)round(((int)$item['total'] / $maxHub) * 100)) ?>%"></i></div><strong><?= (int)$item['total'] ?></strong></div><?php endforeach; ?></div><?php endif; ?></section>
<section class="people-section"><div class="people-heading"><div><div class="eyebrow">THE PEOPLE</div><h2>Latest registrations</h2></div><span><?= count($registrations) ?> shown<?= $total > 250 ? ' · latest 250' : '' ?></span></div><form class="filters" method="get"><label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= e($query) ?>" placeholder="Search name, phone, email…"></label><select name="hub"><option value="">All hubs</option><?php foreach (['Arts & Creativity','Innovation & Tech','Financial Literacy','Real Estate','Trade & Commerce',"I'm still exploring"] as $option): ?><option value="<?= e($option) ?>" <?= $hubFilter === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select><button type="submit">Filter</button><?php if ($hubFilter || $query): ?><a href="./">Clear</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>NAME</th><th>CONTACT</th><th>HUB</th><th>GETTING INVOLVED</th><th>REGISTERED</th></tr></thead><tbody><?php foreach ($registrations as $r): ?><tr><td><strong><?= e($r['name']) ?></strong><small><?= e($r['community'] ?: 'Area not provided') ?></small></td><td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?php if ($r['email']): ?><small><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></small><?php endif; ?></td><td><span class="hub-pill"><?= e($r['hub']) ?></span></td><td><?= e($r['involvement']) ?></td><td class="date-cell"><?= e(adminDate((string)$r['created_at'])) ?></td></tr><?php endforeach; ?><?php if (!$registrations): ?><tr><td colspan="5" class="empty-table"><?= $total === 0 ? 'No registrations yet. New people will appear here when they submit the form.' : 'No registrations match those filters.' ?></td></tr><?php endif; ?></tbody></table></div></section>
<footer class="dash-footer"><span>© 2026 BLAZE · RCCG OYO 12</span><a href="../">View public website ↗</a></footer></main>
<?php endif; ?></body></html>
