# Serverless Multiplayer Room Heartbeat & Scheduled Auto-Clean Pattern

**Stack / Versions:** Next.js App Router (`16.4.6`), `@netlify/database` (`^2.0.4`, PostgreSQL), Netlify Scheduled Functions  
**Origin:** Extracted & distilled from [Keyword Clash 3D](../../projects/Keyword-Clash-3D/MASTER.md) (original code, verified in production 2026-11-27).

## Problem It Solves
Serverless hosts (Netlify, Vercel) do not run persistent in-memory WebSocket servers to detect disconnected players or abandoned game lobbies. Without cleanup, dead rooms clog public matchmaking directories indefinitely.

## Verified 3-Layer Pattern
1. **Heartbeat Column Migration:** Add `last_seen TIMESTAMP WITH TIME ZONE DEFAULT NOW()` (indexed) on `room_players`, updated on every client state poll (`GET /api/rooms/[id]?playerId=...`) and write action.
2. **Framework-Agnostic Shared Pruner (`roomCleanup.ts`):** Keep SQL cleanup logic free of Next.js `@/` tsconfig path aliases so both API routes and standalone Netlify Functions import it directly:
   - Delete inactive players past `playerInactiveSeconds` (e.g., `90s`).
   - Atomically reassign `host_id` to the earliest remaining player if a room's host timed out while others stay active.
   - Delete rooms with zero remaining players, concluded matches past `finishedRoomSeconds` (e.g., `120s`), idle lobbies past `lobbyIdleSeconds` (e.g., `300s`), or abandoned matches past `playingIdleSeconds`.
   - Expose server-calculated `expiresAtMs` and `serverNow` so clients render accurate countdown timers with zero clock-skew drift.
3. **Dual Sweep Trigger:**
   - **On-demand:** Call the pruner at the start of `GET /api/rooms` and `GET /api/rooms/[id]`.
   - **Scheduled Cron:** Add a Netlify Scheduled Function (`netlify/functions/auto-clean-rooms.mts` with `export const config = { schedule: "*/5 * * * *" }`) so Postgres clears expired rooms even with zero active traffic.

## Caveats
- Scheduled Functions on Netlify execute only on **published production deploys** (not previews) and have a 30s execution cap.
- If uploading via `@netlify/mcp` zip deploy, ensure large local `.next` build caches are excluded/cleaned so uploads stay small.
