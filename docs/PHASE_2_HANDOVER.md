# Phase 2 Handover

Release: `v2.0.0-phase2`. Builds on Phase 1 (`v1.0.0-phase1`); all Phase 2 surfaces
are **feature-flagged** and ship disabled in production until the owner enables them.

## What Phase 2 delivers

### Staff portal (`/admin`) — real role-based accounts
- Roles: `cashier`, `admin`, `super_admin` (`UserRole`). Login with active-account
  enforcement, session-fixation protection, role-based inactivity timeouts and access
  logging (`staff_access_logs`, context `phase2_staff_portal`).
- Bootstrap the first account from the shell: `php artisan staff:create --role=super_admin`.
- **Staff account management UI** (`/admin/staff`, super-admin): create/edit/remove
  cashier/admin/super_admin accounts, set role + active status, reset passwords. Guards
  against self-lockout (cannot demote/deactivate/delete your own account); audited.
- **Professional dashboard UI**: sidebar-shell admin theme (deep-navy nav + light
  content, gold accents), dashboard overview with live stat tiles + attention queue,
  refined inputs/tables/badges across all staff screens. Independent of the public
  marketing theme.

### Booking engine
- `BookingTransitionService` enforces the `BookingStatus` state machine, writes an
  append-only audit trail (`booking_status_transitions`), supports admin-only
  restoration of cancelled/no-show bookings, plus assign and schedule.
- Every change fires `BookingStatusChanged`.

### Admin board (`/admin/bookings`, admin+)
- Search/filter, detail + status history, transition/assign/schedule actions.

### Cashier desk (`/admin/desk`, cashier+)
- Operational queue grouped by status with one-click advance (check-in → start →
  ready → collected) and invoice creation.

### Invoices (`features.invoices`)
- Money in integer minor units; `InvoiceService` create-from-booking → totals →
  issue → **auto-rendered PDF (dompdf, D-013)** to private storage → pay / void.
- `InvoicePdfRenderer` interface (Dompdf real / Fake in tests). `InvoicePolicy`
  (void = admin only). Authorised, policy-checked download route. Invoice email with
  the PDF attached (idempotent).

### Customer portal (`/account`, `features.customer_accounts`)
- Passwordless **email OTP** login (`OtpService`, hashed codes, TTL, attempt cap,
  single-use). Bookings list/detail (IDOR-safe), profile editing.
- New bookings made while signed in link to the account; historical bookings link via
  `phase-two:link-phase-one-data`.

### Notifications (idempotent, `notification_logs`)
- Completed-ready ("vehicle ready") and invoice-issued emails. Idempotent via dedupe
  keys; delivery failures are logged, never block the triggering action.

### Loyalty (`features.loyalty`)
- Append-only `loyalty_transactions` ledger; `LoyaltyService` earn/redeem/adjust/balance.
- Idempotent auto-earn on paid invoices (rate = `loyalty.rupees_per_point` setting).

### Content management (`features.content_management`)
- Blog/news: admin CRUD + public `/news`. Gallery admin with secure
  `ImageUploadService` (finfo MIME + getimagesize + GD re-encode where available,
  random filenames, public disk). Manual reviews moderated by staff, approved ones
  shown on the About page.

### Operations & oversight
- Statistics dashboard (live): bookings by status, completed services, new customers,
  paid revenue, date range.
- Audit logging (`audit_logs` + `AuditLogger`) on customer export, invoice void and
  settings updates.
- Customer CSV export (super-admin, streamed/chunked, CSV-injection-safe, rate-limited,
  audited).
- Business settings admin UI (super-admin, grouped, audited).
- System health page (DB/cache/storage/mail checks + queue depth + runtime info).

### Deferred (owner decision)
- **WhatsApp** client/webhook/templates and **Campaigns** are intentionally out of this
  release. Flags `features.whatsapp` and `features.campaigns` remain false; the OTP and
  notification layers already sit behind interfaces so a WhatsApp sender can be added
  later without rework.

## Going live (owner actions)
1. Set Phase 2 flags in production `.env` as features are approved:
   `FEATURE_PHASE_TWO`, `FEATURE_STAFF_ACCOUNTS`, `FEATURE_CUSTOMER_ACCOUNTS`,
   `FEATURE_INVOICES`, `FEATURE_LOYALTY`, `FEATURE_CONTENT_MANAGEMENT`.
2. `php artisan migrate --force`.
3. `php artisan storage:link` (gallery/blog images).
4. `php artisan staff:create --role=super_admin` to create the first staff login.
5. Configure SMTP + `MAIL_FROM_ADDRESS` (email OTP, invoice & ready notifications).
6. Confirm `gd` (or `imagick`) is enabled for image re-encoding on uploads.
7. (Optional) `php artisan phase-two:link-phase-one-data` to attach historical bookings
   to customer accounts.
8. Run `php artisan app:preflight` — all **required** checks must pass.

## Verification
`php artisan test` (MariaDB `sl_auto_care_test`). Format: `./vendor/bin/pint`.
`php artisan app:preflight` for host readiness.
