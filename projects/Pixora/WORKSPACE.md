# Pixora — Workspace

- **Live:** serpnexa.com/px/ on Hostinger (PHP 8.3 observed), WordPress alongside in public_html.
- **Code location (server):** `public_html/px/` (15 files). **Private data:** `serpnexa-pixel-private/` outside web root.
- **Access:** Hostinger hPanel (saved login + authenticator 2FA from Haider when asked). No SSH/FTP use authorized for this work. File Manager intermittently unreachable from Buddy's cloud browser (15-17 Dec 2026); loaded again 2026-12-18.
- **Editor rule:** Hostinger Find & Replace strips `$` — direct typing only, re-open and verify every save; prefer whole-file upload with dated backups in private `backups/` first.
- **Local copies (Buddy side):** dashboard.css + secret-lib.php + login-guard.php sources in the SerpNexa dashboard side-chat files; sanitized tool ZIP + install guide delivered to Haider 2026-12-18. No full private-data copy; no secrets stored locally.
- **Crons:** Gmail sync `*/5`, alert `*/10`; geo cron inactive.
- **Verification:** dashboard login load, guards 403, diagnostic/migration 404, sync timestamps advancing, test pixel logs without registering. Never fire a prospect pixel; never open sent mail.
- **Vault:** docs only here; source ZIP held by Haider. README/AGENTS protected, untouched.
