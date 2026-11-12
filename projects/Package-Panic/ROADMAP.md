# Package Panic — Current Roadmap

**Snapshot:** 2026-11-12. **Scope:** approved direction + outstanding work inferred from owner/Work reports, not a signed-off feature backlog. The owner's newest priorities supersede this plan.

## Current next action
**Align the barista's face with the rig forward axis in a fresh candidate, then retest.** Work confirmed anatomically correctly labelled arms and a **180° facing/reference mismatch**: visible face local +Z vs torso/root forward −Z. Prior reversed shoulder X alone did not show arm swap. Background Work **cannot access Adaptive Animation GUI**, so no correction was applied or motion retested. Work created unrigged `Workspace.Barista_FrontAlignment_Input`, but the **Manually Align Front** background option requires world −Z and source faces +Z; GUI is inaccessible. **Work created `Workspace.Barista_FrontCorrected` and rotated it 180°**, but visual check found the raw source was side-facing and new copy faces **approximately world +X**, not −Z. **No new rig/test executed.** Further orientation applied; math maps previous approximate +X facing to −Z but **Studio 3D capture is blank**, so visual correctness unverified. **No new auto-rig or animation test.** Next proposed bounded attempt: numeric orientation check, one auto-rig on corrected private-place copy, numeric R15 pose comparison and explicit visual QA pending owner's inspection. Blender on friend's PC remains fallback. Do not overwrite original or main game; no paid tools.

A second near-term task waiting in the build queue: **execute/test custom West Pickup curved L-counter V1** in the HQ using measured local geometry. The file was authored in chat but no successful installation is reported; do not mark as built.

## Milestones and true status
| Workstream | Current state | Evidence and next validation |
|---|---|---|
| V3 island terrain and Mailbox Meadow plots | Reported built; incomplete district coverage | Verify current island in Studio, unresolved plot pads |
| Meadow Grand Arena and shops | Structural spaces reported built | Test game-scale circulation; later furnish/use |
| HQ structural shell, three floors, stairs, roofs and glass | Reported built and extensively modified; screenshot samples | Review remaining open Floor 3 glass-screen separations only after intent clarified |
| HQ ground floor shared finishes | Work-reported complete | Screenshot review by area |
| HQ central reception | Work-reported installed, corrected queue V2 tested | Visually inspect final V2 and backdrop, confirm routes |
| HQ West Pickup/Returns | Surveyed, V1 custom counter prepared | Execute supplied script safely, verify, then design queue and storage |
| HQ East Drop-off/Services | Shared flooring only, not furnished | Read-only measure actual furnishing clearances, plan and build |
| HQ rear Sorting Hall | Structure and dark industrial floor/roof, no sorting equipment | Plan conveyors, racks, realistic parcel paths across four loading bays |
| HQ Floor 2 café | Detailed furnishing/lighting reported installed | Optional deferred café logo/branding; check any remaining blocky NPC |
| HQ Floor 2 lounge | Light-oak area + one seating group | Visually verify final single-group layout, do not auto-fill freed space |
| HQ Floor 2 offices | Two furnished offices and auto-swinging glass entrances | In-game test/visual confirmation of doors and proportions |
| HQ Floor 3 rooms | Control room, meeting room and manager's office furnished | Inspect final visual details only where user sees a real issue |
| Floor 3 terrace | Materials only; open | Later appropriate outdoor uses, not a reason to block gameplay |
| Detached 320-stud tower | 48×48 relocated intact, ground→Floor3 switchbacks | Choose permanent site before terrain, doors or upper ascent |
| Playable custom barista prototype | **R15 auto-rig succeeded in private test experience**, functional motion tests passed | `Workspace.Barista_R15_Source_autosetup`; owner reports T-Rex-like jump. Natural deformation/visual quality still needs investigation. Not imported to main game |
| Reusable player avatar system | Future direction: one rigged base + modular appearance | Evaluate Roblox-compatible templates, licenses and performance after basic rig test |
| Actual parcel delivery/racing mechanics | Not established/tested by this documentation | Product/design spec, prototype, checkpoints, race loop, UI, data and economy design require owner approval |
| QA/performance/release | No verified place release or load/performance tests | Later milestone after playable core loop |

## Ordered HQ build priorities (flexible; do not treat as current instruction to execute all)
1. Validate already-built reception from owner's in-game view, not Work's assertion alone.
2. Install/test West Pickup curved counter V1 only after confirming the file is actually available to Work. Preserve storage door, staff aisle and both stair/atrium paths.
3. Furnish West Pickup/Returns in a coordinated, measured pass; then East Drop-off/Services.
4. Furnish existing Storage and Service rooms independently, protecting the 12-stud partitions and shared slabs.
5. Plan the rear Sorting Hall across all four loading bays without blocking routes to atrium.
6. Revisit deferred branding, selective structural issues and avatar-accessible testing. Avoid tiny decorative work until useful game areas are functional.

## Other worldbuilding
- Mailbox Meadow: remaining houses and empty plots, road/path layout and arena shop assets remain outstanding.
- District zoning: protect central island and choose additional districts with intentional terrain/road integration; do not invent definitive districts or coordinates.
- Tower: relocate permanently only after owner reviews site, then establish above-floor3 access and potential observation experience. Lower-than-grade entry and disconnected upper landing are expected at temporary location.

## Player character prototyping
1. **Completed functional test:** after initial unsaved-place timeout, verified private test experience successfully generated the R15 rig. Work reports idle/walk/run/jump and all 15 joints functional; **jump appearance is unnatural per owner**.
2. Work created `Workspace.Barista_MotionPrototype`, and native Rthro walk/run/jump/fall **all loaded/moved joints**. Sampled poses have attached limbs but unusual arm motion; full quality unverified. **Comparison completed for walk/run:** unnatural hands-behind-back appears on barista only; **next Luau-based unrigged-copy orientation to world −Z**, then one auto-rig/test if possible; Work GUI manual alignment blocked; jump/fall visual comparisons still blocked by blank captures. GUI FBX/graph path remains blocked. Temporary gameplay adoption still requires owner approval.
3. Research/validate one neutral appropriately covered base body with modular wardrobe, hair and skin color options. Avoid recreating entire mesh for each costume.
4. Only create or buy new art/rigging after preview, rights check, cost estimate and explicit authorization.

## Quality gates
- Design gate: measured local bounds, intended look and reliable asset sources.
- Integration gate: geometry/collisions, blocked openings, import script safety, player scale.
- Behavior gate: avatar movement, door physics, chair stability, queue routes, multi-player as needed.
- Visual gate: owner screenshots or live inspection; **blank Studio captures do not count as visual verification**.
- Source gate: when a real Roblox code repository/place snapshot is connected, inspect code and current commits. These documents alone are not implementation proof.

## Risks to watch
- Large flat Part-built props looking cheap compared with polished meshes.
- Generated models lacking Roblox-valid rigging or clothing compatibility.
- Incorrect local/world transform when scripts are placed on rotated HQ.
- Imported untrusted scripts.
- Old screenshot/captured state differing from current Work report.
- Tiny gap repairs accidentally touching protected glazing/structural slabs.
- Work/Higgsfield credit consumption and too many unnecessary iterations.

Use [MASTER.md](MASTER.md) for status, [DECISIONS.md](DECISIONS.md) for currently approved constraints, [BLUEPRINT.md](BLUEPRINT.md) for visual phases and [GEOMETRY.md](GEOMETRY.md) for placement details.
