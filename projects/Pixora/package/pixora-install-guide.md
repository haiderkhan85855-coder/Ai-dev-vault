# Pixora — Email Pixel Dashboard: Installation Guide

> **Tool name:** Pixora (named 2026-12-18). Branding inside the tool: Pixora login/dashboard titles, PIXORA · PRIVATE header, Pixora alert emails.
> **Audience:** an AI model (or developer) installing Pixora, this exact tool on a new server.
> **Source of truth:** the source ZIP of the `px/` folder, if provided with this guide.
> This guide describes the established behaviour, layout, and lessons from the live
> Pixora install (audited/fixed December 2026). Where this guide and the source
> code disagree, **the source code wins** — update your understanding, do not
> "fix" the code to match this document without owner approval.
> **No secrets are in this guide.** Every credential is a placeholder like
> `<LOGIN_KEY>`. Never invent, reuse, or paste real secret values into chat,
> tickets, or this file.

---

## 0. Verification status — read first

- The live system was audited externally and through targeted code work on
  2026-12-10 → 2026-12-17. Security fixes, token encryption, per-IP login
  lockout, and a premium CSS pass were applied and live-verified.
- **A full file-level deep audit was NOT completed**: Hostinger File Manager was
  unreachable from the audit browser on 15–17 Dec 2026 ("Couldn't reach the
  file manager"), so the internals of `stats.php`, `gmail-lib.php`, `lib.php`,
  `t.php`, `gmail.php`, `geo-lib.php`, `.htaccess`, and the private data files
  were **not re-read line-by-line** in that audit. Sections describing those
  files are based on earlier targeted reads, recon, and observed live behaviour.
- `secret-lib.php`, `login-guard.php`, and `dashboard.css` were authored locally
  and are known exactly.
- **Installing AI instruction:** if you have the source ZIP, read every file
  before deploying. Verify each claim in this guide against the code. Flag any
  mismatch to the owner instead of silently changing behaviour. Do not invent
  functions, fields, or config keys that are not in the source.

---

## 1. Purpose and overview

A small, self-hosted, single-operator email-open tracking tool:

- Each outreach email embeds a unique 1×1 tracking pixel image.
- When the recipient's mail client (or Gmail's image proxy) loads the image,
  the server logs the open: timestamp, pixel ID, IP, user agent, hash.
- A private, password/key-protected dashboard shows which emails were opened,
  when, how often, from where (IP location enrichment), and whether activity
  looks human, automated, before-send, or the operator's own.
- A Gmail integration (read-only OAuth) watches the operator's **Sent** folder,
  finds tracker URLs in sent mail, registers those pixels, and verifies actual
  send times — so the dashboard can separate "before send" noise from real
  after-send opens.
- No database. State is JSON files + an append-only log in a private directory
  **outside** the web root. No SQL anywhere.

Design intent: tiny, auditable, cheap shared-hosting friendly, hard to expose
accidentally. One operator, one login key, no user accounts.

---

## 2. Architecture and data flow

```
                         ┌────────────────────────────────────────────┐
                         │              NEW SERVER                    │
                         │                                            │
 Operator sends mail     │  public_html/px/        (web-accessible)   │
 with embedded pixel ────┼─► t.php ──logs open──┐                     │
   <img src="https://    │  stats.php (dashboard)│                     │
   <DOMAIN>/px/t.php?    │  gmail.php (OAuth UI) │                     │
   id=<slug>-01">        │  *.php libs, .htaccess│                     │
                         │  dashboard.css        │                     │
 Recipient opens mail ───┼─► t.php returns 1×1 GIF, appends opens.log │
                         │                      │                     │
                         │  <PRIVATE_DIR>/  (OUTSIDE public_html)     │
 Cron */5 ───────────────┼─► gmail-cron.php ──► pixels.json           │
 Cron */10 ──────────────┼─► gmail-alert-cron.php  opens.log          │
                         │                      gmail_auth.json (enc) │
                         │                      gmail_client.json(enc)│
                         │                      secret.key (600)      │
                         │                      state JSON files      │
                         │                      backups/              │
                         └───────▲──────────────────▲─────────────────┘
                                 │ OAuth read-only  │ HTTPS
                            Gmail API (Sent)    Operator browser
```

### Data flow, step by step

1. **Compose:** operator (or their mail tool) embeds
   `<img src="https://<DOMAIN>/px/t.php?id=<UNIQUE_PIXEL_ID>" width="1" height="1" alt="">`
   in an outgoing HTML email. Pixel IDs are unique per email:
   - opener: `<slug>-01` (e.g. `acme-furniture-01`)
   - follow-up: `<slug>-fu-01`
   Never reuse an ID across recipients — one ID = one email to one prospect.
2. **Send:** mail is sent from the connected Gmail account.
3. **Register:** within ~5 minutes, `gmail-cron.php` lists recent Sent
   messages via the Gmail API (read-only scope), extracts tracker URLs,
   registers the pixel IDs in `pixels.json`, and records verified send times.
   A send just after a cron run appears after the next run — up to ~5 min lag
   is normal and is **not** a fault.
4. **Open:** recipient opens the mail; their client or Gmail's image proxy
   fetches `t.php?id=...`; `t.php` validates the ID format, appends a line to
   `opens.log`, and returns a 1×1 GIF. **Unknown valid-format IDs do NOT
   auto-register** (removed deliberately — auto-registration allowed bloat /
   abuse). The open is still logged by ID; registration comes from Gmail sync
   or manual creation in the dashboard.
5. **Review:** operator logs into `stats.php` with the private login key and
   sees stat cards + Emails / Activity / Locations tabs. Opens are classified
   (after-send, before-send, automated, marked-as-mine, send-time-unverified).
