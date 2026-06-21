# S&L Auto Care — Digital Platform

A modular Laravel monolith for S&L Auto Care (Makola, Sri Lanka): a public marketing
website with database-backed booking (Phase 1), extending into a full customer and
operations platform (Phase 2). Phase 2 is built behind feature flags.

- **Stack:** Laravel 12 · PHP 8.2 local / **8.4 production** · MariaDB · Blade · Tailwind v4 · Alpine.js
- **Why Laravel 12 not 13:** the local dev box runs PHP 8.2; production runs 8.4. See [docs/DECISION_LOG.md](docs/DECISION_LOG.md) D-002.

## Quick start (local)

```bash
composer install
npm ci && npm run build
cp .env.example .env            # then: php artisan key:generate
# create MariaDB databases: sl_auto_care and sl_auto_care_test (utf8mb4_unicode_ci)
php artisan migrate --seed      # seeds settings + dev-only sample data
php artisan booking-viewer:hash-password   # paste hash into BOOKING_VIEWER_PASSWORD_HASH
php artisan serve
```

Run the test suite (uses the MariaDB `sl_auto_care_test` database):

```bash
php artisan test
```

## Key docs
- [IMPLEMENTATION_PLAN](docs/IMPLEMENTATION_PLAN.md) · [DECISION_LOG](docs/DECISION_LOG.md)
- [HOSTING_PREFLIGHT](docs/HOSTING_PREFLIGHT.md) · [OPEN_BUSINESS_VALUES](docs/OPEN_BUSINESS_VALUES.md)
- [PHASE_1_HANDOVER](docs/PHASE_1_HANDOVER.md) · [CORE_PLUS_DEPLOYMENT](docs/CORE_PLUS_DEPLOYMENT.md)

## Feature flags (Phase 2 gating)
All default to `false` for a Phase 1 deployment — see `config/features.php` and `.env.example`.

## Releases
- `v1.0.0-phase1` — public site, booking, protected booking viewer.
- `v2.0.0-phase2` — full platform (in progress).

## Business data
Owner-manageable values (address, phone, hours, prices, etc.) live in the
`application_settings` table and are seeded as **clearly-labelled placeholders**
until confirmed — see [docs/OPEN_BUSINESS_VALUES.md](docs/OPEN_BUSINESS_VALUES.md).
Secrets live only in `.env`.
