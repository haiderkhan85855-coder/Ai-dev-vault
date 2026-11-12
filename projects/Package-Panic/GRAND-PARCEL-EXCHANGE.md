# Grand Parcel Exchange — Building State and Design Handoff

**As of 2026-11-12** from owner/Work progress. No direct inspection of current place source. See [GEOMETRY.md](GEOMETRY.md) for exact measured room bounds.

## Architecture
- Landmark parcel headquarters, foundation **330×210**, near world center X16000/Z1100. Large public **south entrance**, glass atrium, two side wings and **north rear sorting hall with four 28-stud loading bays**.
- Floor 1: reception/public entrance; west pickup and storage; east dropoff and service; central sorting access. Public surface local Y≈0.18.
- Floor 2: galleries around a deliberately open atrium (rough opening previously measured local X≈-55..55 and Z3..91), café to west, lounge west, two east offices, working west/east stairs; finish elevation local Y≈24.875.
- Floor 3: west Control Center and Meeting Room, east Manager's Office, open east terrace and south skywalk; finish local Y≈43.720. West stairs to Floor 3 were previously relocated to stack with the lower stair run; avatar walking pass was reported. The Meeting Room south opening remains inaccessible because of rail/floor geometry.
- Roofing: rear industrial charcoal sorting hall roof with seams/parapets; glazed atrium pitched roof; separate darker roofs over office volumes; terrace remains open.
- Exterior brick/cream trim/charcoal framing and custom Grand Parcel Exchange signage form approved headquarters identity.
- Tower was **detached**, not part of HQ footprint anymore. Former attachment was repaired at all three HQ levels. Trimmed foundation pieces must remain as-is.

## Ground-floor implementation snapshot
- Ground shared walls: warm off-white, cream columns, selective bronze; sorting area industrial-grey partitions.
- Public reception/circulation: warm stone tile finish. Pickup/dropoff: light grey commercial floor. Rear sorting: dark industrial concrete.
- Reception: walnut-and-cream counter ~24×5, two staff monitor stations, waiting sofas/chairs/plants, ceiling lighting; ivory/cream plaster/walnut/bronze backdrop and framed artwork.
- Reception queue: an early Work-built U shape looked awkward in screenshots. A custom compact queue was designed in Luau. **V1 posts sideways due Cylinder axis error; V1 removed safely. V2 fixed orientation and passed Work's vertical-post/belt/route checks, replacing previous barrier sets.** Do not roll back to V1. Final V2 owner screenshot still not in records.
- West pickup: surveyed main clear strip **X-164..-66/Z29.75..57.87**; owner drew a curved L-shaped long counter with a shorter left return. Custom script and layout preview created as **GPE_West_Pickup_Curved_Counter_V1.luau**, approx 20 segments for rounded corner. **No successful execution reported**. Keep storage doorway/aisle/stairs accessible.
- East dropoff and customer-services zone: dedicated finishes only; not yet furnished in reports.
- Storage (~40.5×27.5), Service (~40.5×27.5) and giant Sorting Hall (~328×93) have no reported substantive shelving/conveyors/equipment yet. Service room walls are only ~12 studs high and open above.

## Floor 2 implementation snapshot
### West Café
- Dedicated terracotta flooring, dark bronze frames; other shared walls/slabs protected instead of forcing paint.
- Walnut counter with cream stone top and bronze trim, service orientation toward customer entry; later machine set, dual-group espresso machine scaled to **60%** (reported height **1.58 studs**, compared with 5.97-stud barista), grinder and cup rack.
- Four round walnut customer tables and **eight high-quality Creator Store curved cream-upholstered chairs with bronze legs** replaced crude Part-built chairs. Imported scripts removed.
- Six warm recessed lights, three bronze pendant counter lights and four small seating spotlights; feature wall warm ivory plaster with two walnut-slat runs, bronze trim, **~40-stud central empty area reserved for future PARCEL CAFÉ branding**.
- Earlier top-wall/header gaps were repaired using matching infill.
- A primitive R15 café barista was installed, looked blocky in user screenshot, and was rejected as a visual approach. A later removal was proposed but **not confirmed executed**.