6. **Watchdog:** `gmail-alert-cron.php` every 10 minutes checks sync health
   and alerts if sync is stale/erroring (e.g. token revoked).

### Critical operating rule

**Never open a sent outreach email in the Gmail UI.** Opening it loads the
pixel through Google's image proxy and records a fake "prospect open".
Verify sends through the Gmail API / dashboard registration only.

---

## 3. Server requirements

| Requirement | Notes |
|---|---|
| PHP | 8.3 observed live (8.3.37). Use PHP ≥ 8.1; 8.3 recommended. |
| Web server | Apache or LiteSpeed with `.htaccess` support (deny rules, headers). On nginx, translate the deny rules to `location` blocks — do not skip them. |
| HTTPS | Mandatory. Force HTTPS, valid certificate, HSTS if available. Pixel URL must be `https://`. |
| Cron | Ability to run PHP CLI scripts every 5 and 10 minutes. |
| PHP extensions | `openssl` and/or `sodium` (secret encryption; sodium preferred if present, else AES-256-GCM via OpenSSL), `json`, `curl` or `allow_url_fopen` for Gmail API + optional geo lookup, `mbstring` recommended. |
| Writable private dir | A directory **outside** `public_html`/web root, writable by the PHP/cron user, mode `700`. |
| Outbound HTTPS | To Google OAuth/Gmail API; optionally to `https://ipwho.is/` for geo enrichment. |
| `display_errors` | **Off** in production. |
| `log_errors` | **On** (the live install had it off — audit finding; fix on new installs), with a private error log path. |
| File uploads | Not needed by the tool; keep limits sane. |

Not required: database, Composer, Node, build step, external fonts/CDN
(CSP blocks them by design — system fonts only).

---

## 4. Directory layout

```
<ACCOUNT_HOME>/
├── public_html/                     ← web root (WordPress may coexist here)
│   └── px/                          ← the tool (15 files)
│       ├── t.php                    pixel endpoint
│       ├── stats.php                dashboard + login (~67 KiB, big file)
│       ├── gmail.php                Gmail OAuth/admin page
│       ├── gmail-lib.php            Gmail sync engine
│       ├── gmail-cron.php           cron entry: sync
│       ├── gmail-alert-lib.php      sync-health watchdog logic
│       ├── gmail-alert-cron.php     cron entry: watchdog
│       ├── geo-lib.php              IP geo enrichment helpers
│       ├── geo-cron.php             cron entry: geo (optional/inactive)
│       ├── lib.php                  storage helpers
│       ├── config.php               dashboard bcrypt hash + paths/base config
│       ├── secret-lib.php           encrypted secret storage
│       ├── login-guard.php          per-IP login lockout
│       ├── dashboard.css            premium presentation layer
│       └── .htaccess                deny list + security headers
│
└── <PRIVATE_DIR>/                   ← OUTSIDE web root, mode 700
    │                                  (live name: pixora-private/)
    ├── pixels.json                  registered pixels + send metadata
    ├── opens.log                    append-only open events
    ├── gmail_auth.json              OAuth tokens — ENCRYPTED envelope, 600
    ├── gmail_client.json            OAuth client config — ENCRYPTED, 600
    ├── secret.key                   encryption key, 600 — NEVER share/commit
    ├── exclusions.json              excluded IPs / own-activity rules
    ├── deleted_pixels.json          tombstones for deleted pixels
    ├── gmail_seen.json              processed Sent message IDs
    ├── gmail_sync.json              last sync status/health
    ├── gmail_alert_state.json       watchdog state
    ├── login_attempts.json          per-IP lockout state (hashed IPs), 600
    ├── .htaccess                    deny-all (defence in depth)
    └── backups/                     dated pre-edit backups
```

Rules:

- `<PRIVATE_DIR>` must not be reachable by URL. Verify: requesting
  `https://<DOMAIN>/px/pixels.json` and `/px/opens.log` must return 404, and
  `/px/` must return 403.
- Private folder mode `700`; secret/token files `600`; `login_attempts.json`
  `600`. Code files normal `644` (or stricter if the host allows).
- hPanel-style alias on the live install was
  `/domains/<DOMAIN>/pixora-private` — path names vary by host;
  what matters is: outside web root + `700` + PHP/cron user can read/write.

---

## 5. File-by-file responsibilities

### `t.php` — tracking pixel endpoint
- Public, unauthenticated (by design — mail clients fetch it).
- Validates pixel ID format (strict regex; reject path traversal / junk).
- Appends one sanitized line to `opens.log`:
  timestamp, pixel ID, IP, user agent, hash fields.
- Returns a 1×1 GIF with no-cache style headers.
- **Unknown IDs do not auto-register** as pixels (anti-bloat). Logging still
  records the ID that was hit.
- Errors must never break the image response: the GIF is returned even if
  logging fails — but that also means logging failures are silent, so the
  acceptance tests in §16 must prove logging actually works.
- Bare `t.php` (no ID) returns the 1×1 image and logs nothing meaningful;
  safe for health checks. Never test with a real prospect ID.

### `stats.php` — dashboard + login (largest file, ~67 KiB)
- Single private login key form ("Private login key" field, no username).
- Verifies key against bcrypt hash in `config.php`.
- Session handling, CSRF tokens on every state-changing POST, logout.
- Session lockout **and** per-IP lockout via `login-guard.php` (see §7).
- Renders: header, Gmail connection/sync status panel, "How tracking works"
  explainer, six stat cards, Emails / Activity / Locations tabs (see §10).
