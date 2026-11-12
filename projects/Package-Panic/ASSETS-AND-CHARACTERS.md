# Package Panic — Assets, Luau and Player-Character Research

**As of 2026-11-12.** Owner-reported and chat-generated assets are listed for provenance and to prevent repeated purchases/work. This is **not** a binary storage folder or proof that files are accessible in a later chat.

## Script/design ledger
| Label | Purpose | Latest state | Where to get actual bytes |
|---|---|---|---|
| Grand Parcel Exchange sign | Custom PNG face and separate sign mounting script | Owner uploaded PNG; Work reported sign installed at HQ main public entrance | Original conversation artifact, not copied here. Roblox image asset ID not recorded. |
| GPE_Reception_Queue_Refined.luau | Replacement reception queue v1 | **Failed** cylinder orientation; new model deleted | Original chat attachment only; do not deploy |
| GPE_Reception_Queue_Refined_V2.luau | Corrected queue with upright cylindrical posts/bases | **Installed**; Work-reported avatar flow passed; previous queue removed | Original chat attachment; source bytes not imported into vault |
| GPE_WestPickup_Layout_Preview.png | Layout concept adapted from owner's L-counter sketch | Preview supplied, owner intended this direction | Original conversation attachment only |
| GPE_West_Pickup_Curved_Counter_V1.luau | Custom curved L-shaped West Pickup counter | **Prepared only**; no success/install report | Original conversation attachment only |
| PackagePanic_ParcelCafe_Barista_R15.luau | Early scripted R15 café figure | Installed, screenshot rejected as blocky/low quality | Original conversation attachment only, not the approved visual solution |
| Creator Store chair imports | Floor2 café 8 chairs with curved cream upholstery and bronze legs | Work-reported replaced primitive chairs; imported scripts removed | Exact asset IDs unrecorded |
| House Creator Store import | Large suburban house asset **104309576924248** | Reported used for five homes in Mailbox Meadow | Creator Store asset ID; imported fan scripts deliberately disabled |

**Note:** Earlier assistant messages linked chat sandbox filenames. A named file here is a historical reference, **not** a verified path, SHA or permission to copy binary assets. Before reuse, obtain the real file/Roblox asset.

## Higgsfield 3D barista mesh
- Generation platform: Higgsfield / Tripo text-to-3D; model **tripo_3d**.
- Generation job **c79e4c5e-30c7-4f24-9d3e-d75c7ffcdea5** (created Nov 10, 2026). The service reported **completed GLB**; smooth stylized semi-realistic male with cream shirt, dark trousers, teal apron and short dark hair. Textured and PBR requested, geometry quality detailed.
- **12.5 Higgsfield credits** were actually consumed before the owner had explicitly approved spending, which they objected to. That is a retrospective error and a **current binding workflow safeguard**: quote and get owner approval before new paid generations, rigs, or animations.
- The **source GLB was unrigged geometry**. A **separate Roblox Avatar Setup R15 rig now exists in the private test place**, but it is not yet an approved visually polished player avatar. Converting Tripo-generated clothing-baked geometry to a truly modular avatar may be harder than starting from a known-compatible base.
- The owner floated using the existing barista as a **temporary main player-character model**. Functional R15 conversion is now proven by Work's test; owner-reported T-Rex-like jump remains a visual-quality blocker. The earlier café Part-based avatar and this Higgsfield 3D mesh are different assets.
- **First Work test result (2026-11-12):** In an **unsaved separate Studio place**, Roblox Avatar Setup → Development Avatar → Body failed with `importFromAvatarAutoSetupJobAsync: HTTP error Timedout status 200` and `Place universe not found`. **No rig or walking/running/jumping/deformation test**. The errors do **not** establish that the GLB itself is incompatible; test environment/service is a plausible cause. Original mesh/main game unchanged; no paid tools used. **Superseded by second test:** The retry in a verified private experience **succeeded**. Work reported functional idle, walk, run and jump, articulation of all 15 joints, upright posture and correct landing. Rig is `Workspace.Barista_R15_Source_autosetup`. Original GLB preserved, main game unchanged and stopped in Edit mode. **Visual skin deformation was not assessed**; owner described the jump as T-Rex-like. Diagnosis (animation pose vs joints/skinning) is next; no re-generation needed.

