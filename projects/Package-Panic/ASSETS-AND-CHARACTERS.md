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

## Read-only movement/animation resource research — 2026-11-12 (not selected or integrated)
- **Priority official candidate:** [Roblox Animation Graph Editor](https://create.roblox.com/docs/animation/graph-editor) with [state-machine examples](https://create.roblox.com/docs/animation/graph-editor-state-machine), including `JumpFallLandRunExample` in Roblox's official reference place. Offers premade idle/run blending, fall/land transitions and clip graphs, but does not supply a complete high-end animation pack or repair broken mesh skin weights.
- **Rig compatibility reference:** [Roblox Adaptive Animation](https://create.roblox.com/docs/characters/adaptive-animation) explains standardized 15 joint mapping, T-pose alignment and retargeting custom rig motions. Investigate here when a T-Rex-looking pose persists across different animation clips.
- **Fast stock baseline:** [Roblox Avatar Settings](https://create.roblox.com/docs/studio/avatar-settings) can force Standard R15 animations and override specific clips. Compare stock jump on the auto-setup rig and default R15 dummy before replacing movement scripts.
- **Optional new physics framework:** [Roblox Character Controller Library](https://create.roblox.com/docs/characters/character-controller-library) is opt-in; it addresses physics/abilities, not skin deformation. Assess only if the game specifically needs different physical movement.
- **Third-party candidates, not installed:** [Zyn-ic/AnimateService](https://github.com/Zyn-ic/AnimateService) is MIT but primarily designed for combat animation dispatch; [hildlabs/openrig-studio](https://github.com/hildlabs/openrig-studio) is MIT animation authoring (not a plug-and-play controller); [alexkkork/place1-movement-system](https://github.com/alexkkork/place1-movement-system) is MIT but first-person parkour, not an obvious third-person delivery-game fit. No independent runtime/quality audit. Other repos may lack explicit redistribution licenses; do not copy without verifying them.
- **Current recommendation, not yet user-approved implementation:** keep functional `Workspace.Barista_R15_Source_autosetup`, test a **duplicate** against official Standard R15 clips / graph reference in existing private test experience, inspect whether the odd jump is caused by clips versus retargeting/skinning, and preserve original plus main game. This is integration testing, not developing a new controller. **No Higgsfield credit spending**.