- **Must read Gmail secret files via `pixora_secret_read()`**, never plain
  `pixora_read_json()` — plain reads see only the encrypted envelope and produce
  a false "Gmail is not connected" warning (real bug, fixed 2026-12-14).
- Sets CSP including `style-src 'self'` so `dashboard.css` can load;
  inline styles only otherwise. Links `dashboard.css?v=<VERSION>` in both
  login and dashboard `<head>`.

### `gmail.php` — Gmail OAuth / admin page
- Session-gated: unauthenticated visitors redirect to `stats.php` login.
- Shows connection status, Google OAuth setup fields, connect/disconnect,
  test-sync action, cron instructions, alert test/status, manual notes.
- OAuth flow uses state parameter + profile checks; **read-only Gmail scope**.
- All token/client reads and writes go through `secret-lib.php`
  (`pixora_secret_read()` / `pixora_secret_change()`), never plaintext JSON.
- Links `dashboard.css?v=<VERSION>`; CSP `style-src 'self'`.

### `gmail-lib.php` — Gmail sync engine
- Reads encrypted tokens via `secret-lib.php`; refreshes access token when
  expired and writes the refreshed token back encrypted.
- Lists recent **Sent** messages, extracts `t.php?id=...` tracker URLs,
  registers pixels into `pixels.json`, records verified send times,
  tracks processed messages in `gmail_seen.json`.
- Writes sync status/health to `gmail_sync.json`
  (status, new/matched counts, last success, last error).
- TLS verification on for all Google API calls.

### `gmail-cron.php` — sync cron entry
- CLI-only (direct web access must be denied/blocked).
- Runs the sync; prints a small JSON status line
  (`status`, `new_messages`, `matched_pixels`, `last_success`, `last_error`)
  plus health — this output is the operator's proof sync is alive.

### `gmail-alert-lib.php` / `gmail-alert-cron.php` — watchdog
- Checks sync freshness/health from `gmail_sync.json`; records state in
  `gmail_alert_state.json`; alerts (per its configured channel) when sync is
  stale or erroring — e.g. revoked token. Cron entry is CLI-only.

### `geo-lib.php` / `geo-cron.php` — IP location enrichment (optional)
- Enriches open IPs with country/city/network via fixed endpoint
  `https://ipwho.is/` (hardcoded host — no user-controlled URL, no SSRF).
- `geo-lib.php` has a direct-access guard and is in the `.htaccess` deny list.
- On the live install the geo cron was **inactive/absent**; dashboard location
  features degrade gracefully. Enable only if the owner wants it.

### `lib.php` — storage helpers
- Path resolution into `<PRIVATE_DIR>` (`pixora_path()`), JSON read/change
  helpers with file locking, storage initialisation, request logging helper
  (`pixora_log_request()` logs any ID passed to it — callers decide policy).
- **Critical API contract:** `pixora_read_json()` takes a **filename** and
  applies `pixora_path()` internally.
  - ✅ `pixora_read_json('gmail_auth.json')`
  - ❌ `pixora_read_json(pixora_path('gmail_auth.json'))` — double-paths, silently
    returns empty data. This exact bug broke Gmail sync for two cron runs on
    2026-12-13. Never pass a full path to `pixora_read_json()`.
- `pixora_change_json()` does locked in-place truncate/write: preserves existing
  file permissions, is **not** atomic-rename, and newly created files default
  to `644` — therefore secret helpers explicitly `chmod 0600` after writes.
- `pixora_init_storage()` creates the private directory `0700` only if missing;
  it does not chmod an existing directory — set `700` yourself at install.

### `config.php` — configuration
- Holds the dashboard login-key **bcrypt hash** (never the plaintext key),
  storage/base configuration (private dir path, base URL).
- Denied by `.htaccess`; never web-readable; never commit a real hash to a
  public repo; template it with placeholders in the ZIP if possible.

### `secret-lib.php` — encrypted secret storage (known exactly)
- Direct-access guard (403 if requested directly); requires `lib.php`.
- `pixora_secret_key()`: reads `secret.key` from the private dir
  (base64-encoded 32-byte key); creates it race-safely (`fopen 'x'`,
  `random_bytes(32)`, `chmod 0600`) if absent.
- `pixora_secret_encrypt(array)`: JSON-encodes, then encrypts with
  **Sodium secretbox** if available, else **AES-256-GCM** (OpenSSL, 12-byte
  random IV, auth tag). Envelope format:
  `{"_pixora_enc":1,"alg":"sodium"|"aes-256-gcm","nonce":"<b64>","tag":"<b64, GCM only>","ct":"<b64>"}`
  (Live install used the AES-256-GCM path.)
- `pixora_secret_decrypt(envelope)`: returns array or `null` on any failure
  (tamper/wrong key ⇒ refusal, never partial data).
- `pixora_secret_read(file)`: **dual-read** — legacy plaintext JSON is accepted;
  `_pixora_enc` envelopes are decrypted. This enables zero-downtime migration.
- `pixora_secret_change(file, mutator)`: locked read-modify-write; refuses to
  overwrite data it cannot decrypt; every write is encrypted; `chmod 0600`.
- Used for `gmail_auth.json` and `gmail_client.json` everywhere
  (`gmail-lib.php`, `gmail.php`, `stats.php` status panel).

### `login-guard.php` — per-IP login lockout (known exactly)
- Direct-access guard (403); requires `lib.php`.
- Second layer on top of the session lockout in `stats.php`: **5 failed
  logins from one IP block that IP for 15 minutes (900 s)**, even if cookies
  are cleared. Successful login clears the IP's record.
- IPs stored only as `sha256(IP)` keys in `login_attempts.json` (mode `600`);
  stale records pruned after 24 h.
