# Package Panic — Project Knowledge Base

**Snapshot:** 2026-11-12 (Asia/Karachi). **Status:** living design/build handoff assembled from user messages, Work reports and screenshots; not an independent inspection of the Roblox place.

Package Panic is an original Roblox delivery/racing island project. This folder holds the **currently approved direction**, known measured geometry, owner-reported implementation progress, and a careful record of what is still unverified.

## Read in this order
1. [MASTER.md](MASTER.md) — purpose, latest checkpoint and next action.
2. [DECISIONS.md](DECISIONS.md) — current approved decisions; these supersede older brainstormed proposals.
3. [ROADMAP.md](ROADMAP.md) — progress, missing work and dependencies.
4. [BLUEPRINT.md](BLUEPRINT.md) — editable Mermaid diagram of major workstreams.
5. [WORKSPACE.md](WORKSPACE.md) — tools, repo/source distinction, assets and workflow.
6. [WORK-LOG.md](WORK-LOG.md) — **what we tried, what failed, what worked, evidence and reusable lessons**.
7. [GEOMETRY.md](GEOMETRY.md) — world and HQ local coordinates from surveys.
8. [GRAND-PARCEL-EXCHANGE.md](GRAND-PARCEL-EXCHANGE.md) — floors, room-level builds and reported tests.
9. [WORLD-AND-MEADOW.md](WORLD-AND-MEADOW.md) — island V3, Mailbox Meadow, residences and Meadow Grand Arena.
10. [ASSETS-AND-CHARACTERS.md](ASSETS-AND-CHARACTERS.md) — Lua scripts, Creator Store, custom PNGs, Higgsfield and avatar plans.

## Ground rules
- First follow root [AGENTS.md](../../AGENTS.md) and [README.md](../../README.md).
- **Latest user-approved direction wins**. Do not treat every historical Work prompt or assistant suggestion as an approved requirement.
- **No direct inspection:** The Roblox place/source is **not connected** to this GitHub folder. Past completion and tests are marked as reports.
- Distinguish *approved plan*, *Work-reported built/tested*, *visually checked by owner*, and *independently verified code*.
- Preserve built V3 island and old islands, HQ trimmed foundation, and separate 320-stud temporary clock tower.
- **Never spend Higgsfield credits without explicit approval and cost quote.**
- Prefer measured layouts, high-quality meshes, short precise Work execution, and visual checks.
- Only vault documentation has standing authorization for maintenance during active chats; source-game edits and major asset transfers require specific authorization.

## Latest checkpoint
2026-11-12 Work-reported corrected R15 result: `Workspace.Barista_FrontCorrected_autosetup` generated on first attempt in PRIVATE Studio test experience. Face attachment WORLD −Z; left/right shoulders follow R15 convention. Walk, run, jump movement and landing passed. Matched shoulder transforms differed 6.96–7.23° from standard R15 (prior ~54°); elbow 3.98–11.55° (prior ~32–88°). **Visual naturalness/mesh deformation still unverified**. Two asset-hash permission errors logged, connection to rig unknown. Original rigs and main game unchanged, stopped Edit mode. **Next:** owner inspect natural-looking motion in actual Studio viewport since Work captures blank; no Blender/promotion until visual acceptance. HQ West Pickup curved counter remains prepared but uninstalled/unverified.

For future updates, reconcile this README's checkpoint and the five core project documents with confirmed new reports. Do not autonomously change game source.

For troubleshooting, read [WORK-LOG.md](WORK-LOG.md) before repeating old attempts. The log records history; current next steps remain in MASTER/ROADMAP.
