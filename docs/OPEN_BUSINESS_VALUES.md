# Open Business Values — Central TODO Register

The master spec forbids inventing business facts. Every value below is **unconfirmed**
and is driven through database `application_settings` (editable) or `.env` (secrets),
seeded with **clearly-labelled placeholder data** in the non-production seeder.
Confirm with the owner (Mr. Chaminda Perera) before production launch.

Source: Master Requirements PDF §7.8, §23.4, and Risks §20.

| Key | Where stored | Placeholder used | Status |
|---|---|---|---|
| Final domain name | `.env` APP_URL | `https://yourdomain.com` | OPEN |
| Official booking email | `.env` BOOKING_ALERT_TO | `official@yourdomain.com` | OPEN |
| Sender email(s) | `.env` MAIL_FROM_ADDRESS | `notifications@yourdomain.com` | OPEN |
| Confirmed Makola address | setting `business.address` | "[PLACEHOLDER] Makola, Sri Lanka" | OPEN |
| Google Maps pin (lat/lng/url) | settings `business.map_*` | placeholder coords | OPEN |
| Primary phone | setting `business.phone` | "[PLACEHOLDER] +94 XX XXX XXXX" | OPEN |
| WhatsApp number | setting `business.whatsapp` | "[PLACEHOLDER] +94 XX XXX XXXX" | OPEN |
| Opening days/hours | settings `business.hours_*` | placeholder hours | OPEN |
| Holiday dates | setting `business.holidays` | empty | OPEN |
| Final service list / descriptions / durations / price display | `services` table seed | dev-only sample services | OPEN |
| Who may mark vehicle "ready" (Cashier vs Admin only) | setting `booking.ready_requires_role` | default: cashier allowed | OPEN (owner decision, PDF §9 note) |
| Invoice format: generate PDF vs upload | setting `invoice.mode` | default: HTML print + optional upload | OPEN |
| Loyalty point rules & tier thresholds | settings `loyalty.*` | placeholder tiers | OPEN |
| Marketing consent wording + version | setting `consent.marketing_wording` / `consent.version` | placeholder text | OPEN |
| Facebook / Instagram links | settings `social.*` | empty | OPEN |
| Hosted-email hourly limits | `.env` SYSTEM_EMAIL_HOURLY_*_LIMIT | empty (must confirm with host) | OPEN |
| SPF / DKIM / DMARC records | DNS (see EMAIL_SETUP.md) | — | OPEN |
| WhatsApp approved template names + Graph version + IDs | `.env` + `whatsapp_templates` | fake driver | OPEN |

> Legacy brochure photos are in `resources/brand/img/Brochure/`. The PDF (§7.8,
> Risks §20) requires re-confirming any address/phone taken from them before
> publication — do **not** publish brochure contact details unverified.
