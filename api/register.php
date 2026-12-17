<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['ok' => false, 'message' => 'This form accepts registrations only.']);
if (!csrf_valid($_POST['csrf_token'] ?? null)) respond(419, ['ok' => false, 'message' => 'Your form has expired. Please refresh the page and try again.']);
if (!empty($_POST['website'])) respond(200, ['ok' => true, 'message' => 'Thanks — your registration has been received.']);

$now = time();
if (isset($_SESSION['last_registration']) && $now - (int)$_SESSION['last_registration'] < 15) {
    respond(429, ['ok' => false, 'message' => 'Please wait a moment before submitting again.']);
}
$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$community = trim((string)($_POST['community'] ?? ''));
$province = trim((string)($_POST['province'] ?? ''));
$otherDetails = trim((string)($_POST['other_details'] ?? ''));
$parish = trim((string)($_POST['parish'] ?? ''));
$recommendedBy = trim((string)($_POST['recommended_by'] ?? ''));
$ageBracket = trim((string)($_POST['age_bracket'] ?? ''));
$gender = trim((string)($_POST['gender'] ?? ''));
$hub = trim((string)($_POST['hub'] ?? ''));
$involvement = trim((string)($_POST['involvement'] ?? ''));
$hubs = ['Arts & Creativity', 'Innovation & Tech', 'Financial Literacy', 'Real Estate', 'Trade & Commerce', 'Technical Trades and Craftsmanship', 'Research', 'Agricultural'];
$ways = ['Learn and grow (Interest Based)', 'Share my expertise', 'Join a project', "I'd like to support"];
$provinces = ['RCCG OYO 12', 'RCCG OYO 22', 'RCCG OYO 25', 'Others'];
$ages = ['16–24', '25–34', '35–44', '45–50'];
$genders = ['Female', 'Male', 'Prefer not to say'];
$digits = preg_replace('/\D+/', '', $phone) ?? '';
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) respond(422, ['ok' => false, 'message' => 'Please enter your name (2–100 characters).']);
if (strlen($digits) < 7 || strlen($digits) > 15) respond(422, ['ok' => false, 'message' => 'Please enter a valid phone number.']);
if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(422, ['ok' => false, 'message' => 'Please enter a valid email address so we can send your welcome message.']);
if (!in_array($province, $provinces, true) || !in_array($ageBracket, $ages, true) || !in_array($gender, $genders, true) || ($province !== 'Others' && (mb_strlen($parish) < 1 || mb_strlen($parish) > 120)) || mb_strlen($community) > 100 || ($province === 'Others' && (mb_strlen($otherDetails) < 1 || mb_strlen($otherDetails) > 100 || mb_strlen($recommendedBy) < 1 || mb_strlen($recommendedBy) > 100)) || !in_array($hub, $hubs, true) || !in_array($involvement, $ways, true)) respond(422, ['ok' => false, 'message' => 'Please check your fellowship and registration details.']);
if (($_POST['consent'] ?? '') !== 'yes') respond(422, ['ok' => false, 'message' => 'Please agree to be contacted so we can follow up.']);

try {
    $pdo = db();
    $existing = $pdo->prepare('SELECT id FROM registrations WHERE email = :email LIMIT 1');
    $existing->execute([':email' => $email]);
    if ($existing->fetchColumn() !== false) {
        respond(409, ['ok' => false, 'message' => 'This email address is already registered. Please use a different email address.']);
    }
    $stmt = $pdo->prepare('INSERT INTO registrations (name, phone, email, community, hub, involvement, province, parish, other_details, recommended_by, age_bracket, gender) VALUES (:name, :phone, :email, :community, :hub, :involvement, :province, :parish, :other_details, :recommended_by, :age_bracket, :gender)');
    $stmt->execute([':name' => $name, ':phone' => $phone, ':email' => $email ?: null, ':community' => $community ?: null, ':hub' => $hub, ':involvement' => $involvement, ':province' => $province, ':parish' => $province === 'Others' ? null : $parish, ':other_details' => $province === 'Others' ? $otherDetails : null, ':recommended_by' => $province === 'Others' ? $recommendedBy : null, ':age_bracket' => $ageBracket, ':gender' => $gender]);
    $_SESSION['last_registration'] = $now;
    require_once __DIR__ . '/welcome-email.php';
    $eligibleProvince = in_array($province, ['RCCG OYO 12', 'RCCG OYO 22', 'RCCG OYO 25'], true);
    $eligibleAge = $ageBracket === '16–24';
    $eligible = $eligibleProvince && $eligibleAge;
    $reason = !$eligibleAge ? 'age' : (!$eligibleProvince ? 'worship' : '');
    $emailResult = send_registration_welcome_email($name, $email, $hub, $eligible, $province, $reason);
    respond(201, [
        'ok' => true,
        'registration_received' => true,
        'email_sent' => $emailResult['sent'],
        'email_error' => $emailResult['error'],
        'eligible' => $eligible,
        'message' => 'Thank you for your participation. Complete registration by checking email.',
    ]);
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        respond(409, ['ok' => false, 'message' => 'This email address is already registered. Please use a different email address.']);
    }
    error_log('BLAZE registration failed: ' . $error->getMessage());
    respond(500, ['ok' => false, 'message' => 'We could not save your registration. Please try again shortly.']);
} catch (Throwable $error) {
    error_log('BLAZE registration failed: ' . $error->getMessage());
    respond(500, ['ok' => false, 'message' => 'We could not save your registration. Please try again shortly.']);
}
