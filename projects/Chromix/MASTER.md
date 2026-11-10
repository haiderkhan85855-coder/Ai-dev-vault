# Chromix — Living Project Handoff

**State:** Initial summary from prior discussions; **NOT independently verified against the current local Godot repository**.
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
A transparent glass-tube PNG was reported saved locally at `E:\WaterSort-Studio\game\assets\glass tube.png` and imported by Godot; integration into gameplay was **not confirmed**.

## Latest reported implementation and tests — 2026-11-10
**User-supplied development report; independently unverified in this vault chat.**
- Added `scripts/puzzle_rules.gd`: shared capacity, move legality, transfer amount, move application, and win detection.
- Refactored `scripts/gameplay.gd` to delegate rules while reportedly preserving UI/gameplay; `scripts/level_catalog.gd` shares capacity; `tests/verify_levels.gd` uses shared rules and tests edge cases, symmetry pruning and exact minima.
- Reported Godot headless verifier exit `0` and gameplay scene headless load exit `0`. Edge cases: invalid indices, same tube, empty source, full destination, mismatched colors, partial pours, move application, win detection.
- Reported minimum-move sequence **3, 7, 10, 11, 14**, matching an independent labeled-state BFS including full-source-to-empty moves.
- Godot reportedly emitted a certificate-store warning but tests/load succeeded. Two attempted independent solver launches failed from PowerShell quoting before execution; a successful temporary-file rerun followed and the file was removed.
- Report explicitly says no UI/visual, reference, or audit-report edits were made. Source diff, test logs, solver implementation, and current commit were **not independently checked**.

## Verification status
The report supports a promising milestone, not independently verified implementation. Confirm source diff and repeat test commands when source access is available. The owner subsequently reports a successful manual gameplay check of tube selection, valid and invalid pours, partial pours, and win detection (2026-11-10). This is **owner-confirmed functional behavior**, not an independent source/code audit.

## Current stopping point
Latest report: shared puzzle-rule module integrated into gameplay, level catalog and verification with reported passing headless and independent BFS checks. Vault records this without modifying local game files.

## Next concrete step
When source access is available, inspect the four changed files and actual test commands/results, then select **one** next implementation task with the owner; manual gameplay checks were reported passing.

## Update protocol
For each meaningful approved update, write a dated change: what changed, evidence or commit tested, pending work, and the immediate next step. Do not guess or mark incomplete work as completed.
