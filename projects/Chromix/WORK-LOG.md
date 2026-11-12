# Chromix — Problem & Action Log

**Created 2026-11-12 from existing Chromix vault docs and user/developer reports dated 2026-11-10.** Local Godot project `E:\WaterSort-Studio\game` is **not accessible/independently audited here**; all code/test outcomes below are explicitly source-reported. This log preserves approach and failure lessons; for the **current** decisions and next task read [DECISIONS](DECISIONS.md), [MASTER](MASTER.md), [ROADMAP](ROADMAP.md), [BLUEPRINT](BLUEPRINT.md).

## Quick index
| ID | Topic | Outcome | Verification |
|---|---|---|---|
| [CH-001](#ch-001-level-validity-vs-solvability) | Reference generator check ≠ solvability | Research conclusion; robust catalog approach decided | Reported source investigations, not audited here |
| [CH-002](#ch-002-shared-puzzle-rules-and-tests) | Puzzle rule consistency | Shared rules implementation/test passes reported | Developer + owner gameplay report; source audit open |
| [CH-003](#ch-003-shell-quoting-blocked-independent-solver) | PowerShell solver test launch failed | Command workaround reportedly passed | Developer report; commands/logs not reproduced here |
| [CH-004](#ch-004-glass-image-crop-and-bottom-clipping) | New glass PNG alignment/water leaks | Fix and tests reported; final visual check open | Developer-reported scene/tests; owner review pending |
| [CH-005](#ch-005-premium-water-style) | Static water looked flat | Gradient/highlight/meniscus reportedly added | Headless checks reported; visual approval pending |

## CH-001 — Level validity vs solvability
- **Goal / difficulty:** Establish how a reference water-sort game's generator works without copying proprietary implementation, while ensuring our own levels are always truly solvable.
- **Research:** Prior reports `docs/generator-source-audit.md`, `docs/validator-source-audit.md`, `docs/deep-engine-investigation.md` reportedly show seed-based generation and a `TestLevelValid` check that tests endpoint distributions, **not** a full proof of solvability. A recursive backtracking solver existed elsewhere; a direct generator-to-solver connection was **not established**. A reference fallback was also inadequately verified.
- **Approach / current owner decision:** For Chromix, prefer **deterministic per-level catalog generated and solver-verified offline**, never unchecked fallback; same level number means same solvable board for all players. Reference behavior is research, not code to copy.
- **Result:** Design direction recorded in [DECISIONS.md](DECISIONS.md); **actual full catalog implementation not independently verified**.
- **Lesson:** A "valid" label does not imply "solvable"; identify what the checker truly proves before basing architecture on it.
- **Status:** Research finding and approved approach; implementation verification open.

## CH-002 — Shared puzzle rules and tests
- **Goal / difficulty:** Avoid inconsistent move legality and win detection between gameplay, catalog and test verification.
- **Approach / reported action:** Added `scripts/puzzle_rules.gd` to centralize capacity, legal move, transfer amount, apply move and victory logic; refactored `scripts/gameplay.gd` and `scripts/level_catalog.gd`; `tests/verify_levels.gd` reused those rules and tested edge cases.
- **Tests reported:** Godot headless verifier exit **0**, gameplay scene-load exit **0**, edge cases for invalid indices, same tube, empty/full tubes, mismatched colors, partial pours and victory. Exact minimum-move sequence **3, 7, 10, 11, 14**, reportedly cross-checked with labeled-state BFS including full-source-to-empty moves.
- **Owner validation:** Owner later confirmed manual tube selection, valid/invalid pours, partial pours and win detection working.
- **Limits:** Source diff, test logs and commit not independently checked in this conversation. Headless pass is not an exhaustive proof of every generated level or visual quality.
- **Lesson:** Use one rules engine for gameplay and solver/tests, then compare independent result where feasible.
- **Status:** Developer-reported implemented/tested; owner functional confirmation; source audit open.

## CH-003 — Shell quoting blocked independent solver
- **Goal / symptom:** Independently validate reported minimum-move sequence from another solver process.
- **Failed attempts:** Two solver launches failed **before execution** due to PowerShell quoting; no evidence of solver algorithm failing.
- **Approach / reported fix:** Run through a temporary file rather than brittle shell inline quoting; delete temporary file afterwards.
- **Result:** Independent solver reportedly ran and corroborated minima **3, 7, 10, 11, 14**.
- **Verification:** Developer-provided report only, not independently executed here.
- **Lesson:** Distinguish *test runner/shell failure* from *code failure*; fix invocation before debugging logic.
- **Status:** Reportedly resolved.

## CH-004 — Glass image crop and bottom clipping
- **Goal / symptom:** New premium transparent glass tube image did not align with liquid display on initial in-game use; unwanted water overflow/shape around curved glass bottom.
- **Constraints:** Preserve puzzle logic, overlays and existing scene interaction; make only a visual adjustment in `scripts/tube_view.gd`.
- **Approach / attempts:** Recalibrate overlay crop for reported **887×1774** PNG; keep rim/walls/highlights visible, liquid behind glass; then adjust `CAVITY_BOTTOM` **1192.0 → 1254.0** and `CAVITY_CURVE_HEIGHT` **160.0 → 173.0** for the inner rounded bottom.
- **Result:** Developer reported corrected rounded-bottom clipping with no leaks.
- **Tests reported:** Compatibility/ANGLE scene render/load success and five level-verification tests with minima **3,7,10,11,14**; preexisting Windows certificate-store warning remained nonfatal.
- **Verification:** Developer report; source diff and final owner screenshot not inspected in this vault session.
- **Lesson:** Align collision-free visual masks to **interior** sprite boundaries; change render geometry separately from gameplay and re-run rule tests for regressions.
- **Status:** Reported fixed functionally; visual owner sign-off pending.

## CH-005 — Premium water style
- **Goal / symptom:** Static liquid needed more readable/polished layered appearance after glass/cavity alignment.
- **Approach / reported action:** In `scripts/tube_view.gd`, add subtle per-layer vertical gradients, clipped side highlights and a shallow curved meniscus on the uppermost exposed layer. Preserve water mask, glass overlay, gameplay logic and instantaneous pouring.
- **Result / tests:** Developer reports Godot Compatibility renderer loaded, five verifier minima stayed **3,7,10,11,14**, no compile/script/asset path errors; existing certificate warning only.
- **Verification:** Visual quality **not** independently checked against owner screenshot; don't claim polish approved. No pour animation yet.
- **Next:** Owner inspect updated rendering before creating pour animation as separate bounded change.
- **Lesson:** A green headless test proves code loads, **not** that a visual effect is aesthetically right.
- **Status:** Developer-reported implementation; owner visual approval open.

## Maintenance
Update this log only for meaningful work, with source attribution and verification boundaries. Preserve short historical attempts here while keeping live approved choices in DECISIONS. See [cross-project guide](../../rules/PROJECT-PROBLEM-SOLVING-GUIDE.md) and [template](../../shared-resources/templates/PROJECT-WORK-LOG-TEMPLATE.md).
