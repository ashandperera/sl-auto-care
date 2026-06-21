# Implementation Plan — S&L Auto Care

Checkbox plan separated by area. Both phases are built; Phase 2 is feature-flagged.
Status legend: `[ ]` todo · `[~]` in progress · `[x]` done.

## 0. Foundation
- [x] Laravel 12 project created (PHP 8.2 local / 8.4 prod — see DECISION_LOG D-002)
- [x] MariaDB dev + test databases created
- [x] DECISION_LOG, HOSTING_PREFLIGHT, OPEN_BUSINESS_VALUES, this plan
- [~] git init + .gitignore + move brand assets into repo
- [ ] `.env` / `.env.example` (MariaDB, sessions=database, queue=database, cache=file, features)
- [ ] `config/features.php` + FeatureService + `feature` middleware
- [ ] PHP enums: UserRole, BookingStatus, BookingSource, PricingType, GalleryCategory, etc.
- [ ] `application_settings` table + Setting model + SettingService (typed, cached, audited)
- [ ] Support: Money formatter, PhoneNumber normaliser, VehicleRegistration normaliser, Reference generator
- [ ] Security headers middleware + named rate limiters
- [ ] Base Blade layout, brand CSS tokens (Tailwind), fonts with system fallback
- [ ] Lang files (en) for nav/buttons/statuses/validation
- [ ] `composer test` / local CI script

## 1. Phase 1 — Public website + booking + staff viewer
### Schema & data
- [ ] Migrations: service_categories, services, bookings, booking_items, mail_logs, staff_access_logs, application_settings
- [ ] Models + factories + non-production seeders (placeholder-labelled)
### Public site
- [ ] Home, Services, Service detail, Gallery, About, Contact/Directions, Privacy, Booking terms
- [ ] Error pages 404/419/429/500 + maintenance
- [ ] Directions panel from settings; click-to-call / WhatsApp / Get Directions / Copy Address
- [ ] SEO: titles, descriptions, canonical, OG/Twitter, sitemap, robots, LocalBusiness/AutoRepair JSON-LD, noindex for staff
### Booking
- [ ] BookingRequest (validation, honeypot, consent, no past date, active services)
- [ ] BookingService transaction (booking + items snapshots + consents + reference)
- [ ] Concurrency-safe reference `SL-YYYY-NNNNNN`
- [ ] Idempotency token; duplicate-submission protection
- [ ] Staff alert Mailable (HTML + text) + mail_logs; failure keeps booking
- [ ] Success page (reference, no PII in query, no DB IDs)
### Staff viewer (fixed credential)
- [ ] `booking-viewer:hash-password` artisan command
- [ ] Env-credential guard, login, session regenerate, secure cookies
- [ ] Strict rate limiting + inactivity timeout + staff_access_logs
- [ ] List + search (ref/name/phone) + filters (submitted/preferred/status) + detail
- [ ] Internal note + mark contacted + archive (no approve/cancel/complete)
### Validation
- [ ] Phase 1 Pest tests (spec §75) on MariaDB · Pint · asset build · tag `v1.0.0-phase1`

## 2. Phase 2 — Full platform (feature-flagged)  *(after Phase 1 checkpoint)*
- [ ] Users/roles, vehicles, OTP challenges, passwords, staff MFA, policies
- [ ] Booking engine + status transition service + capacity/availability
- [ ] Customer portal · Admin Board · Cashier Dashboard
- [ ] Invoices (HTML + optional PDF upload) + invoice email
- [ ] Completed-ready notification (idempotent) + notification_logs
- [ ] Loyalty ledger · Customer CSV export (audited, streamed, CSV-injection safe)
- [ ] Blog/news · Gallery management/media security · Manual reviews
- [ ] WhatsApp client + templates + webhook · Communication consent
- [ ] Campaigns + `campaigns:process` pacing command
- [ ] Daily statistics · Audit logging · Application settings admin · System health
- [ ] Phase 1→2 data-linking command (`phase-two:link-phase-one-data`)
- [ ] Phase 2 Pest tests (spec §75) · tag `v2.0.0-phase2`

## 3. Security (cross-cutting)
- [ ] CSRF, IDOR/policies, mass-assignment guards, XSS escaping, rate limits
- [ ] File-upload MIME/decoding/re-encode, path traversal, private storage
- [ ] Webhook signature + replay protection, idempotency, session fixation
- [ ] CSP/security headers, secrets in env, audit logs

## 4. Deployment & docs
- [ ] `app:preflight` command · cron entries · queue/campaign commands
- [ ] All `docs/*` per spec §77 · admin/cashier/customer guides · release checklists
- [ ] Backup command (if mysqldump confirmed) · ROLLBACK · BACKUP_AND_RESTORE
