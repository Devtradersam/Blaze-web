# BLAZE welcome email setup on Hostinger

After saving a registration, the site sends a welcome email with the WhatsApp invite configured for the selected hub. If that hub's invite is blank, the email says the team will share it later. SMTP failures do not discard registrations. They are recorded in `logs/mail-errors.log` on the server; the `logs/` directory must be writable by PHP, and its `.htaccess` denies browser access to the log. On successful registration, the form displays: “Thank you for your participation. Complete your registration by checking your email.”

## 1. Create or confirm the sending mailbox

In Hostinger hPanel, open **Emails** and check which email product your domain uses. Create or choose a mailbox such as `welcome@your-domain.com` and confirm you can sign in to its webmail. Use the mailbox password, not your Hostinger account password. Hostinger Email and Titan use different SMTP hosts, so check the product before filling the settings. See [Hostinger's guide to identifying your email service](https://www.hostinger.com/support/5832752-how-to-check-the-email-service-included-in-your-hosting-plan-at-hostinger/).

## 2. Add the SMTP settings

Copy `registration-settings.example.php` to a new file named `registration-settings.php` beside `registration.php` and `db.php`. Open `registration-settings.php` and set:

- `host`: `smtp.hostinger.com` for Hostinger Email, or `smtp.titan.email` for Titan.
- `port`: `465` with `encryption` set to `ssl`.
- `username`: the full mailbox address, such as `welcome@your-domain.com`.
- `password`: that mailbox's password.
- `from_email`: the same mailbox address used in `username`.
- `from_name`: the sender name members will see, such as `BLAZE Community`.

If port 465 has an encryption problem, try port `587` and set `encryption` to `tls`. Hostinger documents the Hostinger Email settings [here](https://www.hostinger.com/support/1575756-how-to-get-email-account-configuration-details-for-hostinger-email/) and the Titan settings [here](https://www.hostinger.com/support/5966022-how-to-get-email-account-configuration-details-for-titan-email/). Their current settings use SMTP port 465 (SSL) or 587 (STARTTLS); use the values shown for your mailbox if they differ.

Keep `registration-settings.php` private. The root `.htaccess` blocks direct web access to it, and `.gitignore` keeps it out of Git. If you deploy with Git, create/upload this file separately in Hostinger File Manager.

## 3. Set each WhatsApp invite link

In that same `registration-settings.php`, edit the `whatsapp_links` list. Paste each group's WhatsApp invite URL between the quotes for its matching hub:

```php
'Innovation & Tech' => 'https://chat.whatsapp.com/PASTE-THAT-GROUP-INVITE',
```

To get a group's link, open its WhatsApp group → tap/click the group name → **Invite via link** → **Copy link**. Repeat for Arts & Creativity, Financial Literacy, Real Estate, and Trade & Commerce. Keep links empty until the group exists. The “I'm still exploring” choice has no group link and tells the member that the BLAZE team will follow up.

You can change or revoke the invite later in WhatsApp, then replace the matching URL in `registration-settings.php`.

## 4. Upload the mail dependency and code

PHPMailer is included through Composer. Upload the updated site files to `public_html`, including `composer.json`, `composer.lock`, `api/welcome-email.php`, the updated `api/register.php` and `registration.php`, the `logs/.htaccess` file, and the generated `vendor/` directory. This project already has `vendor/` generated locally; it is intentionally excluded from Git, so include it in a manual upload or deployment artifact. Confirm this file exists on the server:

```text
public_html/vendor/autoload.php
```

If you need to regenerate the dependency locally, run `composer install --no-dev --classmap-authoritative` in the project folder, then upload `vendor/`.

## 5. Confirm mail DNS and test a registration

In hPanel's Emails area, make sure the domain's recommended DNS records (especially SPF and DKIM) are set. Then submit the live form using an inbox you can check and select a hub that already has an invite link. Confirm that:

1. The registration appears in the site's admin dashboard.
2. The member receives the welcome email, and the button opens that hub's WhatsApp invite.
3. A hub with an empty invite still sends a welcome email with the follow-up message.

Check Inbox and Spam/Junk. If no message arrives, download `public_html/logs/mail-errors.log` in File Manager and check Hostinger's [SMTP error guide](https://www.hostinger.com/support/how-to-fix-smtp-email-sending-errors-on-hostinger/). Common causes are the wrong email product/SMTP host, a mailbox password typo, a From address that differs from the authenticated mailbox, missing DNS records, or an unuploaded `vendor/` folder. Do not publish SMTP passwords or invite links in screenshots or support messages.
