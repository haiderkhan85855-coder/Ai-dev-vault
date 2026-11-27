# Client Command Studio — Master Handoff

**Verified as of:** 2026-11-27 (`tsc --noEmit`, `npm test` 3/3 passed, `vite build` 1.11s, live browser check at `http://localhost:5173`)
**Local project path:** `C:\Users\Haider GA\.gemini\antigravity\scratch\client-command-studio` (not yet initialized as a separate Git repo)

## Vision & Scope
Private, single-owner (**Haider**) client operations & Google Ads command studio built with React 19, Vite 8, Tailwind CSS v4, Netlify Functions, and Netlify Blobs.

## Architecture Overview
- **Stage 1 — Login & Profile Arc (`LoginStage.tsx`, `CardArcCarousel.tsx`, `ProfileTiltCard.tsx`):**
  - Persistent 3D/Isometric `BackgroundCubesGrid` (Aceternity UI) with top-right `LiquidSwitch` (`Bodyhc/light-lion-39`).
  - Physics-driven arc carousel of team profiles (`Haider` unlocked; team cards marked `SOON`).
  - Motion Primitives `Cursor` (`More +` pill on center card hover), `Tilt` (`rotationFactor={8}`), and `MorphingDialog` (`layoutId` shared-element transition into `"Welcome back, Haider"` + Studio Password/PIN unlock over the persistent 3D cubes background).
- **Stage 2 — Entrance & Dashboard (`EntranceAnimation.tsx`, `HaiderDashboard.tsx`):**
  - Sticky header (`Today's Tasks`, `Settings`, `Lock`), sticky client sidebar (search, `Live`/`Pause`/`All` filter, `+ New Account`), and 6 workspace cards (`Campaigns & Budgets`, `Landing Pages & GMB`, `Account Access (Gmails)`, `Widget Credentials`, `Change Screenshots`, `Notes & Tasks`).
- **Backend (`netlify/functions/` + `src/lib/`):**
  - HMAC-signed session cookies (`auth-login`, `auth-logout`), Netlify Blobs persistence (`accounts`, `settings`, `screenshots`), and Node test suite (`tests/*.test.ts`).

## Working / Tested
- `npx.cmd tsc --noEmit` — passes.
- `npm.cmd test` — 3/3 unit tests pass (`workspace seed`, `createAccountRecord & mergeAccountUpdate`, `HMAC session token`).
- `npm.cmd run build` — `vite build` succeeds cleanly.
- Live dev server (`http://localhost:5173`) — `Dela Gothic One` + `Manrope` typography, `LiquidSwitch`, `Cursor`, `Tilt`, and `MorphingDialog` expand/close all verified in browser.

## Decided But Not Implemented
- **Dashboard internal layout redesign:** 4 WordPress-inspired arrangement options have been audited and mocked up; awaiting owner's selection (`Option 1`–`4`) before refactoring `HaiderDashboard.tsx`.

## Open Questions / Risks
- Local project directory is not yet a Git repository or deployed to a Netlify site.

## Exact Next Step
1. Owner selects one of the 4 WordPress-inspired dashboard layouts (`wp-admin Metaboxes`, `Gutenberg 3-Pane Inspector`, `CPT Sub-Tabs`, or `FSE Bento Grid + Quick-Copy Bar`) to implement in `HaiderDashboard.tsx`.