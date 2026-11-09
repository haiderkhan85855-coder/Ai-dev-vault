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

## Verified implementation / tests
**None newly verified by this vault setup.** Previous discussion reported ongoing Codex/Godot work, but current files, execution, tests, performance and game state remain to be audited when the user requests.

## Current stopping point
The user chose to establish a **separate private AI-Dev-Vault knowledge base** so new chats can continue from documented state. This setup does **not** modify the Chromix game itself.

## Next concrete step
When authorized, compare this handoff with the current local `E:\WaterSort-Studio\game` source/reports and update only incorrect or missing status statements. Then select the next game implementation task with the user.

## Update protocol
For each meaningful approved update, write a dated change: what changed, evidence or commit tested, pending work, and the immediate next step. Do not guess or mark incomplete work as completed.
