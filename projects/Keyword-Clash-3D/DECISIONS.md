# Keyword Clash 3D — Approved Decisions

**Last verified:** 2026-11-27  
**Live URL:** https://keyword-clash-3d-game.netlify.app/  
**Principle:** Latest confirmed owner decision wins. Obsolete versions are omitted from active tables (preserved in Git history).

---

## Active Decisions

| ID | Date | Decision | Rationale | Status |
|---|---|---|---|---|
| **KC-DEC-001** | 2026-11-27 | **PostgreSQL + Netlify Serverless Rooms** | Use `@netlify/database` PostgreSQL migrations (`rooms`, `room_players`, `spell_submissions`, `round_submissions`, `leaderboard_entries`) with `700ms` client polling and server clock-offset sync so online friends share authoritative match state. | **Implemented & Live** |
| **KC-DEC-002** | 2026-11-27 | **15 Spells/Round & 15s Server-Enforced Spell Timer** | Each round runs 15 sequential spells with a strict 15-second limit per spell enforced on both client and server (`GET /api/rooms/[id]` auto-advances when elapsed). | **Implemented & Live** |
| **KC-DEC-003** | 2026-11-27 | **Squad Leader Authority & Match Exit Controls** | Only Squad Leader (`host_id`) can start, advance rounds, kick players, cancel/restart mid-round, or close the arena (`deleteRoom`). All players have Back/Exit controls and left-side live standings. | **Implemented & Live** |
| **KC-DEC-004** | 2026-11-27 | **Auto-Rotating 3D Worlds & Winning Dances** | Remove manual background picking; automatically switch distinct procedural Three.js worlds (`src/lib/scenes.ts`) per spell/round. Winners perform multi-variant 3D victory dances; idle/losing players play distinct animations. | **Implemented & Live** |
| **KC-DEC-005** | 2026-11-27 | **Overhead Animated Noto Emoji Stickers + Quotes** | Render live Google Noto animated emoji stickers above 3D character heads (`LivingEmoji.tsx`), keep the emoji trigger button static until opened, and display 260+ performance-tiered quotes after spells. | **Implemented & Live** |
| **KC-DEC-006** | 2026-11-27 | **Tabbed Mode: Online Rooms vs Vs Bots (Custom WPM)** | Replace the separate local setup with a clean tabbed interface pairing Online Rooms with a configurable WPM Bot mode (`BotsArena.tsx`). | **Implemented & Live** |
| **KC-DEC-007** | 2026-11-27 | **Competitive Audit Upgrades** | Add Global Leaderboard (`/api/leaderboard`), Post-Match WPM/Accuracy Analytics (`MatchAnalyticsCard.tsx`), and toggleable Arcade Block vs Strict Typing mode. | **Implemented & Live** |
| **KC-DEC-008** | 2026-11-27 | **Timer + Inactivity Auto-Clean & Scheduled Cron** | Auto-remove inactive players (`90s` `last_seen`), finished rooms (`2m`), idle lobbies (`5m`), and abandoned matches (`10m`); sweep via `netlify/functions/auto-clean-rooms.mts` every 5 minutes and show live countdown timers in UI. | **Implemented & Live** |
| **KC-DEC-009** | 2026-11-27 | **Next.js 16.4.6 Security Baseline** | Upgrade Next.js & `eslint-config-next` from `16.4.2` to `16.4.6` and enable `experimental.agentUpgrade: "security"` in `next.config.ts`. | **Implemented & Live** |

| **KC-DEC-010** | 2026-11-27 | **Token Auth, Anti-Cheat Proofs & HTTP Hardening** | Issue server-generated `authToken` per joined player (`x-player-token`), gate passkey-room reads & all room actions, compute server-bounded spell WPM/times, require single-use DB match proofs for `/api/leaderboard`, add Postgres IP rate limiting, disable browser source maps, strip production `console.log`, and enforce CSP/X-Frame-Options headers. | **Implemented & Live** |
