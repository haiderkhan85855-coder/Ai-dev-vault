# Package Panic — Living Project Handoff

**Snapshot:** 2026-11-12 (Asia/Karachi). **Evidence:** owner conversation, Roblox Studio screenshots, and user-pasted ChatGPT Work reports; **not** a direct audit of the live Roblox place or its scripts. **Source repository / place ID / current Studio file:** not supplied or independently inspected. Do not infer a GitHub source-code repository.

**How earlier difficulties were approached:** [WORK-LOG.md](WORK-LOG.md) captures meaningful attempted solutions, failures, verification and lessons. Consult it before repeating old trials; use this MASTER and DECISIONS for latest current state.

## Vision and status
Package Panic is an original Roblox delivery/racing game set on a large island, with playable districts, public buildings, logistics facilities, interactive spaces, and future parcel-delivery gameplay. The project is presently in **world-building and interior/character prototyping**, not a validated gameplay MVP or released game.

The live build is referred to as **Package Panic Island V3**. Older V1/V2 islands must be preserved. New island (owner-reported) is approximately **4,200 × 3,192 studs**, centered at world **X=16,000, Z=0**, with terrain from roughly Y=4.5 to Y=180.6. A mountain occupies the northeastern area. Six districts are a planning direction, **not six completed districts**.

## World areas
### Mailbox Meadow (northwest residential district)
- Approximate center **X=14,720, Z=-830**; magenta marked boundary, 66 perimeter markers, and 19 plot/pad positions; some pads may lie beyond the intended boundary.
- Residential building work includes multiple houses and a row of five full-sized, differently painted Beautiful Suburban Houses using Creator Store asset ID **104309576924248**. Their entries were fitted with hinge-based doors and reported avatar-accessible. Imported fan scripts were reviewed and left disabled. Some houses and residential plots remain unfinished.
- **Meadow Grand Arena:** near world **X=14,750, Z=-780**, building **185 × 145 studs** within a roughly **230 × 190** plot, south entrance. Basketball court with east/west hoops and navy/honey finishes; two-story wraparound viewing gallery above a double-height court, internal stairs, upper shop units: **QuickStop**, **Rush Café**, **Victory Gear**. Shop identities/finish directions were approved; detailed furnishing and broader district infrastructure are not fully complete.
- Preserve existing built structures and owner-approved gallery/court layout when working elsewhere.

### Parcel Central / Grand Parcel Exchange
- **Grand Parcel Exchange** is the large logistics headquarters near the southern island area, foundation centered at world **X=16,000, Z=1,100**, footprint **330 × 210 studs**, reserved plot approximately **450 × 330**. South-facing main public entrance; north-facing sorting/loading side. Its internal geometry uses **building-local +X east, +Z south**, but the entire building is rotated relative to world axes.
- Multi-level brick/cream/charcoal/glass architecture: public atrium and wings, huge rear sorting hall with four loading bays, second-floor galleries/café/lounge/offices, third-floor control center/meeting room/manager's office and open terrace. Roof sections include industrial sorting roof, glazed atrium gable and office roof pieces; terrace intentionally open.
- Main headquarters entrance has a custom PNG **Grand Parcel Exchange** sign (user reported uploaded and Work installed) without needing blocky letter geometry.
- All three levels have **shared-area paint/floor finish passes**; several individually themed rooms have been furnished. Refer to [GRAND-PARCEL-EXCHANGE.md](GRAND-PARCEL-EXCHANGE.md) and [GEOMETRY.md](GEOMETRY.md) for authoritative measured local bounds.
- **Current ground floor:** reception desk, queue and waiting furnishings reported installed. A custom corrected **reception queue V2** passed Work's upright-post, belt and avatar-route tests and replaced the prior queue. Decorative ivory/walnut/bronze backdrops added. West pickup/returns was measured, and a custom curved counter script was prepared; **no execution result yet**.
- **Floor 2:** café with service counter, 4 tables, 8 imported upholstered chairs, espresso machine scaled to 60%, grinder/cups, lights and left feature wall; lounge with light-oak extended finish and **one remaining** seating group (second group removed); two east offices with separate workstation layouts, full-height glass frontage and functional auto-swinging double glass doors.
- **Floor 3:** Control Center with 4 workstations/8 monitors, Meeting Room with 8 conference chairs, Manager's Office with executive workstation and private lounge. Work reports 12 control-center/meeting chairs made physically pushable. The separate rooftop terrace is sandstone-grey/cream/charcoal finished. Manager's visitor chairs were adjusted by Work. Real-world visual quality and all functional behaviors should still be checked in Studio, not accepted solely on Work's reports.
- Some architectural details remain under review (e.g. an inaccessible south Meeting Room opening, unroofed Floor 3 glass-screen separations), and Work's screenshots sometimes returned blank.

### Detached Grand Parcel Exchange clock tower
- Was originally attached to HQ; expanded to **48 × 48 studs**, **320 studs above foundation**, hollow interior approximately **42.5 × 42.5 studs**.
- Existing spiral was replaced with **six 11-stud-wide straight switchback flights** and U-turn landings, **ground to Floor 3 only**; repeated avatar passage tests reported successful.
- Complete **516-Part** assembly moved intact to a **temporary** location, world center **X=15,800.736, Z=938.139**, approximately 35 studs from the main building. This is **not** the approved permanent site.
- Four clock faces, roof and exterior moved with tower. Ground threshold now lies below natural grade; upper Floor 3 entrance no longer connects to HQ; these issues are **deliberately unresolved pending permanent placement**.
- The HQ attachment façade was repaired on all three floors with Work-reported geometric/walk tests. Existing trimmed foundation pieces must **not** be merged back into a single oversized MainFoundation Part.
- Future possibility: stairs or elevator to observation chamber near summit, jump gates/skydiving gameplay; **not yet implemented or approved for immediate construction**.

