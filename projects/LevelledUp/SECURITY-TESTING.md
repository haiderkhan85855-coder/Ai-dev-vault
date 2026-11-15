# LevelledUp — Security and Testing

## Required security controls
- Verify Firebase ID tokens server-side; reject caller-supplied identity, roles, XP and rank.
- Atomic username claims; rate limits; no-store responses for account endpoints.
- XP only from server-validated activity; defend replay, duplicate tabs, stale sessions, forged duration and heartbeat gaps.
- Ranking storage/caches outside public web paths.
- Service-account JSON outside public root and source control; required config fails closed.
- Firestore rule fragments must be emulator-tested. Production replacements must remove overlapping permissive blocks, never merely append.
- Consent/CMP and third-party script review before personalized advertising.

## Truthful validation state
- Public JavaScript syntax and asset/view checks were previously reported locally; rerun in CI on the exact commit.
- PHP was unavailable locally; PHP lint and runtime tests remain unverified in this workspace.
- Earlier Muse testing covered an older package, not proof for current source.
- Firebase rule fragments are not deployed/emulator-verified; live hosting remains untouched.

## Linux CI baseline
```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
php tests/ranking-core-test.php
php tests/ranking-system-test.php
node --check public/assets/gaming/xp-session.js
node --check public/assets/gaming/leaderboard.js
```
Use isolated temp ranking storage. With sync disabled, verify it refuses before contacting Firebase. Never put production credentials in CI.

## 2026-11-15 audit update
Node syntax checks across the public JS tree passed and all 31 statically referenced gaming view assets plus shared shell assets exist. PHP remains unavailable locally, so no PHP test/lint result exists for this revision. The ranking implementation prevents simple replay, sequence-gap and duplicate-tab abuse, but the browser still supplies the `eligible` activity signal; it must not be described as cheat-proof. Full evidence and staging blockers: [AUDIT-2026-11-15.md](AUDIT-2026-11-15.md).