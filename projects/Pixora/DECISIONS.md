# Pixora — Decisions

Current approved decisions only. Dates are decision/implementation dates.

| Date | Decision | Status |
|---|---|---|
| 2026-12-10 | Fix audit red flags before premium work; proper recheck before every server fix | Implemented |
| 2026-12-10 | Unknown pixel IDs must not auto-register | Implemented, verified |
| 2026-12-10/11 | Never use Hostinger File Manager Find & Replace on PHP (strips `$`); direct typing only, verify every save, prefer whole-file uploads | Standing rule |
| 2026-12-11 | Token/lockout flags before premium pass | Implemented |
| 2026-12-13 | Encrypt Gmail credential files at rest (AES-256-GCM, 600), private folder 700, per-IP login lockout (5 fails / 15 min, hashed IPs) | Implemented, verified live |
| 2026-12-14 | Premium dashboard pass with smooth animations; vault documentation at the end | Implemented; Haider's visual verdict unresolved |
| 2026-12-15 | Deep audit before vault update; do not document unverified file layers as verified | Partial audit done; file pass still pending |
| 2026-12-18 | Extract tool as ZIP (sanitized config, secrets excluded) + complete install MD for another AI; server untouched | Delivered to Haider |
| 2026-12-18 | Tool name: **Pixora** — "Pixora — SerpNexa Email Pixel Dashboard" | Named by Haider |
| 2026-12-18 | Add Google Ads-style Yesterday date preset picker, remove other date buttons | Requested, not yet implemented |
| Standing | Never open sent outreach mail in Gmail UI (fires pixel via proxy); verify via API | Standing rule |
| Standing | Unique pixel per email (`<slug>-01` / `<slug>-fu-01`) | Standing rule |
| Standing | No secret values in chat, vault, or ZIPs; placeholders/templates only | Standing rule |
