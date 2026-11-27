# Keyword Clash 3D — Problem & Action Log

**Purpose:** Compact chronological record of implemented milestones, fixes, verification evidence, and lessons learned. Live URL: https://keyword-clash-3d-game.netlify.app/

## Quick index
| ID | Date | Goal / difficulty | Current outcome | Verification | Detail |
|---|---|---|---|---|---|
| P-001 | 2026-11-27 | Resolve live Netlify 404 on initial URL | Solved | Verified HTTP 200 live | [P-001](#p-001--live-404-recovery--initial-sync) |
| P-002 | 2026-11-27 | Multiplayer rules, 15 spells/round, 15s sync timer, Squad Leader & exit controls | Solved | Verified via live multi-player QA & build | [P-002](#p-002--multiplayer-rules-15s-timer--navigation) |
| P-003 | 2026-11-27 | Rotating 3D worlds, 6 dances, overhead Noto stickers, 260+ quotes, Vs Bots WPM tab | Solved | Verified via browser & live build | [P-003](#p-003--visual-overhaul-stickers--vs-bots-wpm) |
| P-004 | 2026-11-27 | Competitive audit upgrades (Leaderboard, Analytics, Block/Strict typing) | Solved | Verified live endpoints & build | [P-004](#p-004--competitive-audit-features) |
| P-005 | 2026-11-27 | Automatic timer/inactivity cleanup + 5-min Netlify cron + UI countdowns | Solved | Verified live API expiry, `keepAlive`, & Netlify cron schedule | [P-005](#p-005--automatic-timer--inactivity-room-cleanup) |
| P-006 | 2026-11-27 | Next.js 16.4.2 -> 16.4.6 security vulnerability upgrade | Solved | Verified `next --version`, `tsc`, `eslint`, `next build`, live 200 | [P-006](#p-006--nextjs-1646-security-upgrade) |
| P-007 | 2026-11-27 | API auth tokens, passkey room gating, anti-cheat proofs, rate limits & CSP | Solved | Verified live 403/404 blocks & deploy `6b0969414323b332449c4858` | [P-007](#p-007--api-auth-anti-cheat--header-hardening) |

---

## P-001 — Live 404 Recovery & Initial Sync
- **Date / area:** 2026-11-27; Netlify deployment & Next.js configuration
- **Goal / symptom:** Visiting https://keyword-clash-3d-game.netlify.app/ returned Page Not Found (404).
- **Result:** Re-deployed built Next.js application cleanly to Netlify site `40ebe4ff-af99-48cc-8682-25804d86e043` with Postgres schema migrations applied.
- **Verification:** Live site loaded cleanly on production URL.

## P-002 — Multiplayer Rules, 15s Timer & Navigation
- **Date / area:** 2026-11-27; `OnlineArena.tsx`, `roomEngine.ts`, `words.ts`, `rooms/[id]` APIs
- **Goal / symptom:** Friends had sync issues; needed Squad Leader-only start/restart/cancel/kick authority, 15 spells per round, synchronized 15s per-spell timer, persistent left standings panel, hard/custom word upgrades, Back/Cancel controls, and removal of on-screen keyboard.
- **Result:** Implemented server-authoritative timing with client clock offset, `roundPhase` sync, and full navigation/exit actions.
- **Verification:** Verified locally and on live Netlify deployment across concurrent players.

## P-003 — Visual Overhaul, Stickers & Vs Bots WPM
- **Date / area:** 2026-11-27; `Game3D.tsx`, `LivingEmoji.tsx`, `BotsArena.tsx`, `scenes.ts`, `quotes.ts`
- **Goal / symptom:** Replace manual background selector with automatic per-spell unique 3D gaming worlds (18 total), move living Google Noto animated emoji stickers above 3D character heads, stop emoji picker button from self-animating before click, add 6 winning dances + losing emotes, add 260+ performance quotes, and replace Local mode with a tabbed Online / Vs Bots (custom WPM) view.
- **Result:** All visual, audio, bot WPM simulation, and reaction features implemented and deployed.
- **Verification:** Verified via live browser QA & production deploy.

## P-004 — Competitive Audit Features
- **Date / area:** 2026-11-27; `GlobalLeaderboard.tsx`, `MatchAnalyticsCard.tsx`, `/api/leaderboard`, typing modes
- **Goal / symptom:** Elevate polish to match top typing arenas.
- **Result:** Added persistent PostgreSQL Global Leaderboard, per-spell WPM/accuracy Match Analytics chart, streak bonuses, and toggleable Arcade Block vs Strict typing mode.
- **Verification:** Migration `20261127130000_global_leaderboard` applied; `tsc`, `eslint`, `next build`, and production deploy succeeded.

## P-005 — Automatic Timer & Inactivity Room Cleanup
- **Date / area:** 2026-11-27; `roomCleanup.ts`, `netlify/functions/auto-clean-rooms.mts`, `OnlineArena.tsx`, API routes
- **Goal / symptom:** Old/stale rooms accumulated in matchmaking list; needed automatic timer + inactivity cleanup rather than manual deletion only.
- **Actions:**
  1. Applied DB migration `20261127140000_room_cleanup` adding `last_seen` + index on `room_players`.
  2. Centralized inactivity policy in `src/lib/roomCleanup.ts`: `90s` player heartbeat expiry, `2m` concluded match cleanup, `5m` idle lobby cleanup, `10m` abandoned match cleanup, plus host promotion if remaining players are active.
  3. Wired `GET /api/rooms`, `DELETE /api/rooms`, `GET /api/rooms/[id]?playerId=...`, `POST /api/rooms/[id]/action` (`keepAlive`, `deleteRoom`), and a Netlify Scheduled Function (`schedule: "*/5 * * * *"`) sharing `roomCleanup.ts` with zero `@/` alias issues.
  4. Added live server-synced countdown badges (`Auto-sweep in Xs`, per-room `Auto-clean M:SS`, lobby `Idle Timer: M:SS`, and `Reset Idle Timer`) plus `visibilitychange` heartbeat wakeups.
- **Lesson / reuse:** Deleting `.next` before zip-uploading via `@netlify/mcp` prevented 85MB upload failures; keeping `roomCleanup.ts` free of Next `@/` path aliases allowed Next API routes and Netlify Functions to share identical SQL pruning logic cleanly. Saved pattern in `shared-resources/code/serverless-room-auto-clean.md`.
- **Verification:** Deploy `6b093b8942e2de4074c1a4ae` verified `function_schedules: [{"cron":"*/5 * * * *","name":"auto-clean-rooms"}]`, live `expiresAtMs` countdown (`300s`), `keepAlive` extension, and `deleteRoom` cleanup.

## P-006 — Next.js 16.4.6 Security Upgrade
- **Date / area:** 2026-11-27; `package.json`, `next.config.ts`
- **Goal / symptom:** `next@16.4.2` build raised a known security vulnerability advisory (`SecurityFatalError`).
- **Actions:** Upgraded `next` and `eslint-config-next` to `16.4.6`, added `experimental: { agentUpgrade: "security" }` in `next.config.ts`, verified clean build, and redeployed.
- **Verification:** `npx next --version` -> `16.4.6`, `npm run typecheck && npm run lint && npm run build` exited `0`, deploy `6b093daf2e926fdcfebdb2f6` live at https://keyword-clash-3d-game.netlify.app/ with `GET /` and `GET /api/rooms` returning HTTP `200`.

## P-007 — API Auth, Anti-Cheat & Header Hardening
- **Date / area:** 2026-11-27; `src/lib/security.ts`, migration `20261127150000_security_hardening`, API routes, `next.config.ts`, `netlify.toml`
- **Goal / symptom:** Prevent player/leader `playerId` spoofing, unauthenticated passkey-room reads, forged leaderboard/WPM submissions, room/leaderboard spam, and leakable build metadata.
- **Actions:** Added per-player secret `authToken` (`x-player-token` + `timingSafeEqual`), private room `403` gating, server-clamped `submitSpell` WPM/duration, single-use `leaderboard_sessions` tokens, Postgres `rate_limits`, `poweredByHeader: false`, disabled source maps, console log removal, and CSP/frame headers.
- **Verification:** Deploy `6b0969414323b332449c4858` applied migration cleanly; live tests verified `403` on spoofed leader `deleteRoom`, spoofed `playerId` rejoin, unauthenticated private-room `GET`, and unverified leaderboard `POST`, `404` on `.js.map`/`/.env`, and `DENY`/`nosniff`/CSP headers.
