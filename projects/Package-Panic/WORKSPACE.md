# Package Panic — Workspace, Tools & Asset Map

**Documented 2026-11-12.** These are owner/Work-reported tools and assets, not independently audited local Roblox source. **This GitHub vault is NOT the game source repository.**

## Environment and roles
| Tool / context | Purpose | Access / evidence |
|---|---|---|
| Roblox Studio (version not given) | Game place editing, Luau execution, mesh imports, avatar/collision tests | Owner uses; Work reports interactive tests; direct access not available in this chat |
| Luau / Roblox APIs | Architecture, controlled placements, behavior and game systems | Custom scripts written here and executed by Work |
| ChatGPT Work — Sol Medium | Routine install, bounded geometry changes, avatar checks | Owner preference; save costly broader reasoning for harder tasks |
| Astra / advanced Work | Occasional complex design | Use sparingly; no standing permission to spend credits |
| Higgsfield Tripo 3D | Generates textured GLB geometry | Existing barista artifact generated; 12.5 credits spent in previous discussion |
| Higgsfield Meshy rigging | Possible future skeletal rigging | Not used/approved for any new paid job |
| Roblox Avatar Setup | Attempt to turn a suitable imported raw body into Development Avatar/R15 | **Success** on second test in a verified private experience; functional R15 animation passed, visual jump quality not yet acceptable |
| Roblox Creator Store | Polished furniture/houses, imported mesh assets | Model and script safety review required |
| Blender (optional) | Mesh rig/weight cleanup when needed | Not confirmed installed in owner environment |
| This GitHub vault | Persistent decisions, measurements, asset provenance and project roadmap | Connected, readable/writeable for authorized docs only |

## Locations and systems
| Item | Location | Validation |
|---|---|---|
| Live Roblox game / place | Package Panic V3 in Roblox Studio | Place ID and local .rbxl/.rbxlx path NOT supplied; not accessible through GitHub |
| Game source repository | Unknown / not identified | Do not call Ai-dev-vault the Roblox code repo |
| Vault project folder | projects/Package-Panic/ | Created under haiderkhan85855-coder/Ai-dev-vault main |
| V3 island center | World X16000, Z0 | Owner-reported previous design |
| HQ foundation origin | World (16000,15.71875,1100) | Earlier structural survey / owner reports |
| HQ coordinate system | Building-local +X east / +Z south; rotated relative to world | Owner-supplied surveys; use local transforms for any script |
| Detached tower temporary center | World X15800.736, Z938.139 | Work report; subject to relocation |
| Tower permanent location | Not decided | Must not infer final placement |

## Original / imported asset references
| Asset | Identifier / source | State |
|---|---|---|
| Large suburban house model | Creator Store asset ID 104309576924248 | Reported used for row of five homes; inspect individual imported scripts before trusting |
| Grand Parcel Exchange main sign | Custom PNG uploaded as Roblox image/decal | Installed per Work; numeric Roblox asset ID not recorded here |
| HQ reception queue | GPE_Reception_Queue_Refined_V2.luau | Work reported V2 executed, upright cylinders + avatar route passed; prior queue removed |
| West Pickup curved service counter | GPE_West_Pickup_Curved_Counter_V1.luau, with layout preview PNG | Prepared in chat; **not proven executed**; no verified persistent path in this repo |
| Café R15 barista from primitive rig | PackagePanic_ParcelCafe_Barista_R15.luau | Installed per Work, screenshot owner judged blocky; do not reuse as approved character look. Removal not independently verified |
| Higgsfield barista textured GLB | Generation c79e4c5e-30c7-4f24-9d3e-d75c7ffcdea5 (Tripo 3D) | Original mesh preserved; generated test-place rig at **`Workspace.Barista_R15_Source_autosetup`**, functionality passed; not in main game |
| Third-party mesh furniture | Creator Store imports for chairs/sofas/desks/plants | Numerous reported placements; exact asset IDs/license details not all recorded |
| Meadow Grand Arena court/shop materials | Luau-built architecture, shops QuickStop/Rush Café/Victory Gear | Owner/Work reported; no complete source manifest here |

**Do not treat filenames above as guaranteed local paths or accessible files.** Several were created as conversation attachments in earlier sessions, and have not been independently transferred to the vault. Do not re-upload binary models or private/proprietary assets without appropriate authorization.

## Operating procedure
1. Read [README](../../README.md) and [AGENTS](../../AGENTS.md) from vault, then this project's MASTER/DECISIONS/ROADMAP/BLUEPRINT/WORKSPACE, and location-specific details.
2. For Roblox edits, confirm the currently open place and model scope. A vault note does not grant permission or access to the user's machine.
3. For architecture, obtain precise building-local measurements, identify shared Parts and walkways, plan before scripting. Prefer producing code here and Work executing it, rather than asking Work to invent design from a vague sentence.
4. For assets, check source/license and executable scripts; remove unwanted imported scripts; inspect mesh scale, material, pivots and orientation.
5. Verify with player-scale walkthrough and screenshots; avoid calling a blank screenshot visually inspected. Preserve original setup or rollback newly added model if test fails.
6. For character work, use the **private test experience**. Preserve `Workspace.Barista_R15_Source_autosetup`; Work created `Workspace.Barista_MotionPrototype` for experimentation. Background Studio cannot access GUI Animation Editor FBX import or retarget controls; no Quaternius FBX clips or graph installed. Four Roblox Rthro R15 clips were **successfully script-loaded** via Animator on duplicate, but arm poses appear unnatural in sampled frames. Matched walk/run on a stock R15 dummy **confirmed barista-specific unnatural arm placement**; the subsequent read-only inspection found **reversed shoulder signs on torso-local X** compared with standard R15, despite matching joint names and neutral attachment rotations. Follow-up established arms are anatomically correctly labelled, but face local +Z vs root/torso forward −Z (180° reference mismatch). **Work background Studio lacks Adaptive Animation GUI; no fix performed**. Work subsequently created `Workspace.Barista_FrontAlignment_Input` but **Manually Align Front blocked** (world +Z face vs required −Z, GUI unavailable). Work created `Workspace.Barista_FrontCorrected` and rotated 180°; checked face direction was approximately **world +X**, so STOPPED without rigging. Original raw GLB was side-facing rather than assumed +Z. Further rotation now mathematically maps previously approximate +X facing to world −Z; **3D captures blank** so face not visually verified. **No new rig or test**. Next propose numeric transform check and one auto-rig attempt on `Workspace.Barista_FrontCorrected` only if consistent; inspect numeric arm mapping, owner handles visual QA. Friend's Blender PC fallback if background auto-setup still fails orientation. Jump/fall visual comparison and detailed skin stretching remain unverified due blank captures. Main game and GLB unchanged.
7. Only update vault docs on a meaningful confirmed change; do not silently mutate unrelated files or production code.

## Unverified / missing
- Roblox place ID, .rbxl path, Studio exact version and any Rojo/Git source linkage.
- Whether scripted office automatic doors and movable chairs behave identically in multiplayer.
- Which exact imported furniture models and licenses are used across HQ.
- The current visual state of updated reception V2 after Work's blank capture problems.
- Why the successful auto-rig jumps with T-Rex-like arm/leg posture (animation track vs joint orientation vs skinning). Whether the old mannequin remains in the café.
- Current file access paths for past Luau/PNG attachments and whether West Pickup counter was actually deployed.
- Avatar rigging/asset-body compatibility, client performance and final main-character customization requirements.
