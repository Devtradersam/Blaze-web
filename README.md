# BLAZE website

## Set up the Hostinger MySQL database

1. In Hostinger hPanel, open **Websites → Manage → Databases → MySQL Databases**.
2. Create a database and database user, assign the user to the database with all required privileges, and copy the database name, username, password and host shown in hPanel.
3. Open that database in **phpMyAdmin**.
4. Select the database, open the **SQL** tab, paste the contents of `schema.sql`, then click **Go**. This creates the `registrations` and `updates` tables.
5. Edit `db.php` on your hosting account. Replace `YOUR_DATABASE_NAME`, `YOUR_DATABASE_USER`, and `YOUR_DATABASE_PASSWORD` with the values from hPanel. Use the database host Hostinger shows; it is often `localhost`.
6. In the same file, replace `CHANGE_THIS_TO_A_LONG_PRIVATE_PASSWORD` with a long, private password for the admin page. Do not share or commit the configured file.
7. Upload the site files to `public_html`. Ensure `uploads/updates` is writable by PHP if you want to publish update photos.

The app uses MySQL through `db.php`; it does not create a database or tables automatically. The schema file is intended to be run in phpMyAdmin. The site and admin page use the same MySQL connection.

## Registration welcome email

The registration form requires a valid email address and sends an eligibility-based email through SMTP after saving the registration. Add WhatsApp invite URLs under the three province names in `registration-settings.php`; eligible registrations receive the welcome email and invite, while other registrations receive a thank-you email. Copy `registration-settings.example.php` as a reference, add the sending mailbox credentials, and upload the generated `vendor/` directory with the site files. `registration-settings.php` and `vendor/` are excluded from Git; upload the private settings file separately. See [HOSTINGER_WELCOME_EMAIL_SETUP.md](HOSTINGER_WELCOME_EMAIL_SETUP.md) for SMTP setup.

Before deploying the expanded registration form to an existing database, run [`migrations/2026-12-registration-details.sql`](migrations/2026-12-registration-details.sql) once in phpMyAdmin. Then run [`migrations/2026-12-registration-other-details.sql`](migrations/2026-12-registration-other-details.sql) to ensure the conditional “Others” answer field exists. New databases get these fields from `schema.sql`.

## Pages

- Public site: your domain
- Registration: `registration.php`
- What's new: `whats-new.php`
- Admin dashboard and login: `admin.php`

The admin dashboard lists registrations, filters by hub or search text, exports CSV, and lets the team publish or manage What's New posts.

## Database tables

`registrations` stores form submissions. `updates` stores What's New posts. To inspect registrations, open phpMyAdmin, choose the database, then click the `registrations` table and select **Browse**. Use **Export** in phpMyAdmin to download a database backup.
