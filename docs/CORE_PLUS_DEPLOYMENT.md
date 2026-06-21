# Core++ Deployment Guide

Target: Register.lk Core++ (PHP 8.4.21 / MariaDB 11.4.10). Complete
[HOSTING_PREFLIGHT.md](HOSTING_PREFLIGHT.md) section B first. **Do not deploy until all
required PHP extensions are CONFIRMED.**

## 1. Layout
Preferred:
```
/home/CPANEL_USER/apps/sl-auto-care        <- Laravel app (outside public_html)
/home/CPANEL_USER/apps/sl-auto-care/public <- document root
```
If the document root cannot be changed in cPanel, keep the app outside `public_html`
and place only the front controller + built assets inside `public_html`, pointing
`index.php` paths at the app directory. Never expose `.env`, `vendor`, `storage`, or DB dumps.

## 2. First deploy
```bash
git clone <repo> sl-auto-care && cd sl-auto-care
git checkout v1.0.0-phase1
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci && npm run build           # Node needed for build only
cp .env.example .env
# edit .env: APP_KEY (php artisan key:generate), DB_*, MAIL_*, BOOKING_ALERT_TO,
# BOOKING_VIEWER_* (run booking-viewer:hash-password), APP_DEBUG=false, APP_ENV=production
php artisan migrate --force
php artisan db:seed --class=Database\\Seeders\\SettingsSeeder --force
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Then confirm the real OPEN_BUSINESS_VALUES via the settings (replace placeholders).

## 3. Subsequent deploys
```bash
git fetch --all --tags && git checkout <release> && git pull --ff-only
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci && npm run build
php artisan down --render="errors::503"
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan queue:restart
php artisan up
```
Never run `composer update` on production. Commit `composer.lock` and `package-lock.json`.

## 4. Cron (one-minute) — Phase 2; harmless in Phase 1
```cron
* * * * * cd /home/CPANEL_USER/apps/sl-auto-care && /usr/local/bin/php artisan schedule:run >> storage/logs/scheduler.log 2>&1
* * * * * cd /home/CPANEL_USER/apps/sl-auto-care && /usr/local/bin/php artisan queue:work database --queue=high,default,low --stop-when-empty --max-time=45 --tries=3 >> storage/logs/queue.log 2>&1
* * * * * cd /home/CPANEL_USER/apps/sl-auto-care && /usr/local/bin/php artisan campaigns:process --max-seconds=45 >> storage/logs/campaigns.log 2>&1
```
Use the real PHP binary path from preflight. The app runs without Node after build.

## 5. Phase 1 vs Phase 2
Phase 1 prod `.env` keeps all `FEATURE_*` flags `false`. Enable Phase 2 only after its
launch checklist (OTP, templates, roles, data-linking dry run, backups) — see
RELEASE_STRATEGY.md.
