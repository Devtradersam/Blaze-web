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
$email = trim((string)($_POST['email'] ?? ''));
$community = trim((string)($_POST['community'] ?? ''));
$hub = trim((string)($_POST['hub'] ?? ''));
$involvement = trim((string)($_POST['involvement'] ?? ''));
$hubs = ['Arts & Creativity', 'Innovation & Tech', 'Financial Literacy', 'Real Estate', 'Trade & Commerce', "I'm still exploring"];
$ways = ['Learn and grow', 'Share my skills', 'Join a project', "I'd like to support", "I'm still exploring"];
$digits = preg_replace('/\D+/', '', $phone) ?? '';
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) respond(422, ['ok' => false, 'message' => 'Please enter your name (2–100 characters).']);
if (strlen($digits) < 7 || strlen($digits) > 15) respond(422, ['ok' => false, 'message' => 'Please enter a valid phone number.']);
if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(422, ['ok' => false, 'message' => 'Please enter a valid email address so we can send your welcome message.']);
if (mb_strlen($community) > 100 || !in_array($hub, $hubs, true) || !in_array($involvement, $ways, true)) respond(422, ['ok' => false, 'message' => 'Please check the hub and involvement selections.']);
if (($_POST['consent'] ?? '') !== 'yes') respond(422, ['ok' => false, 'message' => 'Please agree to be contacted so we can follow up.']);

try {
    $stmt = db()->prepare('INSERT INTO registrations (name, phone, email, community, hub, involvement) VALUES (:name, :phone, :email, :community, :hub, :involvement)');
    $stmt->execute([':name' => $name, ':phone' => $phone, ':email' => $email ?: null, ':community' => $community ?: null, ':hub' => $hub, ':involvement' => $involvement]);
    $_SESSION['last_registration'] = $now;
    require_once __DIR__ . '/welcome-email.php';
    $welcomeSent = send_registration_welcome_email($name, $email, $hub);
    $message = $welcomeSent
        ? 'Thank you, ' . $name . '! Your registration was received. Please check your email for the welcome message.'
        : 'Thank you, ' . $name . '! Your registration was received, but the welcome email could not be sent. Please contact the BLAZE team.';
    respond(201, ['ok' => true, 'registration_received' => true, 'email_sent' => $welcomeSent, 'message' => $message]);
} catch (Throwable $error) {
    error_log('BLAZE registration failed: ' . $error->getMessage());
    respond(500, ['ok' => false, 'message' => 'We could not save your registration. Please try again shortly.']);
}
