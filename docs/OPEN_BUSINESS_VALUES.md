# Open Business Values — Central TODO Register

The master spec forbids inventing business facts. Every value below is **unconfirmed**
and is driven through database `application_settings` (editable) or `.env` (secrets),
seeded with **clearly-labelled placeholder data** in the non-production seeder.
Confirm with the owner (Mr. Chaminda Perera) before production launch.

Source: Master Requirements PDF §7.8, §23.4, and Risks §20.

Updated 2026-06-22: owner supplied the brochure + business profile, so most
contact/identity/service values are now **CONFIRMED** and seeded as real data.

| Key | Where stored | Value / placeholder | Status |
|---|---|---|---|
| Confirmed address | setting `business.address` | 329/3 Makola Road, Kiribathgoda 11850, Makola | **CONFIRMED** |
| Primary phone (landline) | setting `business.phone` | +94 11 442 2699 | **CONFIRMED** |
| WhatsApp / mobile | setting `business.whatsapp` | +94 77 370 0499 | **CONFIRMED** |
| Official email | setting `business.email` | sandlautocare@outlook.com | **CONFIRMED** |
| Opening hours | setting `business.hours` | Mon–Sun 8:00 AM – 6:00 PM | **CONFIRMED** (Google; may change) |
| Landmark / directions | settings `business.landmark`/`directions` | Munasinghe Mahal, near Thambiligasmulla Junction | **CONFIRMED** |
| Areas served | setting `business.areas_served` | Makola, Kiribathgoda, Gonawala… | **CONFIRMED** |
| Facebook / Instagram | settings `social.*` | facebook.com/sandlautocare, instagram.com/sandlautocare | **CONFIRMED** |
| Service catalogue (names/descriptions) | `services` table seed | real brochure catalogue | **CONFIRMED** |
| Tagline | setting `business.tagline` | "We Take Care of Your Vehicle" | **CONFIRMED** |
| Booking-alert recipient | `.env` BOOKING_ALERT_TO | sandlautocare@outlook.com (local) | CONFIRMED value; set on host |
| **Exact Google Maps pin (lat/lng)** | settings `business.map_*` | map_url set; lat/lng blank | **OPEN** — add precise pin/embed |
| **Service prices / durations** | `services` table | all "Price on enquiry" (brochure prices blank) | **OPEN** — confirm pricing |
| Final domain name | `.env` APP_URL | `https://yourdomain.com` | OPEN |
| Sender email + SPF/DKIM/DMARC | `.env` MAIL_*, DNS | template | OPEN (host/DNS) |
| Who may mark vehicle "ready" | setting `booking.ready_requires_role` | default: cashier | OPEN (owner, PDF §9) |
| Invoice format (PDF vs upload) | setting `invoice.mode` | HTML print + optional upload | OPEN (Phase 2) |
| Loyalty point rules & tiers | settings `loyalty.*` | — | OPEN (Phase 2) |
| Marketing consent wording + version | settings `consent.*` | placeholder (REQUIRES LEGAL) | OPEN |
| Hosted-email hourly limits | `.env` SYSTEM_EMAIL_HOURLY_*_LIMIT | empty | OPEN (host) |
| WhatsApp templates + Graph version + IDs | `.env` + `whatsapp_templates` | fake driver | OPEN (Phase 2) |

> Note: "Kiribathgoda" appears in the postal address (the single workshop sits on
> Makola Road between Makola and Kiribathgoda). This is NOT a second branch — no
> multi-location logic is introduced (spec §2).
>
> A 3.9★ Google rating (≈25 reviews) exists, but per spec we do not display review
> statistics until genuine reviews are imported with their source (Phase 2).
>
> Legacy brochure photos are in `resources/brand/img/Brochure/`.
