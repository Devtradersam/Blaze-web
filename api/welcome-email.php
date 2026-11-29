<?php

declare(strict_types=1);

function blaze_registration_settings(): array
{
    static $settings;
    if (is_array($settings ?? null)) return $settings;

    $path = dirname(__DIR__) . '/registration-settings.php';
    $loaded = is_file($path) ? require $path : [];
    $settings = is_array($loaded) ? $loaded : [];
    return $settings;
}

function blaze_mail_log(string $message): void
{
    $logFile = dirname(__DIR__) . '/logs/mail-errors.log';
    $line = '[' . date(DATE_ATOM) . '] ' . preg_replace('/[\r\n\x00-\x1F\x7F]+/', ' ', $message) . PHP_EOL;
    $written = @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    if ($written === false) {
        error_log('BLAZE mail log could not be written; check that logs/ is writable. ' . trim($line));
    }
}

function send_registration_welcome_email(string $name, string $email, string $hub): array
{
    $settings = blaze_registration_settings();
    $smtp = $settings['smtp'] ?? [];
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';

    if (
        !is_file($autoload) || empty($smtp['host']) || empty($smtp['username']) || empty($smtp['password'])
        || str_contains((string)$smtp['password'], 'REPLACE_WITH_') || empty($smtp['from_email'])
    ) {
        blaze_mail_log('Email not sent: SMTP settings or vendor/autoload.php are missing or incomplete.');
        return ['sent' => false, 'error' => 'Mail setup is incomplete. Check the server SMTP settings and PHPMailer installation.'];
    }

    $links = $settings['whatsapp_links'] ?? [];
    $invite = trim((string)($links[$hub] ?? ''));
    if ($invite !== '') {
        $parts = parse_url($invite);
        if (($parts['scheme'] ?? '') !== 'https' || ($parts['host'] ?? '') !== 'chat.whatsapp.com') {
            error_log('BLAZE WhatsApp invite ignored because it is not a valid chat.whatsapp.com HTTPS link.');
            $invite = '';
        }
    }

    $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeHub = htmlspecialchars($hub, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $joinSection = $invite !== ''
        ? '<p>Your hub: <strong>' . $safeHub . '</strong></p><p><a href="' . htmlspecialchars($invite, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">Join your WhatsApp hub</a></p>'
        : '<p>Your hub: <strong>' . $safeHub . '</strong></p><p>The WhatsApp invite for this hub is not available yet. The BLAZE team will share it with you soon.</p>';

    $plainJoin = $invite !== ''
        ? "Your hub: {$hub}\nJoin your WhatsApp hub: {$invite}"
        : "Your hub: {$hub}\nThe WhatsApp invite is not available yet. The BLAZE team will share it with you soon.";

    try {
        require_once $autoload;
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string)$smtp['host'];
        $mail->SMTPAuth = true;
        $mail->Username = (string)$smtp['username'];
        $mail->Password = (string)$smtp['password'];
        $mail->Port = (int)($smtp['port'] ?? 465);
        $encryption = strtolower((string)($smtp['encryption'] ?? 'ssl'));
        $mail->SMTPSecure = $encryption === 'tls'
            ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS
            : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom((string)$smtp['from_email'], (string)($smtp['from_name'] ?? 'BLAZE Community'));
        $mail->addAddress($email, $name);
        $mail->Subject = 'Welcome to BLAZE — your next step starts here';
        $mail->isHTML(true);
        $mail->Body = '<!doctype html><html><body style="margin:0;background:#f7f5f0;font-family:Arial,sans-serif;color:#171714">'
            . '<div style="max-width:600px;margin:32px auto;padding:36px 30px;background:#fff">'
            . '<p style="font-size:12px;letter-spacing:3px;color:#9a6b12;font-weight:bold">BLAZE · RCCG OYO 12</p>'
            . '<h1 style="font-size:30px;margin:24px 0 14px">Welcome, ' . $safeName . '.</h1>'
            . '<p style="font-size:16px;line-height:1.7">We’re glad you’re joining a community where young people learn, build and create opportunities together.</p>'
            . $joinSection
            . '<p style="font-size:14px;line-height:1.7">We look forward to growing with you.</p>'
            . '<p style="margin-top:28px">The BLAZE team</p></div></body></html>';
        $mail->AltBody = "Welcome to BLAZE, {$name}.\n\nWe're glad you're joining our community.\n\n{$plainJoin}\n\nThe BLAZE team";
        $mail->send();
        return ['sent' => true, 'error' => null];
    } catch (Throwable $error) {
        $details = $error->getMessage();
        foreach ([(string)($smtp['username'] ?? ''), (string)($smtp['password'] ?? ''), (string)($smtp['from_email'] ?? ''), $email] as $privateValue) {
            if ($privateValue !== '') $details = str_replace($privateValue, '[redacted]', $details);
        }
        blaze_mail_log('Welcome email failed: ' . $details);
        $lowerDetails = strtolower($details);
        if (str_contains($lowerDetails, 'authenticat') || str_contains($lowerDetails, 'credentials')) {
            $publicError = 'SMTP authentication failed. Verify the mailbox username and password.';
        } elseif (str_contains($lowerDetails, 'connect') || str_contains($lowerDetails, 'timed out') || str_contains($lowerDetails, 'timeout')) {
            $publicError = 'Could not connect to the SMTP server. Check the SMTP host, port, and SSL/TLS settings.';
        } elseif (str_contains($lowerDetails, 'sender') || str_contains($lowerDetails, 'from address') || str_contains($lowerDetails, 'not allowed to send')) {
            $publicError = 'The SMTP server rejected the sender. Check that the From address is an authorized mailbox.';
        } elseif (str_contains($lowerDetails, 'recipient') || str_contains($lowerDetails, 'mailbox unavailable')) {
            $publicError = 'The recipient address was rejected. Verify the submitted email address.';
        } else {
            $publicError = 'The SMTP server rejected the message. Check logs/mail-errors.log for technical details.';
        }
        return ['sent' => false, 'error' => $publicError];
    }
}
