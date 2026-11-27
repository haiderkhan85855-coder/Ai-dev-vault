# Keyword Clash 3D — Workspace, Tools & Asset Map

**Last verified:** 2026-11-27 (inspected local `package.json`, directory tree, Netlify site metadata, and live endpoints)  
**Verification status:** Verified against local filesystem and live Netlify production deploy `6b0969414323b332449c4858`.

## Environment and collaboration
| Item | Tool / version | Role in workflow | Status / evidence |
|---|---|---|---|
| Framework | Next.js `16.4.6` (App Router + Turbopack), React `19.2.6` | Full-stack UI + serverless API routes | Verified in `package.json` & `npx next --version` |
| 3D Engine | Three.js `^0.187.0` + `@types/three` | Real-time procedural 3D characters, worlds, animations | Verified in `package.json` |
| Styling & Types | Tailwind CSS `4.1.17`, TypeScript `5.9.3`, ESLint `9.39.4` | UI styling and static checks | Verified via `npm run typecheck` & `npm run lint` |
| Database | `@netlify/database` `^2.0.4` (PostgreSQL) + `drizzle-orm` `0.45.2` | Rooms, players, spell/round submissions, leaderboard | Verified live via migrations & API calls |
| Hosting & Cron | Netlify (`@netlify/plugin-nextjs`) + Netlify Scheduled Functions | Production hosting & 5-min `auto-clean-rooms` cron | Verified live at `https://keyword-clash-3d-game.netlify.app/` |

## Storage and navigation
| Item | Location or URL | Portable alternative | Verification |
|---|---|---|---|
| **Live Production URL** | https://keyword-clash-3d-game.netlify.app/ | Netlify site ID `40ebe4ff-af99-48cc-8682-25804d86e043` | Verified HTTP 200 (`6b0969414323b332449c4858`) |
| Local project root | `C:\Users\Haider GA\Desktop\multiplayer-3d-typing-game` | No Git remote linked yet | Verified on Windows local machine |
| Core UI components | `src/components/{OnlineArena,BotsArena,Game3D,LivingEmoji,GlobalLeaderboard,MatchAnalyticsCard}.tsx` | Relative to app root | Verified on disk |
| Game logic & cleanup | `src/lib/{game,words,scenes,quotes,emojis,sound,rooms,roomEngine,roomCleanup,security}.ts` | Relative to app root | Verified on disk |
| API routes | `src/app/api/{leaderboard,rooms,rooms/[id],rooms/[id]/join,rooms/[id]/action}/route.ts` | Relative to app root | Verified via `next build` & live curl/fetch |
| Scheduled function | `netlify/functions/auto-clean-rooms.mts` | Cron `*/5 * * * *` | Verified in Netlify `function_schedules` |
| DB migrations | `netlify/database/migrations/20261126180000_create_rooms` through `20261127150000_security_hardening` | Auto-applied on Netlify deploy | Verified applied in deploy metadata |

## Key assets & external open-source media
- Procedural 3D geometries/materials & lighting rendered dynamically in `src/components/Game3D.tsx` across 18 distinct scenes defined in `src/lib/scenes.ts`.
- Animated face stickers via Google Noto Animated Emoji CDN integrated cleanly through `src/components/LivingEmoji.tsx` and `src/lib/emojis.ts`.
- Web Audio API procedural sound effects in `src/lib/sound.ts`.

## How to reproduce the workflow
1. Open terminal in `C:\Users\Haider GA\Desktop\multiplayer-3d-typing-game`.
2. Run verification checks:
   - `npm run typecheck`
   - `npm run lint`
   - `npm run build`
3. **Important Netlify upload note:** Remove `.next` before running `npx -y @netlify/mcp@latest` upload deploys so the zip stays small and does not bundle local build cache objects (Netlify rebuilds remotely).
4. After Netlify deploy completes, check migration status and test `GET /` and `GET /api/rooms` on https://keyword-clash-3d-game.netlify.app/.

## Unknowns / verification needed
- Dedicated GitHub source repository URL does not exist yet for the app source itself (only `Ai-dev-vault` documents are synced here).

**Never store API tokens, passwords, private credentials, sensitive client files or unlicensed assets in this document.**
