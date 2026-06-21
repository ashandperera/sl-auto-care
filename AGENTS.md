# AGENTS.md — S&L Auto Care

## Purpose
Two-phase digital platform for S&L Auto Care, Makola. Phase 1: public site + booking +
protected booking viewer. Phase 2 (feature-flagged): customer accounts, OTP, vehicles,
booking lifecycle, cashier/admin, invoices, loyalty, WhatsApp, campaigns, statistics.

## Architecture
Modular Laravel monolith, server-rendered Blade + Tailwind v4 + minimal Alpine.js.
No React/Vue/Inertia/Livewire/Filament. No Redis/Horizon. Database queue + cron.

## Versions
- Laravel 12.x · PHP 8.2 local / **8.4 production (Core++)** · MariaDB (10.4 local / 11.4 prod).
- Deviation from the L13/PHP8.4 spec is owner-approved — DECISION_LOG D-002.

## Forbidden dependencies
React/Vue starter kits, Inertia, Livewire, Filament, Backpack, Nova, Spatie Permission,
Twilio/WhatsApp SDKs, Redis, Horizon, Reverb, Docker (prod), Elasticsearch, Meilisearch.
Add packages only with justification in DECISION_LOG (spec §7).

## Testing
`php artisan test` — runs on MariaDB `sl_auto_care_test`. Never make real SMTP/WhatsApp
calls in tests (use fakes). `./vendor/bin/pint` for formatting.

## Feature flags
`config/features.php` + `feature:` middleware. Phase 1 prod = all flags false.

## Security rules
Form Requests for all input; Policies/Gates for authz; DB transactions for
booking/invoice/loyalty; hashed passwords + OTPs; private invoice storage; image
re-encode; webhook signature + idempotency; CSP/security-header middleware; named rate
limiters; audit logs; least-privilege DB user. Never log secrets/OTP/passwords. Never
commit `.env`.

## Current implementation status
- **DONE (Phase 1):** foundation (enums, settings service, money/phone/reg helpers,
  security headers, feature flags), schema (services, bookings, items, mail_logs,
  staff_access_logs, gallery, settings, reference counters), public site + SEO/sitemap,
  booking flow (transaction, idempotency, reference, mail + mail_logs), protected staff
  viewer (env credential, rate limit, session timeout, access logs, notes/contacted/
  archive). 29 tests passing on MariaDB. Tag `v1.0.0-phase1`.
- **TODO (Phase 2):** users/roles, OTP, passwords, MFA, vehicles, booking engine +
  transitions, customer portal, admin board, cashier dashboard, invoices, ready
  notification, loyalty, CSV export, blog, gallery management, reviews, WhatsApp client
  + webhook + templates, consent, campaigns + pacing command, statistics, audit log,
  data-linking command, system health.

## Deployment
Core++ via git + shell. Document root → `public/`. Three cron entries (scheduler,
queue:work, campaigns:process). See docs/CORE_PLUS_DEPLOYMENT.md. Verify
HOSTING_PREFLIGHT section B before production. Confirm OPEN_BUSINESS_VALUES before launch.
