# Package Panic — Problem & Action Log

**Created:** 2026-11-12 (Asia/Karachi). **Evidence:** owner statements, conversation images and user-pasted ChatGPT Work results; **no direct current Roblox Studio/place/source audit in this GitHub review**.

This log records **how we approached meaningful tasks, failures, and fixes**. Historical mistakes are here for learning, **not active instructions**. For latest approved decisions and next action, read [DECISIONS](DECISIONS.md), [MASTER](MASTER.md), [ROADMAP](ROADMAP.md) and [BLUEPRINT](BLUEPRINT.md).

## Quick index
| ID | Topic | Outcome | Verification level |
|---|---|---|---|
| [PP-001](#pp-001-world-geometry-and-scoped-build-work) | Island/HQ scope and geometry | Working convention; construction reported | Owner design + Work-reported surveys |
| [PP-002](#pp-002-imported-house-scripts) | Imported house scripts | Disabled to reduce risk | Work-reported, not source-inspected here |
| [PP-003](#pp-003-reception-queue-cylinder-orientation) | Reception queue posts sideways | V2 reported fixed | Work tests; final visual review open |
| [PP-004](#pp-004-detached-clock-tower) | Detached HQ clock tower | Temporarily moved; final siting open | Work-reported part count/avatar tests |
| [PP-005](#pp-005-higgsfield-credit-spend) | Unexpected Higgsfield credit use | Safeguard established; not reversible | Owner-confirmed cost |
| [PP-006](#pp-006-r15-avatar-setup-universe-error) | R15 setup timeout in unsaved place | Resolved by private test experience | Work-reported successful rerun |
| [PP-007](#pp-007-fbx-animation-import-tool-blocker) | External FBX import unavailable | Workaround identified, not same FBX clips | Work confirmed tool limitation |
| [PP-008](#pp-008-native-r15-clips-and-awkward-arm-poses) | Barista-specific arms + reversed torso-local shoulder X | Measured mismatch; corrective Studio trial **not yet performed** | Work-reported transforms; animations/visual QA incomplete |
| [PP-009](#pp-009-hq-west-pickup-curved-counter) | West Pickup counter design | Script prepared; install unverified | No execution report |
| [PP-010](#pp-010-barista-faces-opposite-the-rig-forward-axis) | Source orientation and front-alignment | Corrected R15 rig passes functional tests; visual QA outstanding | Work-reported joint metrics and movement |
| [PP-011](#pp-011-barista-as-playable-startercharacter) | StarterCharacter player spawn | **Saved as private Roblox version 15**, playtest passed | Work spawn/motion test + saved-version report; owner visual QA pending |
| [PP-012](#pp-012-quaternius-import-compatibility-gate) | Quaternius external animation import | GUI/manual FBX test required; no clips yet | Public docs and GitHub only; no R15 import test |

## PP-001: World geometry and scoped build work
- **Goal / symptom:** Build a very large Roblox island with accessible facilities without scripts drifting into wrong areas or ruining existing structures.
- **Approach:** Preserve older islands; build V3 in separate coordinates; do read-only local-room surveys first; use **building-local +X/+Z** for the rotated Grand Parcel Exchange rather than assuming world axes; protect walking routes, shared slabs and openings.
- **Actions:** Owner approved V3 centered near world X16000/Z0, Meadow Arena, and Grand Parcel Exchange 330×210 around world X16000/Z1100. Work surveyed rooms and repeatedly tested circulation as building work progressed.
- **Result:** Large structures and many interiors are reported implemented; not a verified completed gameplay loop.
- **Verification / limits:** Historical owner screenshots and Work reports, not a live place/source audit; exact measured geometry in [GEOMETRY.md](GEOMETRY.md).
- **Lesson:** When a model is rotated, script with the actual model pivot/CFrame; survey before placing and preserve protected geometry.
- **Status:** Ongoing; inspect current place before future edits.

## PP-002: Imported house scripts
- **Goal / problem:** Creator Store houses introduced unknown preexisting scripts.
- **Approach / action:** The owner and Work used Creator Store house asset `104309576924248`, then disabled the imported fan/rotation scripts while retaining usable geometry and working entrances.
- **Result:** Five differently recolored large homes and hinge-based door work reported in Mailbox Meadow.
- **Verification:** Work reports; scripts not independently audited in this vault session.
- **Lesson:** Imported models are not automatically safe. Check executable contents; disable/remove functionality that is unneeded rather than blindly running it.
- **Status:** Reported addressed for these imports; other imported assets still require inspection.

## PP-003: Reception queue cylinder orientation
- **Goal / symptom:** Replace an awkward reception queue with refined barriers.
- **First attempt:** Custom `GPE_Reception_Queue_Refined.luau` generated cylinder posts and bases that appeared **sideways**.
- **Diagnosis / approach:** The Roblox Cylinder Part's length follows its **local X axis**, not Y. Instead of rebuilding the whole lobby, remove the failed queue model and correct orientation.
- **Second attempt:** `GPE_Reception_Queue_Refined_V2.luau` reportedly placed upright cylinders and belts and preserved reception circulation.
- **Result:** V2 installed, old queue removed per Work.
- **Verification:** Work reported vertical-post/belt checks and avatar-route passes; **owner's final V2 screenshot is still not documented**.
- **Lesson:** Transform/part-axis assumptions are high-risk for procedural props; test orientation and collisions immediately.
- **Status:** Functionally reported resolved; visual sign-off open.

## PP-004: Detached clock tower
- **Goal / problem:** The headquarters tower became oversized/cumbersome attached to the building; the owner directed that it be separate.
- **Approach:** Keep the completed tower assembly intact, relocate rather than regenerate, preserve its four faces, roof, and six switchback stair flights, repair former attachment without replacing trimmed foundations.
- **Action / reported result:** **516 parts** moved as one assembly to **temporary** world X15800.736/Z938.139, 48×48 footprint and 320-stud tower height. Ground→Floor3 switchback avatar tests reported passed. HQ façade repaired.
- **Verification:** Work-reported move, geometry and avatar tests; permanent site never approved.
- **Open:** Current temporary entry is below grade and former upper connection no longer serves the HQ. **Do not terrain-fix or move permanently** until owner picks site.
- **Lesson:** A successful relocation can intentionally leave later site-access work unresolved; don't claim the entire tower complete.
- **Status:** Partial (temporary position achieved; final siting/access open).

## PP-005: Higgsfield credit spend
- **Goal / problem:** Generate a realistic/stylized Roblox-ready character; a barista GLB was generated **before explicit consent to spend credits**.
- **Action / confirmed cost:** Tripo 3D generation ID `c79e4c5e-30c7-4f24-9d3e-d75c7ffcdea5`; reported balance 106 → 93.5 (**12.5 credits consumed**). User objected to unauthorized charge.
- **Resolution / decision:** Reuse existing barista for a **temporary prototype only if compatible**; **never initiate future paid Higgsfield generation/rigging without quoted cost and explicit approval**.
- **Verification:** Service balance/record checked in prior discussion; result not reversible by documentation.
- **Lesson:** Access to a creative tool doesn't imply spending authorization.
- **Status:** Safeguard active; paid generation already happened.

## PP-006: R15 Avatar Setup universe error
- **Goal:** Convert generated, unrigged barista GLB to playable R15 without using Higgsfield credits or touching the main game.
- **First attempt / symptom:** Roblox Avatar Setup in an **unsaved** test place failed: `importFromAvatarAutoSetupJobAsync: HTTP error Timedout status 200` and `Place universe not found`. No rig or movement tests; **not evidence of bad GLB**.
- **Approach:** Save/publish a **separate private test experience** with valid Place/Universe ID, then retry same asset once.
- **Second attempt / result:** **Succeeded**. `Workspace.Barista_R15_Source_autosetup` created; Work reported idle/walk/run/jump and **all 15 R15 joints** articulated; upright landing passed.
- **Verification:** Work-reported functional tests, not independent whole-frame mesh-deformation inspection. Owner noted **T-Rex-looking jump**; artistic/retargeting problem remains.
- **Lesson:** Treat cloud and missing-universe errors as environment candidates before declaring the model defective; retry under valid server-side conditions.
- **Status:** Functional rigging resolved; visual polish open.

## PP-007: FBX animation import tool blocker
- **Goal:** Reuse better ready-made motion (Quaternius Universal Animation Library) and Roblox Animation Graph reference without hand-authoring a controller.
- **Approach:** Preserve original R15 and duplicate into **`Workspace.Barista_MotionPrototype`** in private test experience.
- **Attempt / blocker:** Work could consult reference docs, but its **background Studio connection did not expose Animation Editor FBX import/skeleton-retargeting controls**.
- **Result:** No Quaternius FBX clips or Animation Graph installed; **no external FBX visual test**. This does **not** establish that Blender is mandatory or that the rig is incompatible.
- **Workaround:** Try published native Roblox R15 animation assets via `Animator:LoadAnimation` (tested separately in PP-008).
- **Lesson:** When GUI controls aren't accessible to an automation agent, seek supported script APIs and low-cost assets before forcing a more complex external editor.
- **Status:** External FBX route blocked via this automation interface, not globally ruled out.

## PP-008: Native R15 clips and awkward arm poses
- **Goal:** Determine whether quality problems persist beyond the default T-Rex-like jump, without Blender/FBX.
- **Action:** Work loaded native Rthro R15 animations on **`Workspace.Barista_MotionPrototype`**: walk `2510202577`, run `2510198475`, jump `2510197830`, fall `2510195892`.
- **Result:** All four loaded and moved joints. Walk/run moved the rig; jump lifted and landed; **limbs stayed attached in sampled views**. Arms were noticeably **behind body during walk/run**, while jump/fall moved hands **strongly forward**.
- **Verification:** Work-reported sampled-pose views only; natural full-frame deformation, animation transitions, game-playability and cause of odd arms remain unverified. Main game and source rig unchanged.
- **Hypotheses, not findings:** Rthro pose style, avatar joint/retarget mapping, rest-pose mismatch, or skinning can all contribute; do not blame Blender absence or a particular joint yet.
- **Follow-up test (2026-11-12):** Work compared the barista duplicate with a stock R15 dummy **at matched walk/run animation moments**. **Barista hands clustered behind the back**, whereas the stock dummy's arms stayed near expected swing positions. Both legs moved; proportions differ. No obvious detached limbs at sampled scale; **fine mesh stretching unverified**. Captures became blank before jump/fall comparison, so those visual results are **unverified**. Playtest stopped; original rig and main game unchanged.
- **Inference (not proven cause):** Walk/run arm problem appears **barista-specific**, narrowing suspicion to shoulder/elbow setup, arm axes, reference T-pose or retargeting; cannot yet distinguish joint configuration from skin weights. The Rthro clip alone is unlikely to explain the difference.
- **Joint-inspection update:** **2026-11-12 read-only joint inspection (owner-supplied Work report):** Relative to torso local X, barista shoulders are left **+0.196**, right **−0.188**, whereas standard R15 shoulders are left **−0.999**, right **+0.999**. Shoulder/elbow names, connected parts and attachment names match expected R15; attachment rotations reported neutral. At matching Rthro walk/run frames, shoulder transforms differed around **54°** with substantial elbow differences, while waist/legs were close. Barista contains `InitialPoses` but no `HumanoidRigDescription`; the standard comparison rig also lacked that description; place retarget setting Default. **Inference, not proof:** left/right placement is mirrored in torso-local X; may indicate opposite facing axis, incorrect joint mapping or unsuitable reference pose—not automatically invalid skin weights. No rig/settings altered. **Owner now prefers an attempted fix rather than another repeated read-only cycle. Proposed next execution:** check facing axis on the **existing duplicate** and use supported Studio Adaptive Animation joint mapping/T-pose correction **only where actual discrepancy is confirmed**, apply one reversible adjustment, then test walk/run (jump/fall if captures allow). If Studio UI unavailable, stop and report exact blocker. **Do not blindly invert shoulder offsets, change original, or use paid generation**. Blender on friend's PC remains fallback if skin weights/editing outside Studio is truly needed.
- **Next:** On duplicate only, compare forward axis and map/pose using supported Studio tools, apply smallest reversible evidence-backed correction then test. Owner requested moving beyond read-only diagnosis; edit **not yet performed**.
- **Lesson:** An animation can load and pass basic movement tests while looking wrong. Test **visual quality separately**.
- **Status:** Functional animation integration passed; barista-specific walk/run arm-pose defect **partially isolated**, root cause not yet identified; jump/fall and fine skin deformation visually unverified.

## PP-009: HQ West Pickup curved counter
- **Goal:** Follow owner's sketch for a long L-shaped curved counter fitting West Pickup/Returns, without blocking storage or stairs.
- **Approach:** Read-only survey main service strip **local X-164..-66 / Z29.75..57.87**; plan around Storage doorway, staff aisle, cross-aisle and stair route. Prepare a targeted Luau/preview for a curved left return.
- **Action:** `GPE_West_Pickup_Curved_Counter_V1.luau` and a layout preview were reported prepared in a prior chat.
- **Result / verification:** **No execution or in-place visual/route test reported**. The artifact filename doesn't guarantee the bytes are still available in this session.
- **Next:** Confirm actual script file access; install/test only as an approved bounded HQ change.
- **Lesson:** Planning + script creation is **not** deployment.
- **Status:** Prepared, unverified implementation.


## PP-010: Barista faces opposite the rig forward axis
- **Problem:** Rthro walk/run clips make barista arms swing unnaturally behind back while standard R15 dummy behaves more naturally.
- **New evidence:** Her left and right arms are **anatomically labelled correctly**, and the face points **torso-local +Z**, while the torso/root's forward vectors point **−Z**—a **180-degree mismatch**. Previously observed reversed X signs at shoulder joints do **not** prove left/right arm swap.
- **Interpretation:** An incorrect visual-forward/reference orientation is a strong candidate for the animation retargeting mismatch, **not a proven sole cause**. Joint names, connected parts and attachment names matched standard R15; neutral attachment rotations also reported. `InitialPoses` exists, no `HumanoidRigDescription` observed; absence alone was not established as fault.
- **Attempt/blocker:** Work was asked to correct alignment in Studio but background connection **could not access Adaptive Animation joint-mapping or T-pose GUI tools**. No correction or repeat animation test was executed; rigs and main game unchanged.
- **Next practical route:** Keep original source and current functional rig untouched. On a **separate candidate** in the private test place, use Roblox Avatar Setup's **Manually Align Front** UI if user can perform brief manual interaction, then run Auto Setup/retest the existing R15 clips. Studio tooling docs explicitly say face detection can fail and support manually aligning front. If the Studio GUI route is inaccessible, consider **Blender on the friend's PC** to orient the source GLB and export a corrected copy, then auto-rig and compare. Do not blindly swap shoulder joints or edit only root orientation.
- **Subsequent attempt:** **Latest blocked front-alignment attempt (2026-11-12, Work reported):** Created `Workspace.Barista_FrontAlignment_Input` as an unrigged source copy. Background Avatar Setup's Manually Align Front option requires model already facing **world −Z**, while copied barista currently faces **+Z**; background Studio connection also lacks the GUI alignment control. **No rotation, re-rigging, or animation retest occurred; all original rigs/main game untouched.** Roblox's Avatar Setup specification states input character front should face world −Z. **Next proposed bounded test (not performed):** create another copy `Barista_FrontCorrected` and use supported Luau transform on its *unrigged MeshPart content*, preserving source/current rigs. Physically orient visible mesh face to world −Z (not just pivot); verify. If valid, try Development Avatar/Body auto-setup **once** with background tool and check Rthro motion, otherwise report exact blocker. Never blindly swap shoulder joints or touch production. Blender on friend's PC remains fallback if programmatic realignment cannot be respected by auto-setup.
- **Follow-up:** **2026-11-12 Work-reported orientation attempt:** Created `Workspace.Barista_FrontCorrected`, a copied unrigged barista model, and applied a 180° Y rotation. A visual world-axis check showed it faced **approximately world +X**, **not world −Z**. This revealed that the *raw source was side-facing*, contradicting the previous assumption that it faced +Z (which was established only relative to the earlier auto-rigged torso). **Work stopped before auto-rigging; no animation retest.** All originals and Package Panic main game unchanged. **Proposed next step (not yet executed):** because a +X facing vector rotated +90° about world Y becomes −Z, turn only the `Barista_FrontCorrected` unrigged copy an **additional +90° world-Y**, visually verify the face aims at −Z and retry auto-setup once only if verified. Preserve existing models; do not assume approximate visual vector is exact or simply rotate model pivot.
- **Follow-up:** **2026-11-12 Work follow-up (owner-supplied):** After the proposed extra rotation, Studio's 3D captures remained **blank**, even with viewport open. Work reports the new transform **mathematically maps previously observed approximate world +X toward −Z**; visible face direction has **not been verified**. Work stopped before R15 auto-setup. **No new rig or animation test**, `Workspace.Barista_FrontCorrected` remains in separate private test place, originals and main game unchanged. **Next proposed one-shot experiment (not performed):** do not retry blank screenshots. Check copied model's world transform and forward vector numerically; if consistent with −Z, attempt auto-setup **once on that copy only**, then compare arm joint/animation transforms to stock R15. Mark visual quality unverified for user review, and stop on any orientation or job blocker. Math alone is not visual evidence.
- **Latest successful attempt:** 2026-11-12 Work-reported corrected R15 result: `Workspace.Barista_FrontCorrected_autosetup` generated on first attempt in PRIVATE Studio test experience. Face attachment WORLD −Z; left/right shoulders follow R15 convention. Walk, run, jump movement and landing passed. Matched shoulder transforms differed 6.96–7.23° from standard R15 (prior ~54°); elbow 3.98–11.55° (prior ~32–88°). **Visual naturalness/mesh deformation still unverified**. Two asset-hash permission errors logged, connection to rig unknown. Original rigs and main game unchanged, stopped Edit mode. **Next:** owner inspect natural-looking motion in actual Studio viewport since Work captures blank; no Blender/promotion until visual acceptance.
- **Verification state:** Corrected R15 auto-setup, facing attachment, joint metrics and movement tested by Work. Visual quality and asset-hash errors remain unresolved.
- **Lesson:** Separate **visual anatomy facing** from **rig axis facing**. Mirrored joint coordinates may arise from opposite local forward orientation; fix source/reference alignment and revalidate before rewriting animation logic.

## PP-011: Barista as playable StarterCharacter
- **Problem:** Pressing Play spawned a generic Roblox avatar although the corrected R15 barista existed in Workspace.
- **Approach:** Roblox spawns player characters using StarterPlayer's `StarterCharacter` custom model. Test the corrected rig as a **copy** in the private place, preserving original source and prototype.
- **Action/result:** **2026-11-12 Work-reported playable barista checkpoint:** In the PRIVATE test place, copied `Workspace.Barista_FrontCorrected_autosetup` into `StarterPlayer` as `StarterCharacter`. Copy has `Humanoid`, `HumanoidRootPart`, **15 R15 joints**, and runtime animation script. Player actually **spawned as the barista**, not generic avatar; walk, run, jump and landing passed playtest. Original corrected rig preserved; Studio stopped in Edit mode; **main Package Panic game unchanged**. **IMPORTANT: StarterCharacter is an UNSAVED/UNPUBLISHED Studio edit**; save (or publish to existing PRIVATE test experience with owner's authorization) before closing, do not claim retained until confirmed. **Visual naturalness/mesh deformation not yet owner-approved**, and two earlier asset-hash permission errors have no known relation to rig. Next action: preserve test place edits, then owner visually review motion; no main-game integration yet.
- **Lesson:** Successful R15 setup in Workspace does **not** automatically make the model the player's avatar. Check the actual player spawn and runtime animation script; preserve unpublished Studio edits promptly.
- **Follow-up saved checkpoint:** **2026-11-12 private test-place save (Work report):** Saved **Package Panic — Barista R15 Test** to Roblox as **version 15**. Verified `StarterPlayer.StarterCharacter` exists with corrected R15 rig and **enabled animation script**. The test experience remains **private**; no public release. Earlier functional player tests passed (barista spawn, walk, run, jump, land). The original rigs and main Package Panic game remain untouched. **Still open:** owner visual approval of arm swing, jumping and fine mesh deformation, plus relevance of two earlier asset-hash permission errors. **Next:** owner manually playtest and visually inspect the saved private version; do not duplicate setup, resave or promote the barista to the main game without a new need/approval.
- **Status:** Functional private-place player test passed and **persisted as private version 15**. Visual quality still unapproved.

## PP-012: Quaternius import compatibility gate
- **Goal:** Replace temporary Roblox Rthro clips with actual Quaternius motion and Animation Graph transitions.
- **Research / blocker:** **2026-11-12 external animation import feasibility check:** Quaternius itch.io lists free Standard ZIP (15 MB), optional paid Pro ($9.99) and Source ($14.99); animation library offers directional locomotion but is designed for Godot/Unity/Unreal, NOT a confirmed native Roblox R15 animation pack. The contents of current free archive and any actual FBX clips could NOT be inspected or imported here. Roblox Creator docs describe Studio Avatar > Clip Editor > rig > ... > Import > From File for FBX, with Imported Rig root pose; Quaternius-to-R15 mapping is UNTESTED. Animation Graph requires already imported/published animation asset IDs; it does not itself perform retargeting. GitHub Cautioned/Blender-Animations-Plugin README confirms Blender+Studio add-on live-sync, not automatic Quaternius-to-R15 conversion; free GPL-3.0; latest v3.1.3 (2026-11-06). This chat has GitHub/browser read tools but NO private Roblox Studio GUI access; prior Work attempts also lacked GUI Clip Editor. NO clips imported, retargeted, graph installed or new avatar tested. Saved PRIVATE test v15 and main game untouched. Minimal manual step: download/extract free Standard ZIP, locate one actual walking/jogging FBX if available, in Studio PRIVATE test duplicate R15 rig and use Clip Editor > Import > From File > Imported Rig root pose, then preview/save only if valid. If files are GLB-only or mapping fails, a Blender retarget/export may be needed; inspect actual file/error first. No paid tools, invented clips/IDs or substitution of stock Roblox motions.
- **Lesson:** Downloading a pack, importing/retargeting one genuine clip, and building a blend graph are separate gates. Prove the import first.
- **Status:** Studio GUI/manual import required; no clip compatibility demonstrated.

## Maintenance
- Add a new ID for each significant task/incident. Update an existing entry for later outcomes on the same problem, preserving the brief sequence of failed/successful attempts.
- Don't turn the log into a replacement DECISIONS/ROADMAP. See [cross-project guidance](../../rules/PROJECT-PROBLEM-SOLVING-GUIDE.md) and [template](../../shared-resources/templates/PROJECT-WORK-LOG-TEMPLATE.md).
- Source code/models live in Roblox Studio or separately authorized storage, **not this GitHub documentation alone**.
