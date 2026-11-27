# Keyword Clash 3D — Living Project Blueprint

**Status:** Live in production — all core phases implemented and verified as of 2026-11-27.  
**Last reviewed:** 2026-11-27 — **Source snapshot:** Local workspace `C:\Users\Haider GA\Desktop\multiplayer-3d-typing-game` (no Git repo yet; live Netlify deploy `6b0969414323b332449c4858`)  
**Live URL:** https://keyword-clash-3d-game.netlify.app/  
**Project goal:** Deliver a responsive, synced, visually engaging 3D multiplayer + AI bot typing game in the browser with automated room lifecycle hygiene.  
**Target audience and platform:** Desktop & mobile web players competing with friends via invite code/passkey or practicing solo against WPM bots.  
**Success criteria:** Zero 404s, tight multi-client timer/scene sync across 15-spell rounds, automated stale-lobby pruning, passing `typecheck`/`lint`/`build`, and HTTP 200 live production verification.  
**Current phase:** Production Maintenance — **Next action:** Connect dedicated source Git repository if continuous Git CI/CD is desired.

## Visual roadmap
```mermaid
flowchart TD
    A["Fix Live 404 & Verify DB Hosting"] --> B["Rebuild Multiplayer Sync & Rules"]
    B --> C["Upgrade 3D Worlds, Dances & Overhead Stickers"]
    C --> D["Replace Local Mode with Tabbed Vs-Bots WPM"]
    D --> E["Ship Audit Features: Leaderboard, Analytics, Strict Mode"]
    E --> F["Add Inactivity Timers & 5-Min Cron Auto-Clean"]
    F --> G["Upgrade Next.js 16.4.6 & Verify Production"]
    G --> H{"Meets live acceptance checks?"}
    H -- Yes --> I["Live at keyword-clash-3d-game.netlify.app"]
    I --> J["Next: Optional Dedicated Source Git Repo & E2E Tests"]
```

## Phase and dependency tracker

| Phase | Deliverable and acceptance evidence | Depends on | State | Evidence / issues |
|---|---|---|---|---|
| Hosting & DB Repair | Fixed live 404 on Netlify & verified Postgres migrations | None | Verified complete | Live URL returning HTTP 200 |
| Multiplayer Sync & Rules | 15 spells/round, 15s sync timer, Squad Leader start/cancel/kick, left standings | Hosting & DB Repair | Verified complete | Live multi-player API & browser QA verified |
| 3D Worlds & Social Reactions | 18 rotating 3D arenas, 6 winning dances, overhead Noto animated stickers, 260+ quotes | Multiplayer Sync | Verified complete | Rendered cleanly in Three.js & UI |
| Competitive Mode Expansion | Tabbed Online vs Bots (WPM), Global Leaderboard, Analytics, Block/Strict typing | 3D Worlds | Verified complete | `typecheck`, `lint`, `build`, and live endpoints verified |
| Room Lifecycle Auto-Clean | `last_seen` migration `20261127140000_room_cleanup`, `90s/2m/5m/10m` rules, `*/5 * * * *` cron, UI countdowns | Multiplayer Sync | Verified complete | Deploy `6b093b8942e2de4074c1a4ae` + live API expiry & `keepAlive` verified |
| Security Upgrade & Smoke Test | Upgraded Next.js `16.4.2 -> 16.4.6` + `experimental.agentUpgrade: "security"` | Room Lifecycle Auto-Clean | Verified complete | Deploy `6b0969414323b332449c4858`, `GET /` & `GET /api/rooms` HTTP 200 |

## Current decisions and constraints
- Active choices live in [DECISIONS.md](DECISIONS.md).
- Keep application source separate from `Ai-dev-vault`; vault stores handoff docs, blueprint, and distilled reusable patterns only.

## Biggest risks and open questions
- Application code is currently stored locally without `.git`; initializing a dedicated source Git repo is recommended for rollback safety beyond Netlify deploy snapshots.
- No automated CI Playwright harness yet; end-to-end verification currently relies on `tsc`, `eslint`, `next build`, and live API/browser smoke tests.

## Last verified checkpoint
- **2026-11-27:** Upgraded to Next.js `16.4.6`, passed `npm run typecheck`, `npm run lint`, and `npm run build`, deployed `6b0969414323b332449c4858` to https://keyword-clash-3d-game.netlify.app/, confirmed `GET /` and `GET /api/rooms` return HTTP `200`.

## Next action
- Confirm whether to initialize a dedicated GitHub repo for `multiplayer-3d-typing-game` or move on to new gameplay features.
