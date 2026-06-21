# Hosting Preflight — S&L Auto Care

Target production host: **Register.lk Core++ (LK++)**, confirmed by owner as
PHP 8.4.21 / MariaDB 11.4.10. Values below marked **REQUIRES HOST CONFIRMATION**
must be verified on the live cPanel account (via SSH / `phpinfo()` / cron test)
**before** the production deploy. Do not assume an unverified capability works.

Result values: `CONFIRMED` · `NOT AVAILABLE` · `REQUIRES HOST CONFIRMATION`.

## A. Local development environment (this machine — verified 2026-06-22)

| Item | Value | Result |
|---|---|---|
| CLI PHP version | 8.2.12 (XAMPP, ZTS, VC2019 x64) | CONFIRMED (local) |
| Composer version | 2.8.10 | CONFIRMED (local) |
| Node version | 20.13.1 | CONFIRMED (local) |
| npm version | 10.5.2 | CONFIRMED (local) |
| Git version | 2.43.0.windows.1 | CONFIRMED (local) |
| MariaDB version | 10.4.32 (XAMPP) | CONFIRMED (local) |
| Laravel framework | 12.62.0 | CONFIRMED (local) |
| DB charset / collation | utf8mb4 / utf8mb4_unicode_ci | CONFIRMED (local) |

> Note: local PHP 8.2 + MariaDB 10.4 differ from production 8.4 + 11.4. See
> DECISION_LOG D-002. Migrations/queries are kept version-neutral.

## B. Production host preflight (Core++ — to verify on the account)

| Item | Expected | Result |
|---|---|---|
| Exact CLI PHP binary path | e.g. `/usr/local/bin/php` or `ea-php84` | REQUIRES HOST CONFIRMATION |
| CLI PHP version | 8.4.21 | REQUIRES HOST CONFIRMATION |
| Web PHP version | 8.4.21 | REQUIRES HOST CONFIRMATION |
| Composer available on host | yes | REQUIRES HOST CONFIRMATION |
| Node / npm (build only) | present for `npm ci && npm run build` | REQUIRES HOST CONFIRMATION |
| Git on host | yes | REQUIRES HOST CONFIRMATION |
| MariaDB version | 11.4.10 | REQUIRES HOST CONFIRMATION |
| DB charset / collation | utf8mb4 / utf8mb4_unicode_ci | REQUIRES HOST CONFIRMATION |
| Cron once-per-minute | supported | REQUIRES HOST CONFIRMATION |
| Outbound HTTPS (Graph API, SMTP) | allowed | REQUIRES HOST CONFIRMATION |
| SMTP custom-domain auth send | allowed | REQUIRES HOST CONFIRMATION |
| SSL certificate + forced HTTPS | valid | REQUIRES HOST CONFIRMATION |
| Document-root configurable to `public/` | yes/no (see CPANEL_DEPLOYMENT) | REQUIRES HOST CONFIRMATION |
| `storage:link` / symlink support | supported | REQUIRES HOST CONFIRMATION |
| Writable `storage/`, `bootstrap/cache/` | writable | REQUIRES HOST CONFIRMATION |
| PHP memory_limit | ≥ 256M recommended | REQUIRES HOST CONFIRMATION |
| PHP max_execution_time | adequate for CLI workers | REQUIRES HOST CONFIRMATION |
| upload_max_filesize | ≥ invoice/image limits | REQUIRES HOST CONFIRMATION |
| post_max_size | ≥ upload size | REQUIRES HOST CONFIRMATION |
| ext: mbstring | required | REQUIRES HOST CONFIRMATION |
| ext: curl | required | REQUIRES HOST CONFIRMATION |
| ext: openssl | required | REQUIRES HOST CONFIRMATION |
| ext: pdo_mysql | required | REQUIRES HOST CONFIRMATION |
| ext: fileinfo | required (upload MIME) | REQUIRES HOST CONFIRMATION |
| ext: gd or imagick | required (image re-encode/variants) | REQUIRES HOST CONFIRMATION |
| ext: dom / xml / tokenizer | required | REQUIRES HOST CONFIRMATION |
| Session support | required | REQUIRES HOST CONFIRMATION |
| `proc_open` / `exec` / `shell_exec` | for queue/backup (may be disabled) | REQUIRES HOST CONFIRMATION |
| `mysqldump` path | for backup command | REQUIRES HOST CONFIRMATION |
| Hosted-email hourly send limit | numeric value from host | REQUIRES HOST CONFIRMATION |
| Disk quota | numeric | REQUIRES HOST CONFIRMATION |
| Database quota | numeric | REQUIRES HOST CONFIRMATION |
| cPanel backup behaviour | documented | REQUIRES HOST CONFIRMATION |
| Persistent-process policy | likely NOT permitted (use cron) | REQUIRES HOST CONFIRMATION |

## C. Preflight script

Run `php artisan app:preflight` on the target host to auto-collect items in
section B that are introspectable from PHP. Items needing shell/host info (cron,
SMTP, mysqldump, quotas, email limits) are reported as REQUIRES HOST CONFIRMATION
for manual completion.

**Laravel must not be deployed to production until all required PHP extensions in
section B are CONFIRMED.**
