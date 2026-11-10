# Chromix — Roadmap and Immediate Next Steps

**Planning notes only. Current implementation and tests must be verified against the Godot project.**

## Immediate next task
1. With access to the current Godot source, independently inspect the four reported changed files and rerun/inspect the verifier and gameplay-scene load; manual gameplay behavior was checked by the owner and reported passing; independently inspect source/tests when available.
2. Reconcile actual status and choose **one** next targeted task with the owner.

## Planned work
- Confirm deterministic level catalog generation and exhaustive/appropriate solver verification across all shipped levels.
- Confirm consistent level mapping across installations and offline play.
- Integrate and polish original transparent tube visual, pouring, input and animation.
- Validate game UX, progression, test coverage and performance.
- Add optional rewarded-ad assistance only after core gameplay remains playable without it.
- Prepare mobile build and release checks when the user approves.

## Milestone log
- **2026-11-10 (owner confirmation):** All five manual gameplay checks reported working: tube selection, valid pouring, blocked invalid pours, partial pouring, and win detection. No independent screen observation or source access in this chat.
- **2026-11-10 (developer report; not independently re-run):** Shared `scripts/puzzle_rules.gd` added; `scripts/gameplay.gd`, `scripts/level_catalog.gd`, and `tests/verify_levels.gd` refactored to use common rules. Reported verifier and scene-load exits `0`; edge-case tests passed; Godot and independent BFS minima matched at **3, 7, 10, 11, 14**. Godot certificate warning was nonfatal; initial independent solver quoting failures were corrected. Full source/test verification remains open; manual interactive gameplay was subsequently reported passing.
- **2026-11-10:** Private reusable knowledge-vault structure initialized. **This milestone concerns documentation, not game implementation.**

Keep “planned,” “implemented,” and “tested” distinct; do not mark tasks done from conversation memory alone.
