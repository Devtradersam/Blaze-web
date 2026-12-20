<?php
declare(strict_types=1);
require_once __DIR__ . '/api/bootstrap.php';
$passwordConfigured = BLAZE_ADMIN_PASSWORD !== '' && BLAZE_ADMIN_PASSWORD !== 'CHANGE_THIS_TO_A_LONG_PRIVATE_PASSWORD';
$databaseConfigured = BLAZE_DB_NAME !== 'YOUR_DATABASE_NAME' && BLAZE_DB_USER !== 'YOUR_DATABASE_USER' && BLAZE_DB_PASS !== 'YOUR_DATABASE_PASSWORD';
$setupComplete = $passwordConfigured && $databaseConfigured;
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $loginError = 'This form expired. Refresh and try again.';
    } elseif (!$setupComplete) {
        $loginError = 'Complete the database and admin password setup in db.php first.';
    } elseif (hash_equals(BLAZE_ADMIN_PASSWORD, (string)($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: admin.php');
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
    header('Location: admin.php');
    exit;
}
$loggedIn = !empty($_SESSION['admin_authenticated']);
$csrf = csrf_token();
$updateError = '';
$emailNotice = '';
if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['create_update', 'toggle_update', 'delete_update', 'resend_welcome_email'], true)) {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $updateError = 'This form expired. Refresh and try again.';
    } else {
        $pdo = db();
        $action = (string)$_POST['action'];
        if ($action === 'resend_welcome_email') {
            $stmt = $pdo->prepare('SELECT name, email, hub, province FROM registrations WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
            $registration = $stmt->fetch();
            if (!$registration) {
                $emailNotice = 'Registration not found.';
            } elseif (empty($registration['email']) || !filter_var((string)$registration['email'], FILTER_VALIDATE_EMAIL)) {
                $emailNotice = 'This registration does not have a valid email address.';
            } else {
                require_once __DIR__ . '/api/welcome-email.php';
                $eligible = in_array($registration['province'], ['RCCG OYO 12', 'RCCG OYO 22', 'RCCG OYO 25'], true);
                $result = send_registration_welcome_email((string)$registration['name'], (string)$registration['email'], (string)$registration['hub'], $eligible, (string)$registration['province']);
                $emailNotice = $result['sent'] ? 'Welcome email sent to ' . $registration['email'] . '.' : 'Email could not be sent: ' . (string)$result['error'];
            }
        } elseif ($action === 'create_update') {
            $title = trim((string)($_POST['title'] ?? ''));
            $body = trim((string)($_POST['body'] ?? ''));
            if ($title === '' || mb_strlen($title) > 140 || $body === '' || mb_strlen($body) > 12000) {
                $updateError = 'Add a title (up to 140 characters) and update text (up to 12,000 characters).';
            } else {
                $imagePath = null;
                $upload = $_FILES['image'] ?? null;
                if (is_array($upload) && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || (int)($upload['size'] ?? 0) > 5 * 1024 * 1024) {
                        $updateError = 'The image could not be uploaded. Choose an image under 5 MB.';
                    } else {
                        $imageInfo = @getimagesize((string)$upload['tmp_name']);
                        $mime = is_array($imageInfo) ? (string)($imageInfo['mime'] ?? '') : '';
                        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                        if (!isset($extensions[$mime])) {
                            $updateError = 'Use a JPG, PNG, or WebP image.';
                        } else {
                            $uploadDir = __DIR__ . '/uploads/updates';
                            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
                                $updateError = 'The image folder is not writable on the server.';
                            } else {
                                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                                if (!move_uploaded_file((string)$upload['tmp_name'], $uploadDir . '/' . $filename)) {
                                    $updateError = 'The image could not be saved. Please try again.';
                                } else {
                                    $imagePath = 'uploads/updates/' . $filename;
                                }
                            }
                        }
                    }
                }
                if ($updateError === '') {
                    $stmt = $pdo->prepare('INSERT INTO updates (title, body, image_path) VALUES (:title, :body, :image_path)');
                    $stmt->execute([':title' => $title, ':body' => $body, ':image_path' => $imagePath]);
                    header('Location: admin.php#updates');
                    exit;
                }
            }
        } elseif ($action === 'toggle_update') {
            $stmt = $pdo->prepare('UPDATE updates SET published = CASE WHEN published = 1 THEN 0 ELSE 1 END WHERE id = :id');
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
            header('Location: admin.php#updates');
            exit;
        } else {
            $stmt = $pdo->prepare('SELECT image_path FROM updates WHERE id = :id');
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
            $imagePath = $stmt->fetchColumn();
            $delete = $pdo->prepare('DELETE FROM updates WHERE id = :id');
            $delete->execute([':id' => (int)($_POST['id'] ?? 0)]);
            if (is_string($imagePath) && str_starts_with($imagePath, 'uploads/updates/')) {
                $file = __DIR__ . '/' . $imagePath;
                if (is_file($file)) unlink($file);
            }
            header('Location: admin.php#updates');
            exit;
        }
    }
}
if ($loggedIn && isset($_GET['export'])) {
    $rows = db()->query('SELECT id, name, phone, email, community, hub, involvement, province, parish, other_details, recommended_by, age_bracket, gender, created_at FROM registrations ORDER BY created_at DESC, id DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="blaze-registrations-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Area / community', 'Hub', 'Involvement', 'Province', 'Parish', 'Others', 'Recommended by', 'Age bracket', 'Gender', 'Registered']);
    foreach ($rows as $row) fputcsv($out, array_values($row));
    fclose($out);
    exit;
}
$registrations = [];
$total = $today = $hubCounts = [];
$hubFilter = trim((string)($_GET['hub'] ?? ''));
$query = trim((string)($_GET['q'] ?? ''));
$updates = [];
if ($loggedIn) {
    $pdo = db();
    $updates = $pdo->query('SELECT id, title, body, image_path, published, created_at FROM updates ORDER BY created_at DESC, id DESC')->fetchAll();
    $total = (int)$pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
    $today = (int)$pdo->query('SELECT COUNT(*) FROM registrations WHERE DATE(created_at) = CURRENT_DATE()')->fetchColumn();
    $hubCounts = $pdo->query('SELECT hub, COUNT(*) AS total FROM registrations GROUP BY hub ORDER BY total DESC')->fetchAll();
    $where = []; $params = [];
    if ($hubFilter !== '') { $where[] = 'hub = :hub'; $params[':hub'] = $hubFilter; }
    if ($query !== '') {
        $where[] = '(name LIKE :q_name OR phone LIKE :q_phone OR email LIKE :q_email OR community LIKE :q_community)';
        $term = '%' . $query . '%';
        $params += [':q_name' => $term, ':q_phone' => $term, ':q_email' => $term, ':q_community' => $term];
    }
    $sql = 'SELECT id, name, phone, email, community, hub, involvement, province, parish, other_details, recommended_by, age_bracket, gender, created_at FROM registrations' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC, id DESC LIMIT 250';
    $stmt = $pdo->prepare($sql); $stmt->execute($params); $registrations = $stmt->fetchAll();
}
function adminDate(string $date): string { $time = strtotime($date); return $time ? date('M j, Y · g:i a', $time) : $date; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= $loggedIn ? 'Registrations' : 'Team access' ?> · BLAZE</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/admin.css"></head><body>
<?php if (!$loggedIn): ?>
<main class="login-wrap"><a class="login-brand" href="./"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span>.</span></span></a><div class="login-card"><div class="eyebrow">TEAM WORKSPACE</div><h1>Welcome<br>back.</h1><p>Sign in to view BLAZE registrations.</p><?php if (!$setupComplete): ?><div class="notice"><strong>Finish setup to enable admin access.</strong><br>Enter your Hostinger MySQL details and a private admin password in <code>db.php</code>. Run <code>schema.sql</code> in phpMyAdmin first.</div><?php elseif ($loginError): ?><div class="error-message"><?= e($loginError) ?></div><?php endif; ?><?php if ($setupComplete): ?><form method="post"><input type="hidden" name="action" value="login"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><label>ADMIN PASSWORD<input type="password" name="password" required autocomplete="current-password" autofocus></label><button class="button" type="submit">Sign in <span>↗</span></button></form><?php endif; ?><a class="back-link" href="./">← Back to BLAZE</a></div><p class="login-foot">PRIVATE TEAM ACCESS · BLAZE 2026</p></main>
<?php else: ?>
<header class="dash-header"><a class="dash-brand" href="./"><img src="assets/blaze-logo.jpeg" alt=""><span>BLAZE<span>.</span></span></a><div class="header-right"><span class="secure-label"><i></i> PRIVATE TEAM VIEW</span><a href="#updates" class="logout">What's new</a><a href="?logout=1" class="logout">Sign out ↗</a></div></header>
<main class="dashboard"><div class="dash-top"><div><div class="eyebrow">BLAZE · TEAM DASHBOARD</div><h1>Registrations<span>.</span></h1><p>People ready to learn, contribute and grow with the community.</p></div><a class="export-button" href="?export=1">↓ <span>Export CSV</span></a></div>
<section class="updates-admin" id="updates"><div class="updates-admin-heading"><div><div class="eyebrow">PUBLIC NEWS</div><h2>What's new</h2><p>Share announcements, photos and progress with the BLAZE community.</p></div><a href="whats-new.php" target="_blank" rel="noopener">View public page ↗</a></div>
<?php if ($updateError): ?><div class="error-message update-error"><?= e($updateError) ?></div><?php endif; ?>
<form class="update-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="create_update"><label>UPDATE TITLE<input type="text" name="title" maxlength="140" required placeholder="e.g. Our first hub meetup"></label><label>WRITE-UP<textarea name="body" rows="6" maxlength="12000" required placeholder="Share what's happening…"></textarea></label><label class="update-image-label">ADD A PHOTO <span>JPG, PNG or WebP · up to 5 MB</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><button type="submit" class="publish-button">Publish update <span>↗</span></button></form>
<div class="managed-updates"><div class="managed-updates-title">PUBLISHED AND DRAFT UPDATES <span><?= count($updates) ?></span></div><?php if (!$updates): ?><p class="empty-note">No updates yet. Your first published update will appear here.</p><?php else: foreach ($updates as $update): ?><article class="managed-update"><?php if ($update['image_path']): ?><img src="<?= e($update['image_path']) ?>" alt="" class="managed-update-image"><?php endif; ?><div class="managed-update-copy"><span class="managed-update-status <?= (int)$update['published'] === 1 ? 'is-published' : '' ?>"><?= (int)$update['published'] === 1 ? 'PUBLISHED' : 'HIDDEN' ?></span><h3><?= e($update['title']) ?></h3><p><?= e(mb_strimwidth((string)$update['body'], 0, 180, '…')) ?></p></div><div class="managed-update-actions"><form method="post"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="toggle_update"><input type="hidden" name="id" value="<?= (int)$update['id'] ?>"><button type="submit"><?= (int)$update['published'] === 1 ? 'Unpublish' : 'Publish' ?></button></form><form method="post" onsubmit="return confirm('Delete this update permanently?')"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="delete_update"><input type="hidden" name="id" value="<?= (int)$update['id'] ?>"><button type="submit" class="delete-update">Delete</button></form></div></article><?php endforeach; endif; ?></div></section>
<section class="metric-grid"><article class="metric metric-dark"><span>TOTAL REGISTRATIONS</span><strong><?= number_format($total) ?></strong><small>All submissions received</small><b class="metric-mark">↗</b></article><article class="metric"><span>RECEIVED TODAY</span><strong><?= number_format($today) ?></strong><small>New registrations today</small><b class="metric-mark">✳</b></article><article class="metric"><span>HUBS REPRESENTED</span><strong><?= count($hubCounts) ?></strong><small>With at least one registration</small><b class="metric-mark">⌘</b></article></section>
<section class="hub-summary"><div class="summary-head"><div><div class="eyebrow">COMMUNITY SNAPSHOT</div><h2>Interest by hub</h2></div><span><?= count($hubCounts) ?> active <?= count($hubCounts) === 1 ? 'hub' : 'hubs' ?></span></div><?php if (!$hubCounts): ?><p class="empty-note">Hub interest will show here when registrations come in.</p><?php else: $maxHub = max(array_map(static fn($r) => (int)$r['total'], $hubCounts)); ?><div class="hub-bars"><?php foreach ($hubCounts as $item): ?><div class="hub-bar-row"><span><?= e($item['hub']) ?></span><div class="bar-track"><i style="width:<?= max(5, (int)round(((int)$item['total'] / $maxHub) * 100)) ?>%"></i></div><strong><?= (int)$item['total'] ?></strong></div><?php endforeach; ?></div><?php endif; ?></section>
<section class="people-section"><div class="people-heading"><div><div class="eyebrow">THE PEOPLE</div><h2>Latest registrations</h2></div><span><?= count($registrations) ?> shown<?= $total > 250 ? ' · latest 250' : '' ?></span></div><form class="filters" method="get"><label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= e($query) ?>" placeholder="Search name, phone, email…"></label><select name="hub"><option value="">All hubs</option><?php foreach (['Arts & Creativity','Innovation & Tech','Financial Literacy','Real Estate','Trade & Commerce','Technical Trades and Craftsmanship','Research','Agricultural'] as $option): ?><option value="<?= e($option) ?>" <?= $hubFilter === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select><button type="submit">Filter</button><?php if ($hubFilter || $query): ?><a href="admin.php">Clear</a><?php endif; ?></form>
<?php if ($emailNotice): ?><div class="notice email-notice" role="status"><?= e($emailNotice) ?></div><?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>NAME</th><th>CONTACT</th><th>FELLOWSHIP</th><th>AGE / GENDER</th><th>HUB / INTEREST</th><th>REGISTERED</th><th>EMAIL</th></tr></thead><tbody><?php foreach ($registrations as $r): ?><tr><td><strong><?= e($r['name']) ?></strong><small><?= e($r['community'] ?: 'Area not provided') ?> · <?= e($r['parish'] ?: 'Parish not provided') ?></small><?php if ($r['other_details']): ?><small>Others: <?= e($r['other_details']) ?></small><?php endif; ?><?php if ($r['recommended_by']): ?><small>Recommended by <?= e($r['recommended_by']) ?></small><?php endif; ?></td><td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?php if ($r['email']): ?><small><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></small><?php endif; ?></td><td><span class="hub-pill"><?= e($r['province'] ?: '—') ?></span></td><td><?= e($r['age_bracket'] ?: '—') ?><small><?= e($r['gender'] ?: '') ?></small></td><td><?= e($r['hub']) ?><small><?= e($r['involvement']) ?></small></td><td class="date-cell"><?= e(adminDate((string)$r['created_at'])) ?></td><td><?php if ($r['email']): ?><form method="post" onsubmit="return confirm('Resend this welcome email?')"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="resend_welcome_email"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="resend-button" type="submit">Resend email</button></form><?php else: ?><span>—</span><?php endif; ?></td></tr><?php endforeach; ?><?php if (!$registrations): ?><tr><td colspan="7" class="empty-table"><?= $total === 0 ? 'No registrations yet. New people will appear here when they submit the form.' : 'No registrations match those filters.' ?></td></tr><?php endif; ?></tbody></table></div></section>
<footer class="dash-footer"><span>© 2026 BLAZE · RCCG OYO 12</span><a href="./">View public website ↗</a></footer></main>
<?php endif; ?></body></html>
