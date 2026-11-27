# VP ITLabs website (custom PHP + MySQL)

Stage 1: 40 public pages, shared header/footer/dropdowns, enquiry form. Stage 2 (next): membership portal and admin.

## This is custom PHP, not WordPress
Pages are PHP files in /pages. Text lives in /includes/data.php. Shared parts: /includes/header.php, footer.php, components.php.

## Backup and staging plan (do this before uploading)
1. In cPanel, take a full backup (Files + MySQL). Download it.
2. Create a subdomain, for example staging.yourdomain.com, and upload this folder there first.
3. Copy includes/config.sample.php to includes/config.php. Fill phone, email, WhatsApp, site_url and the database login.
4. In phpMyAdmin, select your database and import database/schema.sql.
5. Make the /storage folder writable (chmod 755 or 775). It holds a fallback lead log if the database is down.
6. Open every page and send one test enquiry. Check the row appears in the `leads` table.
7. Only then upload to public_html. If the old WordPress files are still there, move them into a folder named old-site first.

## Clean URLs
.htaccess sends every URL to index.php. If the site is in a subfolder, set RewriteBase in .htaccess and base_path in config.php.

## Local test
php -S localhost:8000 router.php

## Static design preview
php tools/build-preview.php ../preview
