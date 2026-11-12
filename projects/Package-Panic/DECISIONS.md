# Package Panic — Current Approved Decisions

**As of 2026-11-12.** Records below distill owner approvals and subsequent tested/reported changes. Status tags distinguish design approval from actual verification. Earlier contradictory designs are **not** active instructions; Git history and the build log in the conversation retain prior attempts.

## World and buildings
| Area | Current decision | Status / limits |
|---|---|---|
| Island | Continue development on new V3 island near world X16,000/Z0; preserve V1/V2. | Approved; owner-reported geometry |
| Districts | Mailbox Meadow residential district and southern Parcel Central/HQ area are active; overall island may eventually host six districts. | Partially built; other districts not specified |
| Mailbox Meadow | Preserve residential plots, grand arena basketball court, two-level viewing gallery and named shops. | Built/reported; visual detail ongoing |
| Grand Parcel Exchange | Keep 330×210 headquarters near X16,000/Z1,100, with public atrium, two wings, rear sorting hall, three levels and open terrace. | Built/reported, screenshot inspected |
| Headquarters clock tower | Tower is **separate and temporary**, not attached to HQ. Keep 48×48 footprint, 320-stud height and all 516 moved parts. **Do not** permanently place or terrain-fix until location approved. | Moved/reported tested; permanent site undecided |
| Tower stairs | Existing six 11-stud-wide switchback flights (ground→Floor 3) replace the old spiral. | Work avatar test reported; no ascent above Floor 3 |
| HQ foundation | Preserve trimmed MainFoundation pieces; **do not restore** oversized single-Part MainFoundation. | Explicit owner-approved preservation |
| HQ structure | Preserve skylight, exterior brick-and-glass identity, repaired former tower attachment and open rooftop terrace. | Construction/reports/screenshots; isolated open-screen gaps unresolved |

## Architectural styles and interior scope
| Area | Current approved treatment | Evidence/status |
|---|---|---|
| HQ shared ground floor | Warm off-white walls, cream structural members, bronze accents, warm-stone reception/corridor floors; light-grey pickup/dropoff; industrial dark-grey sorting floor. | Work-reported implemented |
| HQ Floor 2 shared | Light-neutral stone galleries/corridors, cream columns, dark-grey stair landings; do not force repaint slabs shared with private rooms. | Work-reported implemented |
| Floor 2 café | Terracotta floor, cream/bronze/walnut identity; counter, realistic imported chairs, scaled espresso equipment, pendant/recessed lights, left ivory/walnut feature wall. | Built/reported; future logo space ~40 studs |
| Floor 2 lounge | Light-oak finish across actual lounge footprint; **one seating group** remains, other group explicitly removed to free space. | Work-reported removal; screenshot review previously identified layout constraints |
| Floor 2 offices | Office-specific medium-walnut flooring, mesh workstations, charcoal full-height office-front glass; existing automatic hinged double doors open away, hold, and close with subtle spring overswing. | Work-reported avatar tests; doors not yet independently visually verified |
| Floor 3 shared/terrace | Shared stone walkways, dark-grey landings; sandstone-grey outdoor terrace with cream border and charcoal caps. | Work-reported implemented |
| Floor 3 Control Center | Four operator desks, dual monitors, graphite/navy/charcoal appearance, operations display; wheeled chairs physically pushable. | Work-reported 16-waypoint avatar tests and push tests |
| Floor 3 Meeting Room | 20×6 walnut conference table, eight upholstered chairs, presentation screen; chairs physically pushable; only east doorway usable. | Work-reported 15-waypoint/avatar/push tests |
| Floor 3 Manager's Office | Dark-walnut executive workstation, visitor chairs centered across main face of L-shaped desk, private cream lounge; preserve terrace path. | Work-reported installed, screenshots reviewed; do not overpolish without need |
| Ground reception | Walnut/stone desk (24×5), two stations, waiting and decorative backdrops; **corrected reception queue V2**, not original queue, is the installed version. | Work-reported V2 avatar tests; screenshots of earlier versions are not proof of V2 visual finish |

## Game art, characters and reusable assets
- Use creator-store **mesh furniture** or original/appropriately licensed meshes, not crude Part-built approximations where detail matters. Imported model scripts should be reviewed/removed when unnecessary.
- Use custom PNG wall signage/decorative graphics when appropriate; HQ sign reportedly uploaded and installed. The image can persist as a Roblox asset independently of its original local PNG after successful upload/approval.
- Use **existing textured Tripo barista mesh as a temporary player-character prototype if Roblox conversion succeeds**, not as an established final default. A future **reusable, rigged base body with modular hair, costumes/clothing and skin tones** is the favored direction, still requiring technical/visual validation.
- Do not assume a standalone GLB is already a player-ready Roblox R15 character. Rigging, skinning, Humanoid setup and animation tests must pass.
- **Movement style:** The owner's target is polished external humanoid locomotion (Quaternius Universal Animation Library as the previously researched preferred source) and smooth Roblox Animation Graph transitions; **native Rthro clips were compatibility tests only, NOT the chosen final movement**. RBXMonkey/Blender is a possible import/retarget bridge, not the animation source. **Actual import/retarget not yet done; individual source clips not yet approved.**
- **Explicit advance authorization required for ANY Higgsfield credit spending**, including 3D generation or paid rigging. Quote cost first. No new speculative generation.

## Workflow and safety
- **Measure → layout plan → implementation → independent visual review** for rooms; prefer grouping sensible related work into one bounded task instead of 10 small polishing tasks.
- Distinguish owner-approved design, Work-reported implementation/test, screenshot-visible condition and independent source inspection. Do not declare a room perfect on Work's written completion alone.
- Use precise building-local coordinates, avatar circulation routes and structural exclusion zones. Existing shared slab/wall protection applies.
- When coding can be prepared here, create actual Luau/script files rather than asking Work to improvise; Work can execute and test, then report problems. **A script file created in a past chat is not evidence that it is currently accessible**.
- Use short, exact Work prompts and generally Sol Medium. Spend Work/Astra credits only when justified. Never imply live Studio access without it.
- Preserve built state unless the current task explicitly authorizes changes; avoid unwanted whole-building edits or replacement foundation geometry.
- Keep project-specific progress in this vault folder, not in Chromix or Scrim; leave root governance documents unchanged.

## Deferred ideas — not approval to implement
- Interactive clock-face jump portals, parachuting, elevators and top-floor observation chamber.
- Four additional districts, completed road network and finishing every residential plot.
- Fully modular player-character wardrobe, purchase economy and gameplay progression.
- A particular final barista rig/style or new body generation; pending the separate test.

**Known open design choice:** location and future function of detached tower; avatar compatibility and future body art direction. Discuss rather than silently choosing.