- API: `pixora_login_guard_blocked()`, `pixora_login_guard_record_failure()`,
  `pixora_login_guard_record_success()`.

### `dashboard.css` — premium presentation layer
- External stylesheet (14,361 bytes on live install), linked as
  `dashboard.css?v=2` from login, dashboard, and Gmail page heads.
- Deep-navy gradient/glow background, glassy panels/cards, refined
  borders/radius/shadows, large tabular numbers, colour-coded status badges,
  sticky tab bar, ≥44 px tap targets, clear focus rings, 16 px mobile inputs
  (prevents iOS zoom), staggered rise/fade animations, live-dot pulse, hover
  lifts, smooth transitions, `prefers-reduced-motion` support.
- System fonts, gradients, shadows only — no external fonts/images (CSP).
- Requires CSP `style-src 'self'` in `stats.php` and `gmail.php`; without it
  the browser silently blocks the stylesheet.
- Bump the `?v=` query on every CSS change to defeat CDN/browser cache.

### `.htaccess` (in `px/`)
- Deny direct access to library/config/cron/helper files, including at least:
  `lib.php`, `config.php`, `gmail-lib.php`, `secret-lib.php`,
  `login-guard.php`, `geo-lib.php`, `geo-cron.php`, `gmail-cron.php`,
  `gmail-alert-lib.php`, `gmail-alert-cron.php`, `.htaccess` itself.
  (Verify the exact list against the source file.)
- Security headers including `X-Content-Type-Options: nosniff` and
  `Referrer-Policy: no-referrer` (or stricter).
- Directory listing off; `/px/` itself returns 403.
- A deny-all `.htaccess` also sits in `<PRIVATE_DIR>` as defence in depth,
  even though that directory is outside the web root.
- Never leave `.htaccess` backup copies in the web root.


---

## 6. Private data files

