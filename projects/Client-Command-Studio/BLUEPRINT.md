# Client Command Studio — Living Project Blueprint

**Status:** Active — Login stage verified; dashboard layout pending owner selection.
**Last reviewed:** 2026-11-27 — **Source snapshot:** Local workspace `C:\Users\Haider GA\.gemini\antigravity\scratch\client-command-studio`
**Project goal:** Fast, single-owner client & Google Ads command studio with cohesive obsidian/cyan motion UI and WordPress-inspired operational clarity.
**Target audience and platform:** Haider (Account Manager) on desktop & mobile web (Vite + Netlify).
**Success criteria:** `tsc --noEmit`, `npm test`, and `vite build` pass; login morph-to-unlock works over live 3D cubes; dashboard surfaces daily credentials/tasks without clutter.
**Current phase:** M4 Dashboard Layout Selection — **Next action:** Owner picks Option 1–4 for `HaiderDashboard.tsx`.

## Visual roadmap
```mermaid
flowchart TD
    A["M1: Core App, Auth & Blobs Backend"] --> B["M2: 3D Cubes Login + Motion Primitives"]
    B --> C["M3: Dashboard Audit & 4 WP Mockups"]
    C --> D{"M4: Select WP Layout (1-4)"}
    D --> E["Refactor HaiderDashboard.tsx"]
    E --> F["Verify tsc, tests, build & browser"]
    F --> G["M5: Git Init & Netlify Deploy"]
```

## Phase and dependency tracker

| Phase | Deliverable and acceptance evidence | Depends on | State | Evidence / issues |
|---|---|---|---|---|
| M1 Core | Auth, Blobs API, 6-card dashboard, 3 tests | None | Verified complete | `npm test` 3/3 pass |
| M2 Login UI | `BackgroundCubesGrid`, `LiquidSwitch`, `Cursor`, `Tilt`, `MorphingDialog` | M1 | Verified complete | Live check `localhost:5173` + `vite build` |
| M3 Audit | `HaiderDashboard.tsx` audit + 4 WP layout mockups | M2 | Verified complete | `dashboard_wp_audit.md` |
| M4 Dashboard | WordPress-inspired dashboard refactor | M3 | Proposed | Awaiting option selection |
| M5 Deploy | Dedicated Git repo + Netlify production deploy | M4 | Proposed | Not started |

## Last verified checkpoint
- **2026-11-27:** `tsc --noEmit`, `npm test` (3/3), `vite build` (1.11s), and browser check at `http://localhost:5173` all passed.

## Related documents
- `MASTER.md`
- `DECISIONS.md`
- `ROADMAP.md`
- `WORKSPACE.md`