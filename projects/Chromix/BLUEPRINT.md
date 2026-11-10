# Chromix — Living Visual Blueprint

**Status:** Provisional planning map; **NOT** a verified inspection of the Godot source code.  
**Last reviewed:** 2026-11-10, including a new developer-reported implementation/test summary; local source not independently inspected.  
**Source snapshot:** Not independently audited.  
**Purpose:** Guide development and ensure future AI chats can visualize the planned journey without assuming completion.

## Visual roadmap
```mermaid
flowchart TD
    A["Review current Godot project and existing research"] --> B["Verify scope, core architecture and decisions"]
    B --> C["Shared puzzle rules and reported solver checks"]
    C --> V["Independently verify source and interactive behavior"]
    V --> D["Premium glass alignment reported fixed"]
    D --> W["Premium 2D water surfaces and pouring"]
    W --> U["Polish five existing levels and game screens"]
    D --> E["Test progression, UX and mobile performance"]
    E --> F{"Core experience verified?"}
    F -- No --> G["Debug and improve"]
    G --> E
    F -- Yes --> H["Evaluate optional rewarded-ad help"]
    H --> I["Release preparation and QA"]
    I --> J["Launch only when owner approves"]
    J --> K["Maintain and improve"]
```

## Working phase
**Premium 2D water rendering is the next implementation step.** The owner reported all five manual gameplay checks passing, and the developer now reports successful premium-glass positioning. Shared puzzle rules and test results are reported by the developer, not independently inspected here. The diagram is a plan, not proof of completion.

| Phase | Intended outcome | State/evidence |
|---|---|---|
| Current-project audit | Check source tree, commit, implementation, tests | Not verified |
| Architecture and decisions | Confirm approved scope and constraints | Documented plans; source unverified |
| Shared puzzle rules | `puzzle_rules.gd` integrated; reported edge-case checks and BFS minima 3, 7, 10, 11, 14 | Reported automated checks and owner-confirmed manual gameplay checks; independent source inspection pending |
| Level system | Deterministic level generation and solver validation | Further source verification still needed |
| Glass rendering | New PNG aligned; cavity constants adjusted to fit rounded inner bottom | Developer reports no leaks and passing scene/5 tests; independent source inspection pending |
| Water and pouring | Premium 2D meniscus, gloss, liquid clipping and motion | Next implementation; retain discrete puzzle rules |
| UI/screens | Five-level polish, menus, settings, pause, win and progression | Planned after water visuals |
| Quality | UX, progression, performance, regression checks | Planned verification |
| Monetization | Optional rewarded help without blocking core play | Planned; not approved as implemented |
| Release | Mobile build and QA | Future; owner approval required |

**2026-11-10 boundary correction (developer-reported, not independently inspected):** In `scripts/tube_view.gd`, only `CAVITY_BOTTOM` changed `1192.0` → `1254.0` and `CAVITY_CURVE_HEIGHT` changed `160.0` → `173.0`. Developer reports water now follows inner rounded glass bottom with no leaks; gameplay scene exit `0`, all five level tests `3, 7, 10, 11, 14`, no script/compile/asset path errors, ANGLE Compatibility renderer successful, preexisting Windows certificate-store warning only.

## Handoff and dependencies
- Read [MASTER.md](MASTER.md), [DECISIONS.md](DECISIONS.md) and [ROADMAP.md](ROADMAP.md) first.
- Source code and implementation have **not** been independently checked in this vault session.
- **Next action:** make one focused `tube_view.gd` water-visual improvement while preserving existing game logic and test all five levels; source-code verification of prior reports remains open.
- After confirmed decisions or verification, synchronize this blueprint and the existing living documents; preserve only the newest active owner decisions.
