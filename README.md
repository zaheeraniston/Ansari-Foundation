# Ansari Foundation Assam — PHP/MySQL Website & Admin System

Complete PHP 8.2 + MySQL (`InnoDB`, `utf8mb4`) NGO website and management panel with zero Composer dependencies, built with **Ansari Foundation Assam's exact data, photos, video, posters, UPI/QR/bank details**, and a clean non-AI **Heritage Civic NGO** design.

## Setup Instructions (XAMPP / Apache / cPanel)

1. **Copy folder**
   - Copy `php-site/` into `C:\xampp\htdocs\ansari-foundation\` (or your cPanel `public_html/`).

2. **Create & Import Database**
   - Start Apache & MySQL in XAMPP.
   - Open phpMyAdmin → Import → select `database/schema.sql`.
   - Or run via CLI:
     ```bash
     mysql -u root --default-character-set=utf8mb4 < database/schema.sql
     ```
   - This creates `afa_db` with all **15 tables** (including `notices` with `doc_type VARCHAR(120)`) and seeds all Ansari Foundation Assam real data.

3. **Configure DB Credentials (Optional)**
   - Defaults in `config/db.php` are `127.0.0.1`, DB `afa_db`, user `root`, empty password.
   - On live hosting, set env vars `AFA_DB_HOST`, `AFA_DB_NAME`, `AFA_DB_USER`, `AFA_DB_PASS` or update `config/db.php`.

4. **Admin Panel Login**
   - URL: `/admin/login.php`
   - Default Email: `admin@ansarifoundation.in`
   - Default Password: `Admin@2026`
   - **Important:** Immediately change this password after first login from **Settings → Password**.

## Included Upgrades Over Blueprint
- `.htaccess` blocking direct access to `/config/`, `/database/`, `.sql/.env` files, and PHP execution inside `/uploads/`.
- MIME validation (`finfo`) + safe `unlink()` cleanup on record deletion.
- Admin login rate limiting (5 failed attempts / 10 min) + 30-minute idle session timeout.
- Activity Logs viewer page (`admin/activity.php`).
- Bound parameters everywhere (no SQL string interpolation).
- All 30 real media files pre-copied into `uploads/` (logo, founder photo, donation poster, Axis Bank QR, all scholarship & flood relief circulars, press conference, Japi felicitation, village relief photos, and Smart Academy event video).
