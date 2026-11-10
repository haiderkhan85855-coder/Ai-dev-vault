# Chromix — Roadmap and Immediate Next Steps

**Planning notes only. Current implementation and tests must be verified against the Godot project.**

## Immediate next task
1. Improve **liquid appearance only** in Godot: rounded top surface/meniscus, subtle reflections, visually smooth pouring and clipping inside the new glass, maintaining discrete puzzle layers and the current rules/UI.
2. Check visual result in all five levels, invalid/partial pours and wins, then rerun the existing verifier. Independently inspect source when accessible.

## Planned work
- Confirm deterministic level catalog generation and exhaustive/appropriate solver verification across all shipped levels.
- Confirm consistent level mapping across installations and offline play.
- Premium glass rendering is developer-reported corrected; implement premium 2D liquid styling and pouring next. Keep fluid physics out of scope unless evidence warrants it.
- After core gameplay visual polish, create essential menu, level selection, pause/restart, settings, win/progression screens; validate saving and mobile UX.
- Validate game UX, progression, test coverage and performance.
- Add optional rewarded-ad assistance only after core gameplay remains playable without it.
- Prepare mobile build and release checks when the user approves.

## Milestone log
- **2026-11-10 boundary correction (developer-reported, not independently inspected):** In `scripts/tube_view.gd`, only `CAVITY_BOTTOM` changed `1192.0` → `1254.0` and `CAVITY_CURVE_HEIGHT` changed `160.0` → `173.0`. Developer reports water now follows inner rounded glass bottom with no leaks; gameplay scene exit `0`, all five level tests `3, 7, 10, 11, 14`, no script/compile/asset path errors, ANGLE Compatibility renderer successful, preexisting Windows certificate-store warning only.
- **2026-11-10 (developer report; not independently inspected):** Only `scripts/tube_view.gd` changed to display new 887×1774 premium glass PNG with corrected crop, full rim/walls/highlights/base, water clipped into rounded-bottom cavity behind transparent glass. Compatibility renderer scene reported successful; no script errors; five level tests passed with minima **3, 7, 10, 11, 14**; existing Windows certificate-store warning only. Glass alignment reported resolved; premium water rendering remains next.
- **2026-11-10 (owner confirmation):** All five manual gameplay checks reported working: tube selection, valid pouring, blocked invalid pours, partial pouring, and win detection. No independent screen observation or source access in this chat.
- **2026-11-10 (developer report; not independently re-run):** Shared `scripts/puzzle_rules.gd` added; `scripts/gameplay.gd`, `scripts/level_catalog.gd`, and `tests/verify_levels.gd` refactored to use common rules. Reported verifier and scene-load exits `0`; edge-case tests passed; Godot and independent BFS minima matched at **3, 7, 10, 11, 14**. Godot certificate warning was nonfatal; initial independent solver quoting failures were corrected. Full source/test verification remains open; manual interactive gameplay was subsequently reported passing.
- **2026-11-10:** Private reusable knowledge-vault structure initialized. **This milestone concerns documentation, not game implementation.**

Keep “planned,” “implemented,” and “tested” distinct; do not mark tasks done from conversation memory alone.
