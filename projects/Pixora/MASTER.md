# Pixora — SerpNexa Email Pixel Dashboard

**State:** Successful project, in active production use. Vault update approved by Haider 2026-12-18. Tool named **Pixora** by Haider 2026-12-18 (previously documented in this vault as `projects/Pixel-Firing/`).
**Last verified:** 2026-12-18 (tool extraction + external checks; see verification limits below).

## What it is
Pixora is SerpNexa's self-hosted email open-tracking pixel and private dashboard, live on serpnexa.com (Hostinger, PHP 8.3). Every outreach email carries a unique 1x1 tracking pixel; when a prospect opens the mail and images load, the pixel fires and the open is logged. A private, login-key-protected dashboard shows tracked emails, activity timeline, and IP locations.

## How it works
- Unique pixel ID per email: openers `<slug>-01`, follow-ups `<slug>-fu-01`, embedded as `https://serpnexa.com/px/t.php?id=<pixel-id>`.
- `t.php` serves a 1x1 GIF and logs timestamp, pixel ID, IP, user agent. Unknown valid-format IDs do NOT auto-register (removed 2026-12-10; prevents bloat/abuse).
- Gmail sync cron (`*/5`) reads recent Sent mail (read-only Gmail scope), registers pixels from tracker URLs, verifies send times. Alert cron (`*/10`) watches sync health.
- **Never open a sent email in Gmail UI** — Google's image proxy fires the pixel and it looks like a prospect open. Verify sends via Gmail API only. Dashboard separates before-send / automated / marked-as-mine activity for this reason.
- Registration lag: a send just after a sync run appears up to ~5 minutes later. Zero opens minutes after sending is normal.

## Architecture
- Code: `public_html/px/` — 15 files: `t.php`, `stats.php` (dashboard, ~67 KiB), `gmail.php`, `gmail-lib.php`, `gmail-cron.php`, `gmail-alert-lib.php`, `gmail-alert-cron.php`, `geo-lib.php`, `geo-cron.php` (geo inactive), `lib.php`, `config.php`, `secret-lib.php`, `login-guard.php`, `dashboard.css`, `.htaccess`.
- Private data: `serpnexa-pixel-private/` OUTSIDE web root (700) — pixels/opens/state JSON+log, encrypted Gmail credential files (600), `secret.key` (600), `backups/`. No database; JSON/log storage with file locking.
- Dashboard: login key (bcrypt hash in config), session cookie strict/httponly/SameSite scoped to `/px/`, CSRF on state changes, six stat cards, Emails/Activity/Locations tabs, search/filters, create-pixel, copy URL, mark-mine/delete. Premium CSS layer added 2026-12-14 (glass/gradient, animations, reduced-motion, sticky tabs); CSP `style-src 'self'` required for the external stylesheet.

## Security work completed (verified live at the time)
- 2026-12-10 audit + fixes: leftover diagnostic file deleted (404), `.htaccess` backups moved out of web root, direct-access guards + deny list (403s verified), unknown-ID auto-registration removed.
- Incident lesson 2026-12-10/11: Hostinger File Manager Find & Replace (regex) strips `$` signs — caused dashboard 500 + pixel-logging gap. Rule: never Find & Replace PHP there; direct typing only, verify every save; prefer uploading whole files.
- 2026-12-13: Gmail token/client files encrypted at rest (AES-256-GCM envelope via `secret-lib.php`, 600), private folder 755->700, per-IP login lockout added (`login-guard.php`: 5 failures = 15 min block, hashed IPs, session lockout kept; tested then reset clean). One-time migration self-deleted. Helper bug (double-path read) briefly errored sync 21:50/21:55, fixed, sync recovered 22:00 with token-refresh write.
- 2026-12-14 premium pass + fix: dashboard Gmail panel must read secrets via `snx_secret_read()` (plain JSON read showed false "not connected"); dashboard-head CSS link re-added (`dashboard.css?v=2`), Hostinger cache purged. Haider said panel still looked similar — visual verdict unresolved (possible local cache / apex-vs-www / subtle layering over inline styles).

## Deep audit status (honest limits)
- 2026-12-15 + retry 2026-12-17: Hostinger File Manager unreachable in Buddy's browsers, so file-level layers (code, auth internals, secrets/permissions, data files) were UNVERIFIED in the deep audit. External layers verified: sync/alert healthy, guards 403, private data not web-readable, HTTPS forced, lifetime SSL, daily backups current, malware clean, premium CSS live on login.
- Findings: PHP `log_errors` off (silent failures), SSH password auth + lingering 2026-10-10 temporary-audit SSH key, plain FTP port 21, WordPress updates pending, www serves login instead of apex redirect, backups same-account only (no off-account copy of code + secret key).
- 2026-12-18 File Manager loaded again; tool extracted (below). A full file-level audit pass is still recommended before claiming the code layer deep-audited. This document does not claim it.

## Extraction / portability (2026-12-18)
- Server left untouched; copy only. Tool ZIP delivered to Haider: all 15 `px/` files with `config.php` replaced by a sanitized template (no hash), private secrets/data excluded, plus install guide inside.
- 775-line install guide for another AI to install the same setup on another server delivered to Haider (placeholders only, unverified items marked, source ZIP is truth).
- Docs only in this vault — no source code, no secrets, per vault rules.

## Pending / next steps
1. Google Ads-style date preset picker (Custom/Today/Yesterday/This week/Last 7/Last week/Last 14/This month/Last 30/Last month/All time + start/end) replacing other date buttons — requested by Haider 2026-12-18, NOT yet implemented.
2. Rotate dashboard login key (rotation due; value never recorded in chat/vault).
3. Encrypted off-account backup of code + secret key; document Gmail reconnect if key lost (key loss = encrypted credentials unreadable).
4. File-level deep audit completion; enable PHP error logging (display off); remove temporary SSH key / restrict SSH+FTP if unused; WordPress updates in a maintenance window; www->apex consistency.