### West Lounge
- Light oak room-specific flooring; initial small oak patch was extended to a long narrow L-shaped open lounge zone.
- Work first added two sofa/armchair/coffee-table seating groups. User decided this overcrowded the narrow strip and explicitly removed **Group 2 (Sofa 2, Armchair 2, Coffee Table 2, Side Table 2)**. **Group 1 only** remains. Preserve corridor/stair access.
- Mesh cream sofas/sage chairs, small tables, plants/art and warm lights; don't repopulate freed area without new owner instruction.

### East Offices (two rooms)
- Office 1 (33×37): two individual workstations, ergonomic chairs, computers and cabinets.
- Office 2 (36×37): executive workstation and visitor seating, furnishings, plants and lights.
- Their six partitions were extended to reach ceiling at local Y=42.80 after owner identified large gaps.
- Four solid office-frontage sections were replaced with **ten equally divided floor-to-ceiling glass panels**, slim matte charcoal frames. Owner approved current tinted glass; **do not lighten tint** unless instructed.
- Both 14-stud entrances fitted with physical **double-leaf automatic hinged glass swing doors** (not sliding doors). Work reports avatar tests from both sides and ~**1.7°** damped spring rebound. Exterior/office furniture preserved. Visual/functional multiplayer QA outstanding.
- Façade other-glazing horizontal/gable gaps repaired on Floor2/Floor3 roofed areas; ground-level glazing reportedly needed no change. Intentional unroofed screen separations remain unresolved.

## Floor 3 implementation snapshot
### West Control Center
- Graphite dedicated floor, muted navy trim, four charcoal mesh workstations, chairs, **eight monitors**, keyboards, static wall operations display, lighting. Work reported **16 avatar waypoint passes**.
- Four wheeled office chairs made unanchored pushable assemblies with welds/physics stability, subject to gameplay observation.

### West Meeting Room
- Warm walnut floor, conference table **20×6**, eight upholstered chairs, wall presentation screen, professional warm ceiling lighting. Table actually centered at **(-140,47.5)** local; **15 avatar waypoints** reported passed using only east entrance.
- Eight chairs converted to physically pushable rolling/stable assemblies.
- South opening blocked by stairwell guard with no support beyond. Do not turn it into a travel route unless separately redesigned and tested.

### East Manager's Office
- Dark walnut floor, ivory sill, charcoal framing, bronze trim; expansive office (88×37 dedicated floor) holds an L-shaped executive desk, computer, storage, plants, artwork and cream private lounge.
- Visitor-chair pair was moved repeatedly based on owner screenshot feedback; last Work report says equal **2.4-stud** desk clearance, centered across main front surface and no return overlap.
- Terrace access lane X106..111 should remain free. Owner screenshots showed room layout but did not fully prove every reported clearance; avoid further polishing unless clear issue.

### Open Terrace
- Sandstone-grey textured outdoor floor, cream structural border and charcoal rail caps, existing glazing intact. No outdoor furniture yet.

## Functionality and issues
- Work repeatedly reported in-game avatar passage for stairs, lobby paths, doors and room access. **These are third-party Work reports**, not this vault's direct verification.
- In the owner screenshot, some keyboards appeared backward; Work checked eight from seated perspective and claimed all were oriented properly; owner did not supply a contrary final in-game test. Leave as disputed/needs player-perspective visual check rather than secretly rotating.
- Large opaque wall overlays and old glass gaps previously looked cheap and were repaired with office glass/headers. Do not undo later approved glass.
- West Pickup L-counter is currently the next planned HQ install, not an established built fixture.

## Styling/technical constraints
- Preserve brick-and-cream external identity, modern atrium, transparent glazing, open central circulation, wing/stair access and sorting bay paths.
- Flooring and walls often share structural Parts with other rooms: recolor only independent room finish Parts or add truly flush safe overlays where approved.
- Furnish with polished meshes, not obviously primitive mannequin/chair geometry; maintain 5-stud pedestrian routes, larger parcel-cart spaces.
- For new scripts, transform building-local positions through the current building pivot/CFrame and verify asset scale/pivots before deleting old assets.
- Do not assume an in-chat attachment filename constitutes a file that Work can see; verify before instructing execution.