| File | Contents | Mode |
|---|---|---|
| `pixels.json` | Registered pixels: ID, recipient/campaign metadata if known, verified send time, status | default |
| `opens.log` | Append-only: timestamp, pixel ID, IP, user agent, hash. Contains real visitor IPs/UAs — treat as personal data | default |
| `gmail_auth.json` | OAuth access/refresh tokens, **encrypted envelope only** | `600` |
| `gmail_client.json` | OAuth client ID/secret, **encrypted envelope only** | `600` |
| `secret.key` | Base64 32-byte encryption key | `600` |
| `exclusions.json` | IPs/patterns excluded from "real open" counts (operator's own) | default |
| `deleted_pixels.json` | Tombstones so sync does not resurrect deleted pixels | default |
| `gmail_seen.json` | Processed Sent message IDs (dedupe) | default |
| `gmail_sync.json` | Last sync status, counts, last success/error, health | default |
| `gmail_alert_state.json` | Watchdog state / last alert | default |
| `login_attempts.json` | Hashed-IP lockout records | `600` |
| `backups/` | Dated pre-edit backups of code/config | `700` recommended |

- Exact JSON schemas: verify against source code / a fresh install's generated
  files. Do not hand-craft production data files unless migrating.
- Retention: `opens.log` grows forever unless rotated; agree a retention/
  rotation policy with the owner (personal-data hygiene).

---

## 7. Authentication and session security

- **One private login key**, no username. Operator types the key; server
  verifies with `password_verify()` against the **bcrypt hash** in
  `config.php`. Plaintext key is never stored on the server.
- Generate the hash at install:
  `php -r "echo password_hash('<LOGIN_KEY>', PASSWORD_BCRYPT), PHP_EOL;"`
  and place only the hash in `config.php`. Give the plaintext key to the owner
  through a secure channel; store it in their password manager, not in chat.
- Session cookie: strict mode, `HttpOnly`, `SameSite`, `Secure` (HTTPS),
  cookie path scoped to `/px/`. **Set these flags in code** — do not rely on
  server PHP defaults (live server defaults had httponly/secure off,
  SameSite None; app-level flags must be verified in source).
- Regenerate session ID on login.
- **CSRF token required on every state-changing POST** (create/delete pixel,
  mark-mine, Gmail disconnect, settings, logout actions as applicable).
- **Lockout, two layers:**
  1. Session lockout in `stats.php`: 5 failures ⇒ blocked 900 s, counter reset.
  2. Per-IP lockout in `login-guard.php`: 5 failures from one IP ⇒ that IP
     blocked 900 s, hashed-IP storage, survives cookie clearing.
- All dashboard output escaped (`htmlspecialchars` or equivalent). No `eval`,
  no shell execution, no SQL, no user-controlled includes/redirects.
- Login page reveals nothing beyond the key field: no usernames, no hints.

---

## 8. Secrets management

- Gmail OAuth tokens (`gmail_auth.json`) and client secret
  (`gmail_client.json`) are **encrypted at rest** via `secret-lib.php`
  (Sodium secretbox or AES-256-GCM; `_pixora_enc` envelope). On disk there must
  be **no plaintext `refresh_token` or `client_secret` fields** — verify by
  searching the files for those field names after connecting Gmail.
- `secret.key`: 32 random bytes, base64, mode `600`, in `<PRIVATE_DIR>`.
  The helper auto-creates it on first use if absent.
- Permissions: `<PRIVATE_DIR>` `700`, token/client files `600`,
  `secret.key` `600`, `login_attempts.json` `600`.
- **Caveat (state it to the owner):** the key lives on the same server. This
  protects against file-only disclosure (leaked backup, stray download,
  another account reading files), **not** against full account compromise.
  Folder `700` + encrypted files + off-account encrypted backups are the
  combined defence.
- **Key loss = tokens unrecoverable.** If `secret.key` is lost/corrupt,
  `pixora_secret_read()` returns empty and Gmail shows disconnected; recovery is
  to reconnect Gmail (fresh OAuth) — pixel/open history is unaffected.
  Back up `secret.key` encrypted, off-account, separately from token files.
- Migration from a legacy plaintext install: dual-read accepts plaintext;
  first write re-encrypts. A one-time migration script was used live and
  self-deleted; do not leave migration/diagnostic scripts web-accessible.
- Never copy plaintext token files into `backups/`. Never paste token, client
  secret, login key, bcrypt hash, or `secret.key` contents into chat/tickets.

---

## 9. Gmail integration

### Google Cloud setup (owner or installing AI with owner account)
1. Create/select a Google Cloud project for the tool.
2. Enable the **Gmail API**.
3. Configure OAuth consent screen (external; app name e.g. "Pixora Pixel
   Tracker"; owner as test user if app stays in testing mode — note testing
   mode refresh-token expiry rules; publish/verify per Google policy if the
   owner needs long-lived tokens).
4. Create an **OAuth client ID (Web application)**.
5. Authorized redirect URI: exactly the callback the source `gmail.php`
   expects — read it from the code/Gmail page UI, typically
   `https://<DOMAIN>/px/gmail.php` (verify; trailing slash matters).
6. Enter client ID/secret in the dashboard Gmail page; they are stored
   encrypted in `gmail_client.json`. Never put them in `config.php` or chat.

### Scope and behaviour
- **Read-only Gmail scope only** (e.g. `gmail.readonly`). The tool must never
  send, modify, or delete mail.
- OAuth `state` parameter verified on callback; connected profile checked
  against the expected account where the code supports it.
- Sync: list recent Sent messages → extract tracker IDs from
  `https://<DOMAIN>/px/t.php?id=...` URLs → register in `pixels.json` with
  verified send time → dedupe via `gmail_seen.json` → write health to
  `gmail_sync.json`. Access-token refresh writes back encrypted.
- Disconnect action clears stored auth (encrypted empty state), session +
  CSRF protected.
- Send-time verification is what lets the dashboard classify opens as
  before-send vs after-send; pixels without verified send time are shown as
  "send time not verified" rather than guessed.
- **Bug lesson:** every reader of the secret files — including the
  `stats.php` Gmail status panel — must use `pixora_secret_read()`. A plain
  JSON read sees the `_pixora_enc` envelope, finds no token fields, and falsely
  reports "Gmail is not connected" while sync is healthy.

---

## 10. Dashboard UI specification

Login page: dark navy gradient, centred card (~410 px), "PIXORA · PRIVATE"
eyebrow, "Email Pixel Dashboard" heading, one private-login-key field,
"Unlock dashboard" button, premium CSS applied.

Dashboard (server-rendered, small inline clipboard JS only; no framework):
- Header: brand, "Email activity overview", timezone note (live: PKT —
  set to owner's timezone; server PHP timezone may be UTC, display conversion
  must be explicit), logout.
- Gmail connection / sent-time verification status panel (connected account,
  last sync, health, link to `gmail.php`).
- "How tracking works" explainer (three steps).
- **Six stat cards**, each with tooltip + caption:
  1. All image requests/loads
  2. After-send activity
  3. Send time not verified
  4. Before-send activity
  5. Automated after-send
  6. Marked as mine
- **Three tabs** with counts:
  - **Tracked emails:** create-pixel form, date + search filters, per-pixel
    expandable groups, status badges, pixel URL + copy button, Gmail
    verification / manual recovery actions, safety/delete controls, recent
    activity per pixel.
  - **Activity timeline:** status chips; search / pixel / kind / country /
    area / date filters; activity rows with location intelligence;
    mark-as-mine and delete controls; paging.
  - **IP locations:** four insight cards, top countries, top city/network
    locations, share percentages, caveats about proxy IPs.
- No charts/canvas/sparklines/export in the current version.
- Responsive: mobile/tablet-first breakpoints for cards, steps, activity
  rows, tabs, insight grids; viewport meta; ≥44 px targets; focus-visible
  rings; reduced-motion support (via `dashboard.css`).
- Classification honesty: Gmail image-proxy opens, automated scanners, and
  prefetching mean "opens" are directional, not proof a human read the mail.
  Keep the automated/before-send/mine buckets visible — do not collapse them
  into a single vanity number.

### 10.1 Pending feature request (2026-12-18) — NOT yet implemented

Owner requested a **Google Ads / GA-style date preset picker** replacing the
existing date filter buttons ("remove the rest of buttons"). Implement on the
new install only with owner confirmation of scope (date buttons only;
search/status filters stay). Specification:

- Presets: Custom, Today, Yesterday, This week (Mon–Today),
  Last 7 days, Last week (Mon–Sun), Last 14 days, This month,
  Last 30 days, Last month, All time.
  (Optional GA extras if owner wants: "N days up to today / up to yesterday",
  Compare toggle — default: omit Compare.)
- Custom reveals Start date / End date inputs (`dd/mm/yyyy` display,
  ISO internally), applied on confirm.
- Applies consistently to Emails and Activity tabs (and stat cards if the
  owner confirms cards should follow the selected range).
- Dates computed in the **owner's display timezone**, week starting Monday.
- Selected preset persists in the URL/query so refresh/share keeps the range.
- Remove the old standalone date buttons once the picker is live; keep
  search, status, pixel, kind, country/area filters untouched.
- Acceptance: Yesterday shows exactly yesterday's activity in owner timezone;
  each preset's range label matches the dates actually queried; Custom with
  start > end is rejected with a clear message.

---

## 11. Web exposure hardening

- `.htaccess` deny list + direct-access guards in every library file
  (guard pattern: if the file is the directly requested script, return 403).
- Cron entry files CLI-only **and** denied over web.
- `/px/` → 403; private data filenames under `/px/` → 404 (they do not exist
  there); config/lib/helper URLs → 403.
- HTTPS forced; `www` should redirect to apex (live install served login on
  both — fix on new installs to avoid cache/session confusion).
- CSP on dashboard/Gmail pages: restrictive default, `style-src 'self'`
  (plus inline if the source requires it), no external fonts/images/scripts.
- `nosniff`, `no-referrer` (or stricter), frame protection as source allows.
- No diagnostic scripts left behind (live install once had a web-accessible
  `cron-path-check.php` leaking paths + a hardcoded key — deleted; never
  recreate anything like it). No `.htaccess` backups in web root.
- WordPress (if coexisting in `public_html`): keep updated, security
  auto-updates on; a WP compromise is a same-filesystem compromise of `px/`.

---

## 12. Cron setup

Exact cadences from the live install:

```cron
# Gmail sync — every 5 minutes
*/5 * * * *  <PHP_BIN> <ACCOUNT_HOME>/public_html/px/gmail-cron.php
# Sync-health watchdog — every 10 minutes
*/10 * * * * <PHP_BIN> <ACCOUNT_HOME>/public_html/px/gmail-alert-cron.php
# OPTIONAL geo enrichment — only if owner enables it (inactive on live install)
# <CADENCE>  <PHP_BIN> <ACCOUNT_HOME>/public_html/px/geo-cron.php
```

- `<PHP_BIN>`: host's PHP CLI path, e.g. `/usr/bin/php` or a versioned
  `php8.3` binary — confirm with `which php` / host docs; cron PHP version
  must match the web PHP major version.
- Cron user must be able to read/write `<PRIVATE_DIR>` (same account user).
- Expected sync output (JSON): `status:"ok"`, `new_messages`,
  `matched_pixels`, `last_success`, `last_error:""`, health `healthy`.
- Do not schedule dashboard-affecting maintenance during the owner's mail
  send windows; sync/pixel logging must stay up while mail is going out.

---

## 13. Step-by-step installation (for the installing AI)

Work in this order. Verify each step before the next. Back up before any
edit on an existing site; on a fresh server, snapshot after install.

1. **Prerequisites:** domain with HTTPS forced, PHP 8.3, `.htaccess` support,
   cron access, Google account for Gmail + Google Cloud project, source ZIP.
   Confirm send windows to avoid.
2. **Read the source.** Every file in the ZIP. Note config keys, redirect URI,
   deny list, CSP, and any host-specific paths. Flag mismatches vs this guide.
3. **Create directories:**
   - `public_html/px/` (web root)
   - `<PRIVATE_DIR>/` outside web root, `chmod 700`, plus `backups/` inside.
4. **Place code files** from the ZIP into `public_html/px/` by **uploading
   whole files** (see §15 editor pitfall). Set normal code permissions.
5. **Configure `config.php`** from template: private-dir path, base URL
   `https://<DOMAIN>/px/`, display timezone, and the bcrypt hash of a fresh
   `<LOGIN_KEY>` (generate per §7; hand plaintext to owner securely).
6. **Verify `.htaccess`** deny list covers every lib/config/cron/helper file;
   add deny-all `.htaccess` in `<PRIVATE_DIR>`.
7. **First load:** open `https://<DOMAIN>/px/stats.php` — login page renders
   with premium CSS (proves CSP `style-src 'self'` + CSS link). Log in with
   `<LOGIN_KEY>`; confirm dashboard loads, empty-state counts are zero.
8. **Secret key:** confirm `secret.key` was auto-created in `<PRIVATE_DIR>`
   with mode `600` (or create via first secret write). Do not print it.
9. **Google Cloud OAuth client** per §9; enter client ID/secret in
   `gmail.php`; connect the owner's Gmail (read-only scope); confirm status
   panel shows connected.
10. **Verify encryption:** `gmail_auth.json` / `gmail_client.json` contain
    `_pixora_enc` envelopes, mode `600`, and contain **no** plaintext
    `refresh_token` / `client_secret` field names.
11. **Install crons** per §12. Wait for first runs; confirm sync output
    `status ok`, health `healthy`, `last_success` advancing every 5 minutes;
    alert cron healthy every 10 minutes.
12. **Pixel template:** give the owner the exact embed snippet:
    `<img src="https://<DOMAIN>/px/t.php?id=<UNIQUE_PIXEL_ID>" width="1" height="1" alt="" style="display:none">`
    with ID convention `<slug>-01` / `<slug>-fu-01`, unique per email.
13. **End-to-end test** (§16) with a test pixel and a test email to the
    owner's own address — never a prospect ID, never open a sent outreach
    mail in Gmail UI.
14. **Hardening pass** (§14 checklist): log_errors on, display_errors off,
    SSH/FTP review, www→apex redirect, WP updates, backups.
15. **Handover:** owner login key stored in their password manager, cron list,
    file inventory, backup locations, recovery notes (§17), and the
    unverified-items list (§19) explicitly acknowledged.

---

## 14. Security checklist (new install)

- [ ] `<PRIVATE_DIR>` outside web root, `700`; secrets `600`
- [ ] Login key bcrypt-hashed; plaintext only with owner
- [ ] Session cookie flags set **in code**: Secure, HttpOnly, SameSite, `/px/` path; strict mode; regeneration on login
- [ ] CSRF on all state-changing POSTs
- [ ] Session + per-IP lockout both active (5 fails / 900 s)
- [ ] Gmail scope read-only; OAuth state + profile checks on
- [ ] Token/client files encrypted (`_pixora_enc`), no plaintext fields
- [ ] All secret reads via `pixora_secret_read()` (grep the codebase)
- [ ] No `pixora_read_json(pixora_path(...))` double-path calls (grep)
- [ ] `.htaccess` deny list complete; guards return 403; `/px/` 403; private filenames 404
- [ ] CSP restrictive + `style-src 'self'`; `nosniff`; `no-referrer`
- [ ] `display_errors` off, `log_errors` on (private log)
- [ ] HTTPS forced; www → apex redirect; valid cert
- [ ] SSH: key-only if used, **remove temporary audit keys**, disable password auth; FTP (port 21) disabled if unused
- [ ] WordPress/core/plugins updated if coexisting; security auto-updates on
- [ ] No diagnostic/migration scripts left web-accessible; no `.htaccess` backups in web root
- [ ] Encrypted off-account backup incl. `px/` + `secret.key` (stored separately from token files)
- [ ] `opens.log` retention/rotation agreed (personal data)

Known live-install findings to **not** repeat: PHP `log_errors` off;
SSH password auth + lingering temporary audit key (2026-10-10); plain FTP
available; WordPress updates pending; www serving login; weak server-level
PHP session defaults; same-account-only backups; CSS comment charset
mojibake (cosmetic); `.mini` buttons 38 px (below 44 px guideline);
placeholder text contrast weakest in sheet.

---

## 15. Hostinger (and similar panel) editor pitfall — critical

- **Hostinger File Manager Find & Replace in regex mode strips `$` signs**
  from replacement text. This caused a dashboard 500 (`$_SERVER` → `_SERVER`
  in `geo-lib.php`) and a silent pixel-logging outage (`$pixelId` → `pixelId`
  in `t.php`, swallowed by try/catch, GIF still returned) on 2026-12-10.
- **Never use Find & Replace to edit PHP on this host.** Direct typing
  preserves `$`, but editor auto-pairing can eat quotes — **re-open and
  verify every save**, and syntax-check (`php -l`) where possible.
- Preferred route for any real change: prepare whole files offline,
  syntax-check/test locally, back up originals on-server (dated, in
  `<PRIVATE_DIR>/backups/`), upload whole files, verify live, keep rollback.
- `stats.php` is ~67 KiB — do not casually edit it in a web file manager.
- File Manager itself may be unreachable for periods while the rest of
  hPanel works; plan maintenance accordingly, use owner-opened tab handover
  or wait — do not improvise SSH/FTP access the owner has not authorised.
- After CSS/HTML changes: bump `dashboard.css?v=`, purge CDN/host cache,
  hard-refresh, confirm apex (not www) before declaring "it looks the same".

---

## 16. Acceptance tests (all must pass)

| # | Test | Expected |
|---|---|---|
| 1 | Open `https://<DOMAIN>/px/stats.php` logged out | Login page, premium styling, no errors |
| 2 | Wrong login key ×5 from one IP | Lockout engages; correct key also blocked until 900 s or guard reset |
| 3 | Correct login key | Dashboard loads; session cookie Secure/HttpOnly/SameSite, path `/px/` |
| 4 | `https://<DOMAIN>/px/gmail.php` logged out | Redirect to login |
| 5 | `https://<DOMAIN>/px/` | 403 |
| 6 | Direct GET each lib/config/cron/helper file | 403 for every one |
| 7 | `https://<DOMAIN>/px/pixels.json`, `/px/opens.log` | 404 (not web-readable) |
| 8 | Bare `https://<DOMAIN>/px/t.php` | 1×1 GIF, HTTP 200 |
| 9 | Create test pixel in dashboard; fetch its URL once (test ID only) | GIF returned; one new `opens.log` line; dashboard activity shows it |
| 10 | Fetch unknown valid-format ID | GIF returned; **no** new registered pixel auto-created |
| 11 | Send test email with test pixel from connected Gmail to owner | Within ~5–10 min sync registers pixel + verified send time |
| 12 | Open that test email (owner's own inbox copy) | Open logged and classified after-send |
| 13 | Cron outputs | Sync `status ok`, health `healthy`, advancing every 5 min; alert healthy every 10 min |
| 14 | Secret files on disk | `_pixora_enc` envelopes, `600`, no plaintext token/secret fields |
| 15 | `<PRIVATE_DIR>` permissions | `700`; not URL-reachable |
| 16 | HTTP (not HTTPS) URL | Redirects to HTTPS; www redirects to apex |
| 17 | Dashboard tabs/filters/search/copy-URL/mark-mine/delete | All work; CSRF-less POST rejected |
| 18 | Mobile viewport | No horizontal scroll; ≥44 px targets; inputs don't zoom iOS |
| 19 | Reduced-motion OS setting | Animations suppressed |
| 20 | Gmail status panel after connect | Shows connected (not false "not connected") |

Do not use prospect pixel IDs or open sent outreach mail for any test.

---

## 17. Backups, rollback, recovery

- **Before every edit:** dated backup of each touched file into
  `<PRIVATE_DIR>/backups/` (e.g. `stats.php.2026-12-14.bak`); verify the
  backup exists and is non-empty before changing anything.
- Host automated daily backups are a floor, not a strategy: they are
  same-account. Keep an **encrypted off-account copy** of `px/` code +
  config template + `secret.key` (key stored separately from token files).
- **Never back up plaintext tokens.** Encrypted envelopes only.
- Rollback caution: do not roll Gmail code back to plaintext readers while
  token files are encrypted — old code cannot read the envelope and sync
  will fail. Roll back code + data as a matched set, or reconnect Gmail.
- **`secret.key` lost:** tokens unreadable → dashboard shows Gmail
  disconnected → reconnect Gmail via `gmail.php` (fresh OAuth). History in
  `pixels.json`/`opens.log` unaffected. Then back up the new key properly.
- **Gmail token revoked/expired:** sync health degrades, watchdog alerts →
  reconnect Gmail; verify sync advancing and matched counts resume.
- **`pixels.json` corrupt:** stop cron edits, restore latest good copy from
  backups, let sync re-register recent Sent pixels; expect some metadata
  loss for the gap. (Write path is locked in-place, not atomic-rename —
  another reason for frequent backups.)
- **Login key lost:** generate new key + bcrypt hash, replace hash in
  `config.php` via file access, verify login, hand key to owner securely.
  Locked out by guard: wait 900 s or remove the hashed-IP record from
  `login_attempts.json` via file access (owner-authorised only).

---

## 18. Troubleshooting

| Symptom | Likely cause | Check / fix |
|---|---|---|
| Dashboard 500 | PHP parse error, often editor-stripped `$` or eaten quote | Private PHP error log; `php -l` changed files; restore dated backup; re-apply by whole-file upload |
| Pixel returns GIF but nothing logs | Error swallowed in `t.php` (e.g. `$` stripped), private dir not writable, wrong private path in config | Test-pixel fetch + watch `opens.log`; check dir `700`/ownership; read `t.php` source |
| "Pixels not firing" minutes after send | Normal: sync runs every 5 min; opens depend on recipient/proxy | Check cron output `matched_pixels` rising; wait; hard-refresh dashboard after a sync boundary |
| Registered count not rising despite sync matching | Stale dashboard tab/cache, www vs apex, display/query bug | Hard-refresh on apex; compare cron matched count vs dashboard; inspect `stats.php` |
| False "Gmail is not connected", sync healthy | `stats.php` reading secret files with plain JSON instead of `pixora_secret_read()` | Grep and fix all secret readers |
| Sync stale / last_error non-empty | Token revoked/expired, key lost, double-path read bug, cron PHP path wrong | `gmail_sync.json`, cron output; reconnect Gmail; grep `pixora_read_json(pixora_path(` |
| Premium CSS not showing | CSP missing `style-src 'self'`, link missing in dashboard head, cache/CDN, www vs apex, inline styles winning | View source for `dashboard.css?v=` in login + dashboard + gmail heads; bump `?v=`; purge cache; hard-refresh apex |
| Login always fails | Wrong hash in config, guard lockout, cookie path/Secure mismatch behind proxy | Regenerate hash; check `login_attempts.json`; verify cookie flags vs HTTPS setup |
| File Manager unreachable | Host panel service issue (observed multi-day) | Other hPanel sections may work; owner opens File Manager in own Chrome / hands over tab; retry later; do not improvise unauthorised SSH/FTP |
| Opens look inflated / instant | Gmail proxy prefetch, security scanners, operator opening sent mail | Use automated/before-send/mine buckets; never open sent mail in Gmail UI |
| Geo/locations empty | Geo cron inactive or `ipwho.is` unreachable | Expected if geo disabled; enable cron only with owner approval |

---

## 19. Explicit unknowns / unverified — do not invent

The following were **not** fully verified in the 15–17 Dec 2026 deep audit
(File Manager unreachable). The installing AI must confirm from source ZIP:

1. Exact internal code/line-level behaviour of `stats.php`, `gmail-lib.php`,
   `lib.php`, `t.php`, `gmail.php`, `geo-lib.php`, `gmail-alert-lib.php`.
2. Exact `.htaccess` deny list and header set as deployed.
3. Exact JSON schemas/field names in `pixels.json`, state files, `opens.log`
   column order beyond timestamp/ID/IP/UA/hash.
4. App-level session cookie flags as coded (server defaults were weak).
5. Exact OAuth redirect URI and scope string as coded in `gmail.php`.
6. Alert delivery channel/mechanism in `gmail-alert-lib.php`.
7. Whether geo enrichment is wired into dashboard reads or cron-only.
8. Data-file permissions beyond the verified `700` private dir and `600`
   secret/guard files; `backups/` permissions.
9. Post-login dashboard CSS link order/specificity as served (login rendering
   verified premium; owner reported panel "looks the same" — cache/apex-www
   suspected, not proven).
10. Any behaviour not exercised by the acceptance tests in §16.

If the source ZIP is unavailable, **stop and ask the owner for it** rather
than reconstructing the tool from this guide alone. This guide is the map;
the ZIP is the territory.

---

## 20. Placeholders index

| Placeholder | Meaning |
|---|---|
| `<DOMAIN>` | Tool domain, e.g. the apex domain serving `/px/` |
| `<ACCOUNT_HOME>` | Hosting account home directory |
| `<PRIVATE_DIR>` | Private data dir outside web root (live name: `pixora-private`) |
| `<LOGIN_KEY>` | Fresh dashboard login key (owner-held, bcrypt hash on server) |
| `<UNIQUE_PIXEL_ID>` | Per-email pixel ID, `<slug>-01` / `<slug>-fu-01` |
| `<PHP_BIN>` | PHP CLI binary path for cron |
| `<VERSION>` | Cache-busting version for `dashboard.css?v=<VERSION>` |

*Guide compiled 2026-12-18 from the live Pixora install record
(audits/fixes 2026-12-10 → 2026-12-17). Contains no secret values.*