## Future reusable player design
- Desired direction: **one stable, original, correctly rigged base humanoid** with natural rounded proportions. Dress and style through modular clothes/costumes, hair/accessories, skin tone and possibly body variants.
- Prefer Roblox-compatible R15/Avatar Setup, HumanoidDescription and accessories/layered clothing when appropriate; test rig weights, attachment compatibility, collision, animations and frame cost. Some non-R15 custom rigs may work as NPCs but not as full Roblox player avatars without additional setup.
- Neutral base bodies should be suitably covered and compatible with chosen game style.
- Do not assume generating each outfit as a complete clothed mesh will support easy mix-and-match later.
- Future sources to evaluate: Roblox official Avatar resources and templates, Roblox official simple Avatar Editor demo, and properly licensed third-party stylized characters such as Quaternius Universal Base Characters. Verify current terms, file rig structure and game suitability before using; no third-party art was transferred into the vault by this document.

## Reusable engineering lessons
1. **Roblox cylinder orientation:** Cylinder Part length follows its local **X-axis**; an earlier queue script incorrectly used Y sizing and produced sideways posts/bases. V2 corrected this and was Work-tested. Always verify Part orientation in world after applying transforms.
2. **Imported mesh quality:** Avoid claiming an R15 skeleton automatically yields realistic anatomy. Asset style depends on meshes/textures/accessories.
3. **Creator Store imports:** Search and disable/remove unsafe or irrelevant scripts. Keep parts anchored or physics-configured based on intended behavior; do not blindly unanchor entire assemblies.
4. **Physics furniture:** Work reported 12 wheeled chairs were made rigid, pushable, damped and stable. Inspect multiplayer replication and collision performance before generalizing.
5. **Rotated HQ:** Reusing a coordinate table without current building pivot may place scripts on wrong sides. Transform local→world using actual Model CFrame.
6. **Work reports vs proof:** ChatGPT Work avatar/path tests are useful, but screenshots were often blank. Mark their visual claims as unverified until actual owner-supplied captures or direct Studio inspection.

## Rights, costs and security
- Do not copy third-party game models/code/animations without license/permission; prefer official templates or properly permitted assets.
- Do not paste proprietary binary models into GitHub just to have a vault entry. Document provenance and source ID instead.
- No new Higgsfield generation of any kind without explicit approval and a cost quote, even if a design sounds promising.
- Keep actual source assets in the game source/asset library when authorized and clearly name their import IDs and current version.

## Motion stack and repository research — 2026-11-12 (research, no library installed yet)
Owner preference: use **well-established/reviewed** ready-made character animation and relevant code first; do not write custom locomotion prematurely. The already successful R15 prototype is `Workspace.Barista_R15_Source_autosetup` in a separate **private** Roblox test experience, with unnatural T-Rex-like jump reported by owner. Preserve original/main game. No new Higgsfield spending.

