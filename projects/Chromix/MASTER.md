# Chromix — Living Project Handoff

**State:** Initial summary from prior discussions; **NOT independently verified against the current local Godot repository**.
**Problem-solving history:** [WORK-LOG.md](WORK-LOG.md) records reported obstacles, attempts, tests and reusable lessons. It does not replace this current-state handoff.
**Last handoff written:** 2026-11-10 (Asia/Karachi).
**Source project location reported:** `E:\WaterSort-Studio\game` (Windows/local, inaccessible from this repository).
**Source commit:** Unknown — verify when source is connected or provided.

## Vision
Chromix is an original Godot 4 mobile water-sort puzzle game. Build original code and assets; external games/APKs may inform behavioral research but not be copied as proprietary implementation or art.

## Working style
Prefer fast, small, targeted actions and short Codex prompts. Work on one concrete change at a time; avoid unnecessary scans, repeated investigations and lengthy status reports.

## Agreed design direction — verify implementation separately
- A level number should correspond to the **same preverified solvable board for all players**. Prefer generating and solver-checking a deterministic catalog offline, then shipping it with the game.
- Genuine full solvability checking is required for catalog acceptance; do not treat a superficial distribution test as proof.
- No unchecked/unverified generator fallback.
- Rewarded ads should offer **optional** assistance, never form a mandatory gate blocking progress.
- Game logic and assets must be independently made.

## Technical notes from previous discussions (verification pending)
Reported project files: `gameplay.gd`, `level_catalog.gd`, `tube_view.gd`, `tests/verify_levels.gd`. Their current presence/behavior has **not been checked in this setup**.

Reported investigation documents in the local project include `docs/deep-engine-investigation.md`, `docs/generator-source-audit.md`, and `docs/validator-source-audit.md`. Earlier findings:
- Reference game level generator used seed-based balanced colors and populated tubes, with two additional empty tube slots implied.
- Reference `TestLevelValid` was an endpoint distribution check, **not** a full solvability proof; the reference code also had a fallback without equivalent verification.
- A separate reference recursive backtracking solver was identified; direct use during generation was not established.
These are research observations about another game, **not** specifications to copy. Read the underlying reports before relying on details.

## Visual work
A transparent glass-tube PNG is reported at `E:\WaterSort-Studio\game\assets\glass tube.png`. On 2026-11-10 the owner selected a premium replacement PNG; after a first in-game display problem, the developer reported a targeted `scripts/tube_view.gd` visual-only correction. The PNG is reported as **887×1774**, with corrected crop, visible rim/walls/highlights/rounded base, water clipped to a rounded-bottom cavity behind the overlay. No direct local source/image inspection was performed here.

## Latest reported implementation and tests — 2026-11-10
**User-supplied development report; independently unverified in this vault chat.**
- Added `scripts/puzzle_rules.gd`: shared capacity, move legality, transfer amount, move application, and win detection.
- Refactored `scripts/gameplay.gd` to delegate rules while reportedly preserving UI/gameplay; `scripts/level_catalog.gd` shares capacity; `tests/verify_levels.gd` uses shared rules and tests edge cases, symmetry pruning and exact minima.
- Reported Godot headless verifier exit `0` and gameplay scene headless load exit `0`. Edge cases: invalid indices, same tube, empty source, full destination, mismatched colors, partial pours, move application, win detection.
- Reported minimum-move sequence **3, 7, 10, 11, 14**, matching an independent labeled-state BFS including full-source-to-empty moves.
- Godot reportedly emitted a certificate-store warning but tests/load succeeded. Two attempted independent solver launches failed from PowerShell quoting before execution; a successful temporary-file rerun followed and the file was removed.
- Report explicitly says no UI/visual, reference, or audit-report edits were made. Source diff, test logs, solver implementation, and current commit were **not independently checked**.

### Latest glass rendering checkpoint — 2026-11-10
Developer reports only `scripts/tube_view.gd` changed: cropping recalibrated for the new 887×1774 glass PNG; outline and highlights visible; rounded-bottom water clipping; water behind glass. Reported Godot Compatibility renderer scene success, zero script errors and all five level-verification tests passed (minima **3, 7, 10, 11, 14**); only a preexisting Windows certificate-store warning. Visual result and code are not independently inspected in this chat. This fixes reported alignment, **not** premium liquid appearance.

**2026-11-10 boundary correction (developer-reported, not independently inspected):** In `scripts/tube_view.gd`, only `CAVITY_BOTTOM` changed `1192.0` → `1254.0` and `CAVITY_CURVE_HEIGHT` changed `160.0` → `173.0`. Developer reports water now follows inner rounded glass bottom with no leaks; gameplay scene exit `0`, all five level tests `3, 7, 10, 11, 14`, no script/compile/asset path errors, ANGLE Compatibility renderer successful, preexisting Windows certificate-store warning only.

**2026-11-10 developer-reported visual milestone (not independently inspected):** Only `scripts/tube_view.gd` was changed to add subtle per-layer vertical gradients, soft highlights clipped to the cavity sides, and a shallow curved meniscus on the topmost exposed layer. Existing mask, glass sprite, boundaries, puzzle rules, input, and instantaneous (not animated) pouring were reportedly preserved. Gameplay scene rendered; all five verifier minima still **3, 7, 10, 11, 14**; no script/compile/asset path errors; ANGLE Compatibility rendering passed; existing Windows certificate warning only. Visual quality still needs an owner screenshot/review.

## Verification status
The report supports a promising milestone, not independently verified implementation. Confirm source diff and repeat test commands when source access is available. The owner subsequently reports a successful manual gameplay check of tube selection, valid and invalid pours, partial pours, and win detection (2026-11-10). This is **owner-confirmed functional behavior**, not an independent source/code audit.

## Current stopping point
Latest report: water-cavity bottom geometry was aligned to the new glass using two `tube_view.gd` constants; glass/water clipping and tests reportedly pass. Shared puzzle rules and manually checked gameplay remain unchanged. Next milestone: visually review the new gradient/meniscus rendering, then consider animated pouring.

## Next concrete step
Next immediate action: obtain an in-game screenshot of the updated water and confirm readability and the meniscus before starting **pour animation** as a separate visual task. Keep puzzle rules and source verification separate.

## Update protocol
For each meaningful approved update, write a dated change: what changed, evidence or commit tested, pending work, and the immediate next step. Do not guess or mark incomplete work as completed.
