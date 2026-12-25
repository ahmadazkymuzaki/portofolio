# Ahmad Azky Muzaki: Personal Portfolio & Laravel CMS

Full-stack personal branding platform and Content Management System built with **Laravel, Blade, Tailwind CSS, Alpine.js, and MySQL** for **Ahmad Azky Muzaki** (Founder & CEO of MediaTech Digital).

## Highlights
- **One-Time First-Deploy Installer (`/install`)**: Automatically guides first-time setup on a fresh server (verifies PHP/permissions, tests MySQL live, writes `.env`, runs migrations & seeders, provisions your custom Admin account, and permanently locks `/install` to `404` via `storage/installed.lock` + DB admin detection).
- **aaPanel Deployment Ready**: Includes `deploy/aapanel-install.sh`, `deploy/aapanel-update.sh`, `deploy/aapanel-nginx-rewrite.conf`, and full step-by-step guide in [deploy/AAPANEL-GUIDE.md](deploy/AAPANEL-GUIDE.md). Pre-built Vite production assets (`public/build`) are included in the repository so Node.js is not required on production VPS servers.
- **Swiss Dark Architectural Frontend (`/`, `/projects/{slug}`)**: Preserves the founder dark editorial aesthetic while pulling all profile, timeline, project, skill, content section, and social channel data dynamically from MySQL.
- **12-Module Admin CMS (`/admin`)**: Overview, Profile, Journey Timeline, Projects + Galleries, Skills & Technologies, Media Library (with SVG XSS sanitization & reference-check deletion guard), Content Pages (with HTML XSS sanitization), Social Media, SEO Settings (`sitemap.xml` & `robots.txt`), Appearance (with Live Preview), Account & Security, and System Maintenance (private SQL Backup & Cache manager).
- **Expiring Signed Draft Preview (`/preview`)**: Preview unpublished projects and timeline entries safely without exposing drafts to public visitors.

## Quick Deploy on aaPanel
See [deploy/AAPANEL-GUIDE.md](deploy/AAPANEL-GUIDE.md) for the complete 4-step aaPanel setup:
```bash
cd /www/wwwroot/yourdomain.com
chattr -i .user.ini 2>/dev/null || true
rm -rf index.html 404.html .htaccess .user.ini
git clone https://github.com/ahmadazkymuzaki/portofolio.git .
bash deploy/aapanel-install.sh
```
Then set **Running directory** to `/public`, **URL rewrite** to `laravel5`, and open `https://yourdomain.com/install` once in your browser.

## Local Development Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan cms:create-admin --name="Ahmad Azky Muzaki" --email="admin@yourdomain.com" --password="YourStrongPassword#2026"
php artisan serve
```
