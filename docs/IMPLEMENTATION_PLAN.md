# Implementation Plan — S&L Auto Care

Checkbox plan separated by area. Both phases are built; Phase 2 is feature-flagged.
Status legend: `[ ]` todo · `[~]` in progress · `[x]` done.

## 0. Foundation
- [x] Laravel 12 project created (PHP 8.2 local / 8.4 prod — see DECISION_LOG D-002)
- [x] MariaDB dev + test databases created
- [x] DECISION_LOG, HOSTING_PREFLIGHT, OPEN_BUSINESS_VALUES, this plan
- [x] git init + .gitignore + move brand assets into repo
- [x] `.env` / `.env.example` (MariaDB, sessions=database, queue=database, cache=file, features)
- [x] `config/features.php` + FeatureService + `feature` middleware
- [x] PHP enums: UserRole, BookingStatus, BookingSource, PricingType, GalleryCategory, VehicleType
- [x] `application_settings` table + Setting model + SettingService (typed, cached)
- [x] Support: Money formatter, PhoneNumber normaliser, VehicleRegistration normaliser, Reference generator
- [x] Security headers middleware + named rate limiters
- [x] Base Blade layout, brand CSS tokens (Tailwind v4), fonts with system fallback
- [ ] Lang files (en) for nav/buttons/statuses/validation *(deferred to Phase 2 i18n pass)*

## 1. Phase 1 — Public website + booking + staff viewer  ✅ COMPLETE (v1.0.0-phase1)
### Schema & data
- [x] Migrations: service_categories, services, bookings, booking_items, mail_logs, staff_access_logs, application_settings, gallery_items, reference_counters
- [x] Models + factories + non-production seeders (placeholder-labelled)
### Public site
- [x] Home, Services, Service detail, Gallery, About, Contact/Directions, Privacy, Booking notice
- [x] Error pages 404/419/429/500 + 503 maintenance
- [x] Directions panel from settings; click-to-call / WhatsApp / Get Directions / Copy Address
- [x] SEO: titles, descriptions, canonical, OG/Twitter, sitemap, robots, LocalBusiness/AutoRepair/Service JSON-LD, noindex for staff
### Booking
- [x] BookingRequest (validation, honeypot, consent, no past date, active services)
- [x] BookingService transaction (booking + items snapshots + consents + reference)
- [x] Concurrency-safe reference `SL-YYYY-NNNNNN`
- [x] Idempotency token; duplicate-submission protection
- [x] Staff alert Mailable (HTML + text) + mail_logs; failure keeps booking
- [x] Success page (reference, no PII in query, no DB IDs)
### Staff viewer (fixed credential)
- [x] `booking-viewer:hash-password` artisan command
- [x] Env-credential guard, login, session regenerate, secure cookies
- [x] Strict rate limiting + inactivity timeout + staff_access_logs
- [x] List + search (ref/name/phone) + filters (submitted/preferred/status) + detail
- [x] Internal note + mark contacted + archive (no approve/cancel/complete)
### Validation
- [x] Phase 1 tests (29, MariaDB) · Pint · asset build · tag `v1.0.0-phase1`

## 2. Phase 2 — Full platform (feature-flagged)  *(after Phase 1 checkpoint)*
> Build order (owner-approved 2026-06-22): **core internal platform first** —
> staff accounts → booking engine + statuses → admin board → cashier dashboard +
> invoices. OTP via email for now (WhatsApp number verification later). Invoices
> auto-generate PDFs in-app (dompdf, D-013).
- [~] Users/roles, vehicles, OTP challenges, passwords, staff MFA, policies
  - [x] Users table extended (role/is_active/phone/last_login/soft-deletes); UserRole helpers
  - [x] Staff portal auth: `/admin` login, role + active-status guard, role-based session timeout, access logging
  - [x] `staff:create` command (bootstrap super_admin / cashier / admin)
  - [ ] Vehicles, customer OTP (email), passwords reset, staff MFA, Policies
- [~] Booking engine + status transition service + capacity/availability
  - [x] `booking_status_transitions` audit table + scheduling/assignment columns
  - [x] `BookingTransitionService` (state-machine enforced, admin-only restore, assign, schedule)
  - [ ] Capacity / availability rules
