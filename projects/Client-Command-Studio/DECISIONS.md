# Client Command Studio — Confirmed Decisions

> Active confirmed decisions only. Superseded choices are removed from active text and preserved in Git history.

## 2026-11-27 — Visual & UI Architecture
- **Typography (Option 3):** `Dela Gothic One` (weight 400) for `h1, h2, h3, .font-display` headings/names; `Manrope` (400–700) for body/UI; `JetBrains Mono` for telemetry/code.
- **Login Background:** Official Aceternity UI `BackgroundCubesGrid` supporting `perspective` and `isometric` variants; `Peek Cubes` button removed.
- **Background Switch:** Uiverse.io `LiquidSwitch` (`Bodyhc/light-lion-39`, MIT) scoped with `.uiverse-ll-switch` and `1.5px` edge clip on dark `#06080d` bezel.
- **Login Card & Unlock Flow (Motion Primitives):**
  - `Cursor` (`src/components/core/cursor.tsx`) morphs to `More +` pill when hovering the centered `Haider` card.
  - `Tilt` (`src/components/core/tilt.tsx`) wraps the closed `EB27`-style portrait card (`ProfileTiltCard.tsx`).
  - `MorphingDialog` (`layoutId` transition in `LoginStage.tsx`) smoothly fades out flanking cards while keeping `BackgroundCubesGrid` visible, expanding into `"Welcome back, Haider"` with inline Password/PIN unlock.