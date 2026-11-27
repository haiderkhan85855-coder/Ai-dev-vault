# Client Command Studio — Workspace, Tools & Asset Map

**Last verified:** 2026-11-27 (verified via `package.json`, `tsc --noEmit`, `npm test`, `vite build`, and live `localhost:5173`)

## Environment and collaboration
| Item | Tool / version | Role in workflow | Status / evidence |
|---|---|---|---|
| Framework | React 19.3.1 + Vite 8.3.8 + TypeScript 5.9.3 | Frontend SPA + dev server | Verified (`package.json`) |
| Styling & Motion | Tailwind CSS 4.3.5, Motion 14.14.0, GSAP 3.15.1, Three.js 0.187.0 | UI, 3D cubes, Tilt/Cursor/MorphingDialog | Verified (`package.json`) |
| Backend / Storage | `@netlify/functions` 6.1.2, `@netlify/blobs` 11.1.11, `@netlify/vite-plugin` 3.0.1 | Serverless API + local/prod blob store | Verified (`package.json`) |
| Icons & Fonts | `lucide-react` 1.81.0; Google Fonts (`Dela Gothic One`, `Manrope`, `JetBrains Mono`) | UI icons + typography | Verified (`index.html`, `src/index.css`) |

## Storage and navigation
| Item | Location or URL | Portable alternative | Verification |
|---|---|---|---|
| Local project root | `C:\Users\Haider GA\.gemini\antigravity\scratch\client-command-studio` | Dedicated repo not yet created | Verified |
| Source repository | Not initialized yet | N/A | Verified (`git status`) |
| Key UI components | `src/components/LoginStage.tsx`, `CardArcCarousel.tsx`, `ProfileTiltCard.tsx`, `HaiderDashboard.tsx` | Repo-relative | Verified |
| Motion primitives | `src/components/core/cursor.tsx`, `src/components/core/tilt.tsx` | Repo-relative | Verified |
| UI widgets | `src/components/ui/background-cubes-grid.tsx`, `src/components/ui/liquid-switch.tsx` | Repo-relative | Verified |
| Unit tests | `tests/*.test.ts` | Repo-relative | Verified (3/3 pass) |

## How to reproduce the workflow
1. Open `C:\Users\Haider GA\.gemini\antigravity\scratch\client-command-studio`.
2. Run dev server: `npm.cmd run dev` (serves at `http://localhost:5173`).
3. Run checks: `npx.cmd tsc --noEmit`, `npm.cmd test`, `npm.cmd run build`.

**Never store API tokens, passwords, private credentials, sensitive client files or unlicensed assets in this document.**