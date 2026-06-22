# Decision Log — S&L Auto Care Digital Platform

This log records architecture and dependency decisions. Each entry is dated and
states the reason. New third-party packages must be justified here (spec §7).

> Dates use ISO format. Author: implementation team.

---

## D-001 — Framework: Laravel (server-rendered monolith)
**Date:** 2026-06-22 · **Status:** Accepted

Modular Laravel monolith with Blade + Tailwind + minimal Alpine.js. The system is
predominantly forms, CRUD, booking workflows, tables, filters and dashboards —
all well served by server-rendered Blade. React/Vue/Inertia/Livewire were
**rejected** to avoid extra state management, larger JS bundles, more build
complexity and more failure points for little business advantage (spec §7).

## D-002 — Laravel 12 + PHP 8.2 for build, PHP 8.4 in production *(approved deviation)*
**Date:** 2026-06-22 · **Status:** Accepted (owner-approved deviation)

The master prompt specifies Laravel 13 + PHP 8.4. The **production** Core++ host
is confirmed at PHP 8.4.21 / MariaDB 11.4.10. However, the **local development
machine runs PHP 8.2.12** (XAMPP). Laravel 13 requires PHP 8.4 and will not
install or run locally.

**Decision (owner-approved):** Build on **Laravel 12.x** (requires PHP 8.2+) so the
codebase can be developed *and tested* locally now. Laravel 12 is fully forward
compatible with PHP 8.4, so production deployment on 8.4 is unaffected.

**Implications / guard rails:**
- All code is written to be PHP 8.4-safe (typed signatures, enums, no deprecated APIs).
- Composer platform config pins runtime expectations; upgrade path to Laravel 13
  is a `composer require laravel/framework:^13` bump once the local box has 8.4.
- `docs/HOSTING_PREFLIGHT.md` records the production 8.4 requirement as REQUIRES
  HOST CONFIRMATION until verified on the live account.
- Local MariaDB is 10.4.32; production is 11.4.10. Migrations/queries avoid
  version-specific syntax. Integration tests run on MariaDB (not SQLite).

## D-003 — Database: MariaDB, InnoDB, utf8mb4_unicode_ci
**Date:** 2026-06-22 · **Status:** Accepted

MariaDB with InnoDB, `utf8mb4` / `utf8mb4_unicode_ci`, foreign keys, unique
constraints, indexes, reversible migrations, soft deletes where history matters.
Integration tests run against a dedicated MariaDB database (`sl_auto_care_test`),
not SQLite, to catch engine-specific behaviour (spec §16).

## D-004 — No authentication / frontend starter kit
**Date:** 2026-06-22 · **Status:** Accepted

The platform needs phone-first registration, phone+email OTP, optional passwords,
separate customer/staff behaviour, Phase 1 fixed staff access and Phase 2 role
accounts. A generic starter kit would be largely replaced. Authentication is
built on Laravel-native primitives (sessions, guards, hashing) (spec §7).

## D-005 — Queue: database driver; no Redis/Horizon
**Date:** 2026-06-22 · **Status:** Accepted

`QUEUE_CONNECTION=database`. Core++ shared hosting cannot be assumed to run Redis
or a persistent Horizon supervisor. The database queue works with cron-driven
`queue:work --stop-when-empty --max-time=45`. Named queues: high, default, low.

## D-006 — Cache: file; Session: database
**Date:** 2026-06-22 · **Status:** Accepted

`CACHE_STORE=file` (avoids extra MariaDB writes for ordinary cache),
`SESSION_DRIVER=database` (supports controlled invalidation and role-based
timeouts). If file-cache locking proves unreliable in production preflight,
switch `CACHE_STORE=database` (spec §57).

## D-007 — Cron-safe commands, no persistent daemon
**Date:** 2026-06-22 · **Status:** Accepted

All long-running work (queue, campaigns) is built as short-lived, lock-guarded
commands that exit before the next one-minute cron tick. No Supervisor dependency
(spec §54, §56).

## D-008 — Campaign pacing is best-effort, not guaranteed
**Date:** 2026-06-22 · **Status:** Accepted

`campaigns:process` sends ~1 message / configured interval, capped per run, and
relies on the next cron tick to continue. Exact second-by-second global timing is
**not promised** — provider latency, cron start delay and shared-host scheduling
cause variance. Idempotency prevents duplicate sends (spec §54).

## D-009 — WhatsApp & OTP behind interfaces; native HTTP client, no SDK
**Date:** 2026-06-22 · **Status:** Accepted

`WhatsAppClient` interface with `Meta`, `Fake`, `Log` implementations using
Laravel's native HTTP client. Same interface pattern for the OTP sender and
invoice file generation/storage. No Twilio/WhatsApp SDK (spec §49).

## D-010 — Full schema deployed up front; Phase 2 gated by feature flags
**Date:** 2026-06-22 · **Status:** Accepted

Both phases are built now. All migrations may be deployed initially; Phase 2
features stay disabled via `config/features.php` + middleware + permissions until
activation. Phase 1 remains independently deployable and secure (spec §10, §11).

## D-011 — Money stored as integer minor units
**Date:** 2026-06-22 · **Status:** Accepted

All monetary values stored as `*_minor` integers plus a `currency` column
(default LKR). A small internal `Money` formatter renders display values. No
floating-point money (spec §15).

## D-012 — Security architecture summary
**Date:** 2026-06-22 · **Status:** Accepted

OWASP-aligned: Form Requests for all input, Policies/Gates for authorisation,
DB transactions for booking/invoice/loyalty integrity, hashed passwords & OTPs,
private invoice storage with authorised download routes, image re-encoding,
webhook signature + idempotency, CSP/security-header middleware, named rate
limiters, audit logging for sensitive actions, least-privilege DB user (spec §62).

---

## D-013 — Invoice PDF generation: barryvdh/laravel-dompdf
**Date:** 2026-06-22 · **Status:** Accepted (owner-approved)

Phase 2 invoices are auto-generated as PDFs in-app (owner decision). `dompdf` is a
pure-PHP HTML→PDF renderer with no system binaries (unlike wkhtmltopdf), so it runs
on Core++ shared hosting without extra server packages. Wrapped behind the
`InvoicePdfRenderer` interface (per D-009) with `Dompdf` and `Fake` implementations
so tests never shell out or render real PDFs. Generated files are written to private
storage and served only through authorised, policy-checked download routes (D-012).

---

## Third-party packages added beyond the Laravel 12 skeleton
- **barryvdh/laravel-dompdf** — server-side invoice PDF rendering (D-013). Pure PHP,
  no system binaries; suitable for Core++ shared hosting.
