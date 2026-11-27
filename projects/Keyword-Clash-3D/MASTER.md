# Keyword Clash 3D — Master Project Document

**Live URL:** https://keyword-clash-3d-game.netlify.app/  
**Verified as of:** 2026-11-27 (Production deploy `6b0969414323b332449c4858`, Next.js `16.4.6`, local `typecheck`/`lint`/`build` passed, live HTTP endpoints verified)  
**Owner:** Haider GA  
**Status:** Live & Verified in Production

---

## 1. Project Vision & Gameplay
A fast-paced, competitive 3D typing duel in the browser where players race through synchronized 15-spell rounds (15s per spell) across dynamically rotating procedural Three.js worlds, backed by live standings, animated overhead emoji stickers, performance quotes, global high-score tracking, and AI bot opponents.

## 2. Core Architecture
- **Frontend & 3D Renderer:** Next.js App Router (`16.4.6`), React `19.2.6`, Three.js `^0.187.0` ([Game3D.tsx](C:\Users\Haider GA\Desktop\multiplayer-3d-typing-game\src\components\Game3D.tsx)), Tailwind CSS v4.
- **Play Modes (Tabbed UI):**
  - **Online Rooms (`OnlineArena.tsx`):** PostgreSQL-backed synchronized lobbies, Squad Leader controls, 700ms room polling with server clock-offset sync, custom/hard word packs, overhead animated Noto emoji stickers, and live inactivity countdowns.
  - **Vs Bots (`BotsArena.tsx`):** Offline/solo competition against configurable target-WPM bots with matching 15-spell rounds, analytics, and global leaderboard submission.
- **API Auth, Anti-Cheat & Security (`src/lib/security.ts`, `next.config.ts`, `netlify.toml`):**
  - Per-player secret `authToken` (`room_players.auth_token` via `x-player-token` + `timingSafeEqual`) protects actions, passkey-room state, and rejoins; server-clamped spell WPM/timing; single-use leaderboard session proofs (`leaderboard_sessions`); Postgres rate limits (`rate_limits`); disabled source maps, stripped `console.log`, and strict CSP/security headers.
- **Database & API Routes (`@netlify/database` PostgreSQL):**
  - `GET/POST/DELETE /api/rooms`: Matchmaking directory, arena creation, manual/auto pruning.
  - `GET /api/rooms/[id]`: Room state sync, `playerId` heartbeat refresh, server-enforced 15s spell auto-advance, stale cleanup.
  - `POST /api/rooms/[id]/join` & `/action`: Squad joins, reactions, `start`, `submitSpell`, `nextRound`, `playAgain`, `kick`, `keepAlive`, `deleteRoom`, `leave`.
  - `GET/POST /api/leaderboard`: Persistent Global Leaderboard entries.
- **Automated Lifecycle & Cron (`src/lib/roomCleanup.ts` + `netlify/functions/auto-clean-rooms.mts`):**
  - Prunes inactive players after `90s`, concluded arenas after `2m`, idle staging lobbies after `5m`, and abandoned matches after `10m`, plus a `*/5 * * * *` Netlify Scheduled Function background sweep.

## 3. Living Handoff Status
- **Working / tested:**
  - Live production deployment at https://keyword-clash-3d-game.netlify.app/ (`GET /` and `GET /api/rooms` returning HTTP `200`).
  - Synchronized online multiplayer rooms, Squad Leader controls, 15 spells/round, 15s countdown timer, rotating Three.js scenes, 6 winning dances, overhead Noto animated emoji reactions, 260+ performance quotes, Vs Bots custom-WPM mode, Post-Match Analytics, Arcade Block vs Strict mode, Global Leaderboard, inactivity auto-clean + `*/5 * * * *` scheduled cron, and Next.js `16.4.6` security upgrade.
- **Decided but not implemented:**
  - Initializing a dedicated GitHub source repository for the `multiplayer-3d-typing-game` application code (currently deployed via Netlify CLI/MCP upload from local disk).
- **Open questions / risks:**
  - Local project folder (`C:\Users\Haider GA\Desktop\multiplayer-3d-typing-game`) has no `.git` repo yet, so source history only exists on local disk + Netlify deploy snapshots until a dedicated source repo is created.
  - Cleanup uses PostgreSQL timestamps and `*/5 * * * *` cron; client poll frequency throttles in background tabs, tuned around the `90s` player heartbeat window.
- **Exact next step:**
  - Decide whether to create and link a dedicated GitHub repository for `multiplayer-3d-typing-game` and connect continuous Netlify Git deployments, or proceed directly with next gameplay features (e.g., tournament brackets / custom sound packs).
