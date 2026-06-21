# Phase 1 Handover

Release: `v1.0.0-phase1`.

## What Phase 1 delivers
- Branded responsive public website using the official logo (unmodified) and brand
  colours/voice: Home, Services, Service detail, Gallery, About, Contact/Directions,
  Privacy, Booking notice, custom 404/419/429/500/503.
- Database-driven services (categories, pricing types fixed/starting_from/enquiry).
- Makola directions panel driven by editable settings (Get Directions / Call /
  WhatsApp / Copy Address).
- Booking form → transactional persistence with immutable service snapshots, a
  concurrency-safe human reference (`SL-YYYY-NNNNNN`), privacy/marketing consent stored
  independently, honeypot + idempotency + rate limiting.
- New-booking email (HTML + text) to the official address via `mail_logs`; a mail
  failure never loses the booking.
- Protected staff booking viewer (`/staff/bookings`): hashed env credential, session
  regeneration, strict rate limiting, inactivity timeout, access logging; list/search/
  filter/detail + internal note + contacted flag + archive. Read-only otherwise.
- SEO: per-page titles/descriptions/canonical, OG/Twitter, sitemap.xml, robots.txt
  (staff/admin/customer disallowed), LocalBusiness/AutoRepair + Service JSON-LD.
- Security headers + per-request CSP nonce.

## Phase 1 acceptance criteria (PDF §7.10) — status
| ID | Criterion | Status |
|---|---|---|
| P1-AC-01 | Valid booking from mobile & desktop | DONE (responsive form) |
| P1-AC-02 | Booking in MySQL with unique reference | DONE (tested) |
| P1-AC-03 | Official email contains all details | DONE (HTML+text mailable) |
| P1-AC-04 | Mail failure logged, booking kept | DONE (tested) |
| P1-AC-05 | Protected page needs credential | DONE (tested) |
| P1-AC-06 | Staff filter & open details | DONE (tested) |
| P1-AC-07 | Directions opens correct map | DONE once real Maps pin confirmed (placeholder now) |
| P1-AC-08 | Approved brand colours/logo/voice | DONE |

## Tests
29 passing (90 assertions) on MariaDB — unit (phone, money, status transitions) and
feature (public pages, booking submission incl. failure paths, staff viewer).
Run: `php artisan test`. Format: `./vendor/bin/pint`.

## Before going live (owner actions)
1. Confirm and enter real business values (see OPEN_BUSINESS_VALUES.md) into settings.
2. `php artisan booking-viewer:hash-password` → set a **unique** production hash.
3. Configure SMTP + SPF/DKIM/DMARC; set `BOOKING_ALERT_TO`.
4. Verify HOSTING_PREFLIGHT section B; enable SSL/HTTPS.
5. Confirm legacy brochure address/phone before publishing (PDF Risks §20).

## Known limitations / TODO
- Business values are placeholders until confirmed.
- Production PHP 8.4 / MariaDB 11.4 not yet verified on the live account (preflight B).
- Phase 2 features exist only as the flagged roadmap (see AGENTS.md).