- [x] Customer portal · Admin Board · Cashier Dashboard
  - [x] Admin booking board: list/filter/search, detail + history, transition/assign/schedule actions
  - [x] Cashier desk: operational queue by status + advance actions + invoice creation
  - [x] Customer portal: passwordless email-OTP login, bookings list/detail (IDOR-safe), profile
- [x] Invoices (auto-generated PDF, D-013) + invoice email
  - [x] Invoice + items schema (minor units), `InvoiceService` (create-from-booking, totals, issue→PDF→private storage, pay, void)
  - [x] `InvoicePdfRenderer` interface (Dompdf + Fake bindings), `InvoicePolicy`, authorised download route, `feature:invoices` gate
  - [x] Invoice email delivery (PDF attached, idempotent via notification_logs)
- [x] Completed-ready notification (idempotent) + notification_logs
  - [x] OTP infra: `otp_challenges`, `OtpService`, `OtpSender` interface + email sender (hashed, TTL, attempt cap, single-use)
  - [x] `BookingStatusChanged` event + listener; `CustomerNotifier` (idempotent, failure-tolerant); ready-for-collection email
- [x] Loyalty ledger · Customer CSV export (audited, streamed, CSV-injection safe)
  - [x] `loyalty_transactions` ledger + `LoyaltyService` (earn/redeem/adjust/balance), idempotent auto-earn on paid invoice (flag-gated), customer balance display
  - [x] Customer CSV export: super-admin only, streamed/chunked, CSV-injection-safe, rate-limited, audited
- [x] Blog/news · Gallery management/media security · Manual reviews
  - [x] Blog/news: `posts` + admin CRUD (draft/publish, auto-slug, cover image), public `/news` index + article (feature-gated, nav link)
  - [x] Gallery admin: CRUD + show/hide, secure `ImageUploadService` (finfo MIME + getimagesize + GD re-encode when available, random filename, public disk)
  - [x] Manual reviews: staff moderation (approve/reject/feature), public approved reviews on About page
- [—] WhatsApp client + templates + webhook · Communication consent — **DEFERRED (owner, 2026-06-22)**: out of v2.0.0; flags stay false. OTP/notifications already behind interfaces for later drop-in.
- [—] Campaigns + `campaigns:process` pacing command — **DEFERRED (owner)** with WhatsApp.
- [x] Daily statistics · Audit logging · Application settings admin · System health
  - [x] Statistics dashboard (live): bookings/by-status, completed services, new customers, paid revenue, date range
  - [x] Audit logging (`audit_logs` + `AuditLogger`); wired to customer export, invoice void, settings update
  - [x] Application settings admin UI (super-admin, grouped, audited)
  - [x] System health page (DB/cache/storage/mail checks + queue depth + runtime info)
- [x] Phase 1→2 data-linking command (`phase-two:link-phase-one-data`, idempotent + --dry-run)
- [x] Phase 2 tests (PHPUnit, MariaDB) · `app:preflight` · PHASE_2_HANDOVER · tag `v2.0.0-phase2`

## 3. Security (cross-cutting)
- [x] CSRF, IDOR/policies (InvoicePolicy + ownsBooking guard), mass-assignment guards, XSS escaping, named rate limits
- [x] File-upload MIME/decoding/re-encode, random filenames (path traversal), private invoice storage
- [x] Idempotency (bookings/OTP/notifications/loyalty), session fixation (regenerate on login)
  - [—] Webhook signature/replay — N/A for v2.0.0 (WhatsApp deferred)
- [x] CSP/security headers, secrets in env, audit logs

## 4. Deployment & docs
- [x] `app:preflight` command · `staff:create` · `phase-two:link-phase-one-data`
  - [—] `campaigns:process` cron — deferred with campaigns
- [x] Phase 2 docs: PHASE_2_HANDOVER · CORE_PLUS_DEPLOYMENT · HOSTING_PREFLIGHT · DECISION_LOG
- [ ] Backup command (if mysqldump confirmed) · ROLLBACK · BACKUP_AND_RESTORE *(host-dependent; pending owner host confirmation)*
