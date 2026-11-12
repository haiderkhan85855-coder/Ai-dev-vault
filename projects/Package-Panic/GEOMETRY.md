# Package Panic — Measured Geometry and Coordinate Reference

**Date:** assembled 2026-11-12 from owner-supplied Roblox Studio / Work read-only measurements. This is a **report snapshot**, not a live measurement or verified source model. Roundings and floor-height measurement sources vary slightly; check current Parts before scripting.

## Coordinate conventions
- Island and tower references use **world X/Y/Z**.
- The Grand Parcel Exchange foundation center is world **X=16000, Y-top=15.71875, Z=1100**.
- Every HQ room survey below uses **building-local X (+east), Z (+south)**, with local Y from surveyed ground-origin height. The HQ building **is rotated relative to world axes**. Do not add local X/Z to world center directly to place objects; derive the model CFrame.
- Ground public walking surface: **local Y=0.18** (reported world **Y=15.899**).
- Floor 2 walking surface: **local Y=24.875**; earlier world-level reports place Floor 2 around Y=40.519. These measurements come from different surveys; verify offsets instead of assuming they're identical.
- Floor 3 walking surface: **local Y=43.720**; earlier world-level reports place Floor 3 around Y=59.319. Again, verify physical Part elevation before translating.
- Do not confuse material finish geometry with structural slab or shared roof.

## Island, Mailbox Meadow, arena, tower
| Item | Coordinates / dimensions | Evidence |
|---|---|---|
| V3 island | World center X16000/Z0; roughly 4200×3192 studs | Owner/previous Work reports |
| Mailbox Meadow | World center X14720/Z-830; area near Y13.5..24, approx 1030×850 studs | Earlier project surveys |
| Meadow Grand Arena | World center X14750/Z-780; building 185×145; plot 230×190; south entrance | Approved build report |
| GPE foundation | World center (16000,15.71875,1100), foundation 330×210, site reservation 450×330 | Structural survey |
| Tower before detachment | Building-local center X183/Z112; old world center X15847.464/Z949.116 | Tower expansion survey |
| Tower current temporary position | World center X15800.736/Z938.139, ~35 studs HQ separation | Work relocation report |
| Tower current shell | Footprint 48×48, 320 studs above foundation; interior ~42.5×42.5 | Work build report |
| Tower access | Ground and former Floor 3 entrance, six 11-wide switchbacks from ground to Floor 3 | Work/avatar reports |

## HQ Ground Floor
**Public/wing clear heights:** typically ceiling local Y≈24, ground finished Y≈0.18, approximately 23.82 studs. Atrium open high into glass roof; sorting roof at sampled local Y≈40.18.

| Space | Local X | Local Z | Notes |
|---|---|---|---|
| Central atrium floor finish | -64.5..64.5 | -9.5..103.5 | 129×113; central public spine |
| West wing full finish | -164.5..-65.5 | -9.5..103.5 | 99×113 gross, storage and stairs intrude |
| East wing full finish | 65.5..164.5 | -9.5..103.5 | 99×113 gross, service and stairs intrude |
| West Storage clear interior | -132.25..-91.75 | 0.75..28.25 | 40.5×27.5 |
| East Service clear interior | 91.75..132.25 | 0.75..28.25 | 40.5×27.5 |
| Rear sorting hall | -164..164 | -104..-11 | 328×93, no conveyors reported |
| Main south entrance | -32..32 | ~105 | ~64 studs opening; landing X-38..38, Z105..118 |
| Central sorting doorway | -25..25 | ~-10 | ~50 wide |
| Atrium-to-wing openings | X≈-65 and +65 | 15..53 | ~38 wide |
| Storage doorway | -121..-103 | 28.25..29.75 | 18 wide; toward service strip |
| Service doorway | 103..121 | 28.25..29.75 | 18 wide |
| West stairs | -151.93..-110.08 | 57.87..94.17 | Reserve footprint |
| East stairs | 110.07..151.92 | 57.87..94.17 | Reserve footprint |

- Rear loading bays: at local Z≈-105, X **-138..-110**, **-58..-30**, **30..58**, **110..138**, each ~28 wide.
- Side windows on west/east at Z **-88..-67**, **-53..-32**, **2..24**, **38..60**, **75..96**; glass rises local Y≈4..19.
- Four central atrium columns approx local (±61,-4) and (±61,96), each 3.5×3.5.
- West wing solid rear wall Z≈-10: no direct West Storage-to-Sorting opening; parcel route currently via service area/atrium/central doorway.

### West Pickup/Returns survey (latest measured)
| Purpose | X | Z | Note |
|---|---|---|---|
| Main clear service strip | -164..-66 | 29.75..57.87 | 98×28.12 |
| Side space west of Storage | -164..-133.75 | 0.75..28.25 | 30.25×27.5 |
| Side space east of Storage | -90.25..-66 | 0.75..28.25 | 24.25×27.5 |
| Counter candidate | -136..-88 | 38.5..43.5 | South-facing 48×5 (survey suggestion, not installed) |
| Customer queue candidate | -136..-91 | 44.5..51.5 | 45×7 |
| Staff aisle | -136..-88 | 32.5..37.5 | 48×5 |
| Storage shelving west/east | -131.75..-127.75 / -96.25..-92.25 | 2..26 | Proposed 4×24 strips |
| Storage rear shelving | -127..-97 | 1.25..5.25 | Proposed 30×4 |

