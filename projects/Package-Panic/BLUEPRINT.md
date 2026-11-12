# Package Panic — Living Visual Blueprint

**Snapshot:** 2026-11-12. **Source:** owner + ChatGPT Work reports and occasional owner screenshots; no direct Roblox place/source audit in this chat.
**Goal:** a visually polished original Roblox delivery/racing island with playable parcels, districts, accessible buildings and a reusable character system.
**Current phase:** major world/building shell exists; furnishing and 3D playable-character feasibility testing in progress.
**Next action:** further rotation numerically maps prior +X toward −Z, but **blank Studio capture blocks visual verification**. Numeric world-transform check then a single Development Avatar auto-rig attempt on the corrected copy, followed by numerical R15 motion comparison if successful; visually unverified until owner checks. No new rig yet.
**Acceptance rule:** only call a phase verified complete if appropriate evidence exists (working source/build, valid avatar/gameplay test, and visual check when relevant).

## Visual roadmap
```mermaid
flowchart TD
    A["Island V3 and district foundations: reported built"] --> B["Grand Parcel Exchange structural shell: reported built"]
    A --> M["Mailbox Meadow / Grand Arena: reported built"]
    B --> C["Public HQ interiors: reception reported; pickup/dropoff/sorting not done"]
    B --> U["Upper HQ rooms: furnished per Work; visual QA ongoing"]
    B --> T["Detached tower: temporary, switchback stairs only to Floor 3"]
    C --> P["Functional parcel-handling locations and routes"]
    P --> G["Core delivery / racing gameplay prototype: future"]
    G --> QA{"Gameplay and performance pass?"}
    QA -- "No" --> FIX["Iterate safely against measured failures"]
    FIX --> QA
    QA -- "Yes" --> REL["Release prep and owner approval"]
    M --> G
    R["Existing barista GLB: completed mesh"] --> V["Private-place R15 Auto Setup succeeded"]
    V --> JUMP["Functional idle/walk/run/jump passed; T-Rex-like jump visual issue"]
    JUMP --> FBX["Quaternius FBX import blocked by background Studio GUI"]
    FBX --> TEST["Four Rthro clips loaded; limbs attached; awkward arm poses"]
    TEST --> COMP["Walk/run comparison: stock arms normal; barista hands behind back"]
    COMP --> MEASURE["Shoulders reversed in torso-local X vs stock R15"]
    MEASURE --> FACE["Arms labelled correctly; visual face +Z vs rig forward -Z"]
    FACE --> UI["FrontAlignment_Input copied; GUI manual alignment blocked"]
    UI --> SIDE["180° source rotation made FrontCorrected face world +X"]
    SIDE --> BLANK["Additional rotation numerically maps +X to -Z; Studio screenshots blank"]
    BLANK --> FIXJ["Check numeric transform; one auto-rig attempt on copy; inspect motions"]
    FIXJ --> D{"Natural motion acceptable?"}
    D -- "Yes" --> TEMP["Temporary player-character prototype"]
    D -- "No" --> ALT["Targeted animation or skinning correction"]
    ALT --> FIXJ
    TEMP --> G
    T --> L["Permanent tower site approval"]
    L --> TOP["Tower terrain/access and upper ascent"]
    TOP --> G
```

## Phase and dependency tracker
| Milestone | State | Evidence / remaining check |
|---|---|---|
| V3 terrain/district boundary | Reported built | Owner/Work conversation, no live scene audit |
| Meadow Arena architecture + residential core | Reported built | Prior screenshots/owner descriptions; unfinished district |
| HQ shell/floors/roofs/atrium and façade | Reported built, repeatedly tested | Work avatar geometry passes and owner screenshots; visual defects were corrected iteratively |
| HQ upper shared room finishes | Work-reported installed | Some shared slabs deliberately not painted due room overlap |
| HQ upper room furnishings | Work-reported installed | Some owner screenshots; 12 pushable chairs reported avatar-tested |
| HQ reception | Work-reported installed/tested | V2 queue passed geometry and avatar tests, final owner image still desired |
| HQ West Pickup curved counter | Approved concept/file prepared, **not reported installed** | Measured, script V1 untested |
| HQ East Drop-off and sorting fixtures | Not yet implemented | Require measured design and parcel circulation plan |
| Tower detached and main façade repaired | Work-reported complete | 516 parts moved, former HQ connection repaired |
| Tower permanent location/access | Undecided | Do not terrain-fix or extend until site approved |
| 3D GLB source model | Generated | Higgsfield generation artifact exists, no rig |
| Playable barista prototype | **R15 rig functional; four native Rthro clips play on duplicate** | Walk/run/jump/fall joints animate and limbs remain attached in sampled poses; arms behind during locomotion, hands strongly forward while airborne. Visual quality over full timeline unverified; FBX UI unavailable |
| Modular character customization | Concept approved direction only | Needs asset rigging, clothing tests, and game spec |
| Parcel game mechanics, QA, release | Not documented as implemented | Begin after owner confirms gameplay scope and architecture |

## Current constraints
- **Game/world editing is not the same as vault-document maintenance.** Do not edit Roblox code/assets or other repositories without a scoped instruction.
- Avoid using cheap primitives where detailed furniture/characters are expected.
- Use building-local axes for HQ scripts; honor circulation and protected shared geometry.
- Preserve separately moved clock tower and trimmed foundation geometry.
- Preserve V1/V2 islands and existing approved V3 work.
- No Higgsfield credit spending without explicit approval and quoted cost.
- Design and verify in bounded tasks; an assistant's reports alone do not prove visual quality.

## Last evidence-backed checkpoint
Owner reports West Pickup/Returns surveyed and L-counter Luau V1 prepared (no install report). The original Higgsfield Tripo GLB was subsequently auto-rigged in a private test experience as `Workspace.Barista_R15_Source_autosetup`. Work reports idle/walk/run/jump and 15 joints functionally passed, but owner reports T-Rex-looking jump and visual deformation is unverified. Main game's source/place IDs remain unknown.

## Immediate next action
**Walk/run comparison completed:** barista-specific hands-behind-back pose, stock R15 arms closer to normal. New read-only inspection found barista left/right shoulders at torso X +0.196/−0.188 vs stock −0.999/+0.999. Follow-up confirmed anatomically labelled arms are correct, but the face points local +Z, opposite torso/root forward −Z. Work cannot operate Adaptive Animation GUI. Work copied unrigged source as `Workspace.Barista_FrontAlignment_Input`; **manual alignment failed because background tool needs world −Z and cannot use GUI**. Work created `Workspace.Barista_FrontCorrected` and rotated 180°; the visible face pointed **approximately +X**, exposing a mistaken original orientation assumption. Further rotation mathematically maps the previously seen +X-facing model to −Z, but **blank captures make visual confirmation unavailable**. Next proposed numeric validation followed by **one** auto-rig on copied model, no rig/test yet. Do not blindly mirror offsets. Jump/fall and fine mesh deformation are **not visually verified**. Preserve original and main game, no paid tools.

## Related
[MASTER](MASTER.md) · [DECISIONS](DECISIONS.md) · [ROADMAP](ROADMAP.md) · [WORKSPACE](WORKSPACE.md) · [GEOMETRY](GEOMETRY.md) · [HQ build details](GRAND-PARCEL-EXCHANGE.md) · [Assets/characters](ASSETS-AND-CHARACTERS.md).
