# BLAZE website

A responsive BLAZE community website with a PHP registration endpoint and a private admin dashboard. The public copy is based on the supplied November 2026 summit minutes: the five hubs, three operating phases, the community purpose, and the 18 December concert and vision launch.

## Run locally

Requirements: PHP 8.1+ with PDO SQLite enabled.

Set an admin password in the environment, then start PHP's local server from this folder:

```sh
export BLAZE_ADMIN_PASSWORD='choose-a-long-unique-password'
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000` for the public site and `http://127.0.0.1:8000/admin/` for team access. The first page request creates `storage/blaze.sqlite`; keep the `storage` directory writable by PHP. The SQLite database is excluded from Git.

## Hosting

Deploy the folder to a PHP host with PDO SQLite. Configure `BLAZE_ADMIN_PASSWORD` in the host's environment and ensure PHP can write to `storage`. Apache deployments are protected by `storage/.htaccess`. For Nginx or another server, configure the web server to deny direct requests to `/storage/` (for example, `location ^~ /storage/ { deny all; }`). Serve the admin and registration pages over HTTPS. Back up `storage/blaze.sqlite` regularly; it contains the submitted registration details.

The registration dashboard supports hub and text filters plus CSV export. From the same admin dashboard, the team can publish, unpublish, and remove community updates, with an optional JPG, PNG, or WebP photo (up to 5 MB). Public updates appear on `/whats-new.php`; the homepage's animated “Check what's new” robot links to that page. Keep `uploads/updates` writable by PHP so image uploads can be saved.

There are no payment details or invented contact channels on the public site; visitors who want to support the vision can register that interest and the team can follow up.
