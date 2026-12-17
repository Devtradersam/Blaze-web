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

function send_registration_welcome_email(string $name, string $email, string $hub, bool $eligible = true, string $province = '', string $ineligibilityReason = ''): array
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
    $invite = $eligible ? trim((string)($links[$province] ?? $links[$hub] ?? '')) : '';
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
        $logoPath = dirname(__DIR__) . '/assets/blaze-logo.jpeg';
        if (is_file($logoPath)) {
            $mail->addEmbeddedImage($logoPath, 'blaze-logo', 'blaze-logo.jpeg', 'base64', 'image/jpeg');
        }
        $mail->Subject = $eligible ? 'Welcome to BLAZE — your next step starts here' : 'Thank you for participating with BLAZE';
        $mail->isHTML(true);
        $ineligibleHtml = $ineligibilityReason === 'age'
            ? "Unfortunately, your age doesn't meet our current eligibility requirements. Kindly keep in touch to get updates from us on other possible offers or opportunities."
            : 'Unfortunately, your current place of worship entry doesn\'t meet our current eligibility requirements. Kindly keep in touch to get updates from us on other possible offers or opportunities.';
        $ineligibleText = $ineligibilityReason === 'age'
            ? "Unfortunately, your age doesn't meet our current eligibility requirements.\nKindly keep in touch to get updates from us on other possible offers or opportunities."
            : "Unfortunately, your current place of worship entry doesn't meet our current eligibility requirements.\nKindly keep in touch to get updates from us on other possible offers or opportunities.";
        $messageContent = $eligible
            ? '<p style="font-size:16px;line-height:1.7;color:#555148;margin:0 0 24px">We’re glad you’re joining a community where young people learn, build and create opportunities together.</p><div style="padding:18px 20px;background:#f7f5f0;border-left:4px solid #e9aa25;margin:0 0 24px;font-size:15px;line-height:1.7;color:#28261f">' . $joinSection . '</div><p style="font-size:14px;line-height:1.7;color:#555148;margin:0">We look forward to growing with you.</p>'
            : '<p style="font-size:16px;line-height:1.7;color:#555148;margin:0">' . htmlspecialchars($ineligibleHtml, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
        $plainContent = $eligible
            ? "We're glad you're joining our community.\n\n{$plainJoin}\n\nWe look forward to growing with you."
            : $ineligibleText;
        $emailHeading = $eligible ? 'Welcome, ' . $safeName . '.' : 'Thank you, ' . $safeName . '.';
        $emailKicker = $eligible ? 'YOUR NEXT CHAPTER STARTS HERE' : 'BLAZE COMMUNITY REGISTRATION';
        $mail->Body = '<!doctype html><html><body style="margin:0;background:#f7f5f0;font-family:Arial,sans-serif;color:#171714">'
            . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f7f5f0;padding:32px 12px"><tr><td align="center">'
            . '<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;background:#fff;border-radius:12px;overflow:hidden">'
            . '<tr><td style="background:#171714;padding:25px 32px;border-bottom:4px solid #e9aa25">'
            . '<table role="presentation" cellspacing="0" cellpadding="0"><tr>'
            . (is_file($logoPath) ? '<td style="padding-right:14px;vertical-align:middle"><img src="cid:blaze-logo" width="52" height="42" alt="BLAZE" style="display:block;width:52px;height:42px;object-fit:contain;border-radius:6px"></td>' : '')
            . '<td style="vertical-align:middle;color:#fff;font-size:18px;font-weight:bold;letter-spacing:4px">BLAZE<span style="color:#e9aa25">.</span><br><span style="font-size:9px;letter-spacing:2px;color:#c8c3b6;font-weight:normal">RCCG OYO 12 · YAYA</span></td>'
            . '</tr></table></td></tr>'
            . '<tr><td style="padding:38px 36px 34px"><p style="margin:0 0 12px;color:#a27829;font-size:11px;letter-spacing:2px;font-weight:bold">' . $emailKicker . '</p>'
            . '<h1 style="font-size:30px;line-height:1.2;margin:0 0 16px;color:#171714">' . $emailHeading . '</h1>'
            . $messageContent
            . '<p style="margin:25px 0 0;color:#171714;font-weight:bold">The BLAZE team</p></td></tr>'
            . '<tr><td style="padding:16px 36px;background:#f7f5f0;color:#8c877d;font-size:10px;letter-spacing:1px">LEARN · BUILD · GROW TOGETHER</td></tr>'
            . '</table></td></tr></table></body></html>';
        $mail->AltBody = ($eligible ? "Welcome to BLAZE, {$name}.\n\n" : "Thank you for participating, {$name}.\n\n") . $plainContent . "\n\nThe BLAZE team";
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