**Protect these paths (recommendations):**
- North–south spine: X **-86..-81**, Z15..98.
- Atrium connection: X **-86..-63.5**, Z45..50.
- Cross-aisle before stairs: X **-163..-67**, Z52.5..57.5.
- Storage door approach: X **-114.5..-109.5**, Z29.5..37.5.
- South stair approach: X **-162..-100**, Z96.5..101.5.
- First west stair tread approx X-145..-133, Z92.39..94.01; preserve stair approach from south.
- HQ reception counter planned/installed near local (-40,72), footprint ~24×5; proposed queue area X-53..-27 Z79..94 and waiting area X26..55 Z68..91. Later custom queue V2 was installed—check its actual final bounds, not merely these earlier target zones.

## Floor 2
**Local finish level Y=24.875; ceiling underside Y=42.80; headroom ~17.925.**
- Two eastern offices are **not fully enclosed at the rear**, partitions begin near Z=-2, windows at Z≈-10. Some partitions were later extended upward and frontage replaced with floor-to-ceiling glass.
- **Office 1 (west of pair):** dedicated floor X85..118, Z0..37, **33×37**. South doorway X95..109 at Z≈39 (14 wide). West partition X≈83; shared divider X≈120.
- **Office 2 (east of pair):** dedicated floor X123..159, Z0..37, **36×37**. South doorway X135..149 at Z≈39 (14 wide). Exterior glazing X≈165, Z-9..42.
- Entrance circulation recommendation: Office1 X99.5..104.5, Z0..40; Office2 X139.5..144.5, Z0..40 (5-wide each).
- Rear window assembly spans X67..164 at Z≈-10; Y27.80..39.80. Shared wall/slab and roof must be protected.
- Lounge is **open**, not an enclosed room. Main oak floor X**-164.25..-70**, Z**42.75..58** (94.25×15.25). Small return X**-110..-70**, Z**58..60** (40×2). Total recorded oak area **1517.31 sq studs**.
- Lounge access lane Z42.8..47.8; west rear strip X-163.60..-158.60; east rear strip X-77.10..-72.10; stairwell guard Z≈58, X-151.8..-110.2. **Only lounge Group 1 remains** after explicit removal of the second group.
- Prior Group 1 placements from Work layout: sofa center (-147,52.8) facing east; armchair (-134,52.8) facing west; table (-140.5,52.8); side table beside sofa, exact latest position not remeasured. Do not assume earlier Group 2 remains.

## Floor 3
**Finished local Y=43.720; ceiling underside Y=58.550; clear headroom 14.830.**
| Room | Clear envelope X | Clear envelope Z | Dedicated finished floor |
|---|---|---|---|
| West Control Center | -163.25..-111.75 | -9..34.25 | X-160..-112, Z-5..33 (48×38) |
| West Meeting Room | -163.25..-111.75 | 35.75..59.25 | X-160..-112, Z37..59 (48×22) |
| East Manager Office | 68.60..162.77 | -9..33.25 | X72..160, Z-5..32 (88×37) |

- Control Center east entrance X≈-111, Z9..23 (~14 wide); protect Z13.5..18.5 east-to-west route. North window X-163..-112 near Z-10, glazing Y45.6..58.55. Corner posts at (-164,-9),(-111,-9),(-164,34).
- Original control desk plan: desks (-145,3),(-127,3),(-145,27),(-127,27); chairs adjacent. Actual imported asset bounds must be rechecked.
- Meeting Room usable east doorway X≈-111, Z44..56 (~12 wide); preserve Z47.5..52.5 route. South opening at Z≈60, X-145..-125 is **blocked by stairwell glass guard and no supporting floor beyond**, not a usable exit.
- Meeting table center was adjusted to **(-140,47.5)**, size **20×6**, eight chairs.
- Manager Office terrace entrance at Z≈34, X99..118 (~19 wide); keep X**106..111** as 5-wide access lane. North glazing X69..163 at Z≈-10; west atrium glazing X≈68 Z-9..33; east boundary 4.1-high glass guard.
- Manager's original planned executive desk near (134,9); exact final desk/chair positions were later adjusted; avoid treating initial plan as current geometry.
- Some west partitions were reported **0.45 studs below** the ceiling; no completion report on closing this specific remaining discrepancy. Some unroofed Floor 3 glass screens have **2-stud separations** and **2.2-stud base openings**, intentionally left pending owner decision.

## Geometry verification guidance
1. Obtain actual Model Pivot/CFrame, look up room Parts and measure their updated world-to-local transforms. Never rely on these numbers to delete existing Parts blindly.
2. Check avatar-scale clearance, ceiling intersection, collisions and glass intended openings before construction.
3. Note which measurements were *proposal bounds*, which were *Work confirmed geometry*, and which changed after subsequent renovation.
4. Preserve trimmed foundation pieces and exterior attachment repair; do not regenerate them from old survey geometry.