## Current character and asset direction
- Prefer **polished mesh assets** for chairs, furniture and characters over blocky primitive-only silhouettes. Use Luau for deterministic geometry, gameplay and installation when effective.
- An early scripted R15 café mannequin looked blocky and was rejected as a visual standard; do not repeat that approach for human characters.
- One original **Higgsfield Tripo GLB barista** was generated (12.5 credits, generation ID `c79e4c5e-30c7-4f24-9d3e-d75c7ffcdea5`). Its **original asset remains a textured mesh**, but Roblox Auto Setup has now produced a **functional test-place R15 rig**, not yet an approved polished player character. Owner suggested testing it as a **temporary main character** while considering a reusable future base body with modular clothing/hair/skin.
- An initial **unsaved-place** Avatar Setup attempt failed due to cloud timeout/missing universe; a **second attempt in a verified private test experience succeeded**, creating `Workspace.Barista_R15_Source_autosetup`. Work reports functional animation success but visual quality is still open; owner describes an unnatural T-Rex jump. Future modular base character/customization remain planned, not built.
- **Never initiate credit-spending Higgsfield generations without explicit approval and a cost quote.** A prior unapproved generation prompted this rule.

## Working method / acceptance
- Be a rigorous collaborator: do not simply approve a Work report. Measure available space first; design around real local coordinates; use complete Luau scripts for carefully scoped work when useful; have Work install/test.
- Review owner screenshots for scale, floor coverage, obstruction, glass/header continuity and quality. Distinguish *Work reported test pass*, *owner screenshot seen*, *owner approval*, and *independently inspected source*.
- Prefer compact, precise prompts and efficient **Sol Medium** execution for routine tasks; avoid repeated room-by-room micro-tasks, broad scans or long reports. Astra is reserved for difficult work where warranted.
- One bounded change per execution; preserve other structures; remove unsafe scripts from imported Creator Store assets; use realistic avatars to test circulation.
- For building work, preserve local coordinates; do not assume building axes align to world axes. Do not invent downloadable asset/script paths, IDs, verified dimensions or tests.

## Last checkpoint and next step

**Second R15 Work test (2026-11-12, owner-provided report):** In a verified **private Roblox test experience**, Avatar Setup succeeded on a single attempt. Generated rig: `Workspace.Barista_R15_Source_autosetup`. Idle, walk, run and jump **functionally passed**; Work reports all **15 joints articulated**, character remained upright, and landing was correct. **Visual deformation quality was not validated by Work**. Owner separately described jump as **'T-Rex-like'** (unnatural-looking posture); the visual issue is real user feedback, but its cause remains undiagnosed. Original mesh preserved, main Package Panic game unchanged; Work stopped in Edit mode. **Next action:** compare jump on custom rig against a standard R15 rig using same animation, inspect pose/joint orientations and skinning before editing. No extra Higgsfield credits or main-game changes.

**Latest Work motion attempt:** Created `Workspace.Barista_MotionPrototype`, preserving original rig. FBX Animation Editor and retargeting UI are not exposed through the background Studio connection; **no Quaternius clips or graph installed, no visual motion comparison yet**.

**2026-11-12 owner-supplied Work test:** All four Roblox-owned Rthro R15 animations (walk `2510202577`, run `2510198475`, jump `2510197830`, fall `2510195892`) loaded and animated joints on `Workspace.Barista_MotionPrototype`. Walk/run moved the rig and jump rose/landed. Inspected sampled poses showed **limbs remained attached**, but **arms were noticeably behind torso in walking/running** and **hands strongly forward in jumping/falling**. Full-frame deformation/visual quality not established; **no diagnosis yet** of whether source clip styling or rig retargeting/T-pose. Original `Workspace.Barista_R15_Source_autosetup` and main game unchanged; Work stopped in Edit mode. **Next bounded diagnostic (proposal):** apply the *same* Rthro clips to a stock Roblox R15 dummy alongside the duplicate in the private experience, compare key poses from matching front and side views, report differences without editing bones or animation assets. No need to assume Blender yet.

**Current immediate next action (suggested):** run **side-by-side matching Rthro clips** on `Workspace.Barista_MotionPrototype` and a standard R15 dummy in the existing private test place. Record matched front/side sampled poses. No edit to original/model, no paid tooling or main-game change.

**Other pending HQ work:** West Pickup/Returns was surveyed and curved L-counter V1 Luau drafted, but actual installation remains unreported.

**Latest comparative Work report (2026-11-12):** Side-by-side playback at matching walk/run moments shows barista hands clustered behind the back versus stock R15's more natural arm swing. Both legs move; no detached limbs seen at sampled scale. Fine skin stretching cannot be ruled out. Studio captures turned blank **before** jump/fall visual comparison. Original rigs/main game unchanged; playtest stopped. This suggests a **barista-specific arm setup/retargeting issue**, not proof of a particular bone-weight defect. **Current next test:** read-only audit of shoulder/elbow joint alignment, mapping and reference/T-pose on `Workspace.Barista_MotionPrototype`; compare with standard rig, report exact mismatches. No new generation, Blender, main-game edits or rig modification without diagnosis.
