# Package Panic — Current Roadmap

**Snapshot:** 2026-11-12. **Scope:** approved direction + outstanding work inferred from owner/Work reports, not a signed-off feature backlog. The owner's newest priorities supersede this plan.

## Current next action
**Prove ONE real Quaternius animation imports to an R15 COPY in the PRIVATE test place.** This chat cannot operate Studio Clip Editor, and free-pack file contents have not been examined. The user should obtain/extract free Standard ZIP, identify a genuine FBX walk/jog animation if present, and use Studio Avatar > Clip Editor > rig > ... > Import > From File, selecting Imported Rig root pose. Report preview result or exact error/file listing. Do not build Animation Graph until at least one imported R15 clip works; preserve v15 and main game.

**Research:** **2026-11-12 external animation import feasibility check:** Quaternius itch.io lists free Standard ZIP (15 MB), optional paid Pro ($9.99) and Source ($14.99); animation library offers directional locomotion but is designed for Godot/Unity/Unreal, NOT a confirmed native Roblox R15 animation pack. The contents of current free archive and any actual FBX clips could NOT be inspected or imported here. Roblox Creator docs describe Studio Avatar > Clip Editor > rig > ... > Import > From File for FBX, with Imported Rig root pose; Quaternius-to-R15 mapping is UNTESTED. Animation Graph requires already imported/published animation asset IDs; it does not itself perform retargeting. GitHub Cautioned/Blender-Animations-Plugin README confirms Blender+Studio add-on live-sync, not automatic Quaternius-to-R15 conversion; free GPL-3.0; latest v3.1.3 (2026-11-06). This chat has GitHub/browser read tools but NO private Roblox Studio GUI access; prior Work attempts also lacked GUI Clip Editor. NO clips imported, retargeted, graph installed or new avatar tested. Saved PRIVATE test v15 and main game untouched. Minimal manual step: download/extract free Standard ZIP, locate one actual walking/jogging FBX if available, in Studio PRIVATE test duplicate R15 rig and use Clip Editor > Import > From File > Imported Rig root pose, then preview/save only if valid. If files are GLB-only or mapping fails, a Blender retarget/export may be needed; inspect actual file/error first. No paid tools, invented clips/IDs or substitution of stock Roblox motions.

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
| Playable custom barista prototype | **Player now spawns as barista; walk/run/jump/landing passed in PRIVATE playtest** | `StarterPlayer.StarterCharacter` copy of corrected rig with Humanoid, HRP, 15 R15 joints and runtime animation script. **Saved in private test place version 15; owner visual QA pending**, unknown asset-hash errors |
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
