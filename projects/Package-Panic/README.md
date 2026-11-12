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
**Barista R15 setup now succeeded** in a separate verified private test experience after an earlier unsaved-place timeout. `Workspace.Barista_R15_Source_autosetup` passed functional idle, walk, run, jump and upright landing tests, with all 15 joints articulating per Work. **Natural visual deformation is still unverified**; owner says jump looks T-Rex-like. Work duplicated the rig as `Workspace.Barista_MotionPrototype`. Quaternius FBX import/retargeting remains unavailable through background Studio. **All four native Roblox Rthro walk/run/jump/fall clips have now loaded and moved the test rig**, with limbs attached but unnatural arm positions reported: arms behind while walking/running and hands strongly forward during jump/fall. **Follow-up walk/run comparison now performed:** barista's hands cluster behind her back while the stock R15 dummy's arms swing more normally at matching moments. No detached limbs at sampled resolution; fine deformation and jump/fall comparison still unverified due blank Studio captures. **New evidence:** shoulders are reversed in torso-local X relative to stock R15 (barista left +0.196/right −0.188; stock left −0.999/right +0.999), while names/attachments match; cause may be facing, mapping or rest pose. Owner prefers a **controlled repair attempt on duplicate** next (not performed), without blindly swapping joints; Blender optional fallback on friend's PC. Main game remains unchanged. HQ West Pickup curved L-counter V1 remains **not reported installed**.

For future updates, reconcile this README's checkpoint and the five core project documents with confirmed new reports. Do not autonomously change game source.

For troubleshooting, read [WORK-LOG.md](WORK-LOG.md) before repeating old attempts. The log records history; current next steps remain in MASTER/ROADMAP.