### Roblox runtime / retargeting (official)
- [Roblox Animation Graph Editor](https://create.roblox.com/docs/animation/graph-editor) and [official JumpFallLandRunExample](https://create.roblox.com/docs/animation/graph-editor-state-machine): state machine + blending, fully released July 2026. Supported, maintainable animation controller for R15; NOT a premium source-motion library. Import/drive clips via graph and supported Animate script.
- [Adaptive Animation](https://create.roblox.com/docs/characters/adaptive-animation): maps 15 standard joints and can edit a T-pose in Studio; potential to correct misassigned bones/retargeting **without Blender**. It does not repair malformed vertex weights by switching animation packs.
- [Roblox Animation Editor FBX import](https://create.roblox.com/docs/avatar/animation-packs): import animation clips from FBX; external rigs may require retargeting for correct use on R15.

### Well-researched GitHub candidates (checked 2026-11-12)
| Project | GitHub stars | License | Suitability |
|---|---:|---|---|
| [Cautioned/Blender-Animations-Plugin (RBXMonkey)](https://github.com/Cautioned/Blender-Animations-Plugin) | 118 | GPL-3.0 | **Best relevant Blender↔Roblox animation bridge**. Roblox [Creator Store listing](https://create.roblox.com/store/asset/16708835782/Blender-Animations-ultimate-edition-beta) reports **93% positive from approximately 2K votes and 244 written reviews**. v3.3 release claims RBXM/RBXL and skinning import; actual success on barista not tested. Newest repo push Nov 6 2026. |
| [Roblox/roblox-blender-plugin](https://github.com/Roblox/roblox-blender-plugin) | 258 | MIT | Official Blender asset uploader, **not** a retargeting framework. |
| [easy-games/chickynoid](https://github.com/easy-games/chickynoid) | 266 | MIT | Heavy, non-drop-in **replacement for Humanoid physics/networking**, not a motion-quality fix. Its README reports no physics object interaction; clashes with parcels/chairs; last push May 2024. Do not install just for animation. |
| [squall01337/mixamo-llm-mocap](https://github.com/squall01337/mixamo-llm-mocap) | 439 | Core code MIT, third-party constraints | Powerful video→Mixamo mocap, but requires Blender 5.1+, ~8 GB VRAM, large models/dependencies. **Overkill** for stock locomotion. |
| [Zyn-ic/AnimateService](https://github.com/Zyn-ic/AnimateService) | 0 | MIT | Combat-animation dispatcher, not a vetted high-review third-person controller; not preferred. |
Repo stars are point-in-time popularity indicators, not proof of actual gameplay quality. 2026 Creator Store reviews independently support RBXMonkey's practical use.

### Proven external animation libraries
- [Adobe Mixamo](https://www.mixamo.com/) offers motion clips and humanoid rig animations **free and royalty-free for commercial games** per [Adobe FAQ](https://helpx.adobe.com/creative-cloud/faq/mixamo-faq.html). Importing Mixamo FBX skeleton clips onto R15 is not necessarily direct; retarget when needed.
- [Quaternius Universal Animation Library](https://quaternius.itch.io/universal-animation-library): **120+ humanoid clips**, eight-direction locomotion and additional moves; **4.9/5 rating from 129 reviews** on its itch page as inspected. Its publisher now has a [Quaternius Asset License (updated 2026-08-28)](https://quaternius.com/license.html) allowing commercial games but restricting redistribution of assets as assets; older pack pages may still show CC0. Verify license packaged with download. Not natively R15, may need animation retargeting.
- Do not copy animations from random unlicensed GitHub repositories.

### Blender access without installation on owner's PC
1. Try **Roblox Studio first** with official graph, compatible clips, and Adaptive Animation joint/T-pose controls. Adjust a **duplicate** in private test place; this works without Blender.
2. If deformation shows broken vertex weights or bone placement, Blender may be necessary. It can run **on a friend's PC**. Assistant can prepare deterministic `bpy` scripts and give precise instructions; friend/user executes locally and returns exported files/screenshots for iterative corrections. Assistant **cannot directly control the friend's PC from this chat**, and the cloud Blender interface currently available does not offer a verified path to import this owned GLB/rig (catalog-only imports); do not claim direct editing.
3. RBXMonkey's latest release reports import of Roblox `.rbxm` rig with skinning, potentially allowing the auto-rigged test character to be transferred to Blender. Must verify exporter/importer in a test; Roblox/Blender plugin live sync generally expects local connectivity, so use file transfer rather than assuming two remote PCs can sync.
4. After any external correction, export rig/animation in a Roblox-compatible representation, import it back into private Studio, check that R15 playback and skinning work; only integrate to main game after owner acceptance.
5. Replacing a bad animation clip can fix pose timing, **not** an actual incorrect joint mapping/skin-weight defect.

**Recommended direction, not yet an installed dependency:** preserve functional R15 barista, **use existing Roblox Animation Graph reference and prebuilt high-quality motion clips**; optionally use RBXMonkey on friend's Blender PC only if Studio cannot retarget motion acceptably or skinning correction is needed. No custom movement engine or paid Higgsfield action.

## Animation import experiment — 2026-11-12

**2026-11-12 Work report:** Duplicated working R15 rig into `Workspace.Barista_MotionPrototype` in the private test experience; source rig preserved. Work reviewed Roblox Animation Graph reference and Quaternius free FBX pack, but its background Studio connection **cannot operate Animation Editor FBX clip-import or skeleton-retargeting controls**. Thus **no external clips, graph, or visual movement test** were installed/completed. This is a tool-control blocker, not proof the rig needs Blender. **Suggested low-friction next experiment (not executed):** load officially published Roblox **Rthro** R15 animations via `Animator:LoadAnimation` on the duplicate in Play mode, starting with jump `2510197830`, walk `2510202577`, run `2510198475`, fall `2510195892`; compare visually. IDs verified against https://create.roblox.com/docs/animation/using. This tests native R15 motions without GUI FBX importing or custom character controllers; no guarantee the pack resolves the T-Rex deformation. Do not alter original rig or main game; do not spend Higgsfield credits.

## Native Rthro R15 clip test — 2026-11-12

**2026-11-12 owner-supplied Work test:** All four Roblox-owned Rthro R15 animations (walk `2510202577`, run `2510198475`, jump `2510197830`, fall `2510195892`) loaded and animated joints on `Workspace.Barista_MotionPrototype`. Walk/run moved the rig and jump rose/landed. Inspected sampled poses showed **limbs remained attached**, but **arms were noticeably behind torso in walking/running** and **hands strongly forward in jumping/falling**. Full-frame deformation/visual quality not established; **no diagnosis yet** of whether source clip styling or rig retargeting/T-pose. Original `Workspace.Barista_R15_Source_autosetup` and main game unchanged; Work stopped in Edit mode. **Next bounded diagnostic (proposal):** apply the *same* Rthro clips to a stock Roblox R15 dummy alongside the duplicate in the private experience, compare key poses from matching front and side views, report differences without editing bones or animation assets. No need to assume Blender yet.

## New corrected R15 rig — functional success; visual review pending (2026-11-12)

**2026-11-12 corrected R15 Work milestone:** `Workspace.Barista_FrontCorrected_autosetup` was generated in private test place on one attempt. Face attachment points world −Z; shoulder sides follow standard R15. Walk, run, jump and landing passed functional tests. Shoulder transform difference vs standard R15 fell from ~54° to **6.96–7.23°**, elbow from ~32–88° to **3.98–11.55°** at matched animation moments. **Visual animation/mesh quality has not been verified.** Studio logged permission errors for two asset hashes; their relation to the rig is unknown. Original models and Package Panic main game untouched. Owner should inspect live motion in Studio, as Work screenshots were blank, before any integration or Blender work.

## Playable StarterCharacter test — 2026-11-12
**2026-11-12 Work-reported playable barista checkpoint:** In the PRIVATE test place, copied `Workspace.Barista_FrontCorrected_autosetup` into `StarterPlayer` as `StarterCharacter`. Copy has `Humanoid`, `HumanoidRootPart`, **15 R15 joints**, and runtime animation script. Player actually **spawned as the barista**, not generic avatar; walk, run, jump and landing passed playtest. Original corrected rig preserved; Studio stopped in Edit mode; **main Package Panic game unchanged**. **IMPORTANT: StarterCharacter is an UNSAVED/UNPUBLISHED Studio edit**; save (or publish to existing PRIVATE test experience with owner's authorization) before closing, do not claim retained until confirmed. **Visual naturalness/mesh deformation not yet owner-approved**, and two earlier asset-hash permission errors have no known relation to rig. Next action: preserve test place edits, then owner visually review motion; no main-game integration yet.

## Saved playable test-place checkpoint — 2026-11-12
**2026-11-12 private test-place save (Work report):** Saved **Package Panic — Barista R15 Test** to Roblox as **version 15**. Verified `StarterPlayer.StarterCharacter` exists with corrected R15 rig and **enabled animation script**. The test experience remains **private**; no public release. Earlier functional player tests passed (barista spawn, walk, run, jump, land). The original rigs and main Package Panic game remain untouched. **Still open:** owner visual approval of arm swing, jumping and fine mesh deformation, plus relevance of two earlier asset-hash permission errors. **Next:** owner manually playtest and visually inspect the saved private version; do not duplicate setup, resave or promote the barista to the main game without a new need/approval.

## Desired final locomotion vs temporary Rthro clips (2026-11-12)
**2026-11-12 owner clarification — intended animation style:** The native Roblox **Rthro walk/run/jump/fall clips were only temporary rigging/compatibility tests**, NOT the desired final locomotion. Owner reiterates preference for natural/polished **third-party animations**, previously researched **Quaternius Universal Animation Library** (120+ clips), linked through Roblox **Animation Graph** for blends/transitions; **Cautioned/Blender-Animations-Plugin (RBXMonkey)** is a potential bridge if required, NOT itself the motion pack. No Quaternius clips imported or retargeted yet; past background Studio connection could not operate GUI FBX import/retargeting. **Next practical action:** Work check whether actual Quaternius clips can be obtained and imported/retargeted in its accessible workflow. If yes, test only on a copy in the saved PRIVATE barista test experience v15; if GUI blocked, report the **single precise user-side/Blender step**, not substitute Rthro clips. Preserve all current rigs, private checkpoint, main game; no paid tool use. No specific individual Quaternius clip has been approved yet.
