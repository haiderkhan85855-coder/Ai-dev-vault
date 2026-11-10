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
    V --> D["Integrate and polish original tube visuals and input"]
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
**Independent source verification is next; the owner reported all five manual gameplay checks passing.** Shared puzzle rules and test results are reported by the developer, not independently inspected here. The diagram is a plan, not proof of completion.

| Phase | Intended outcome | State/evidence |
|---|---|---|
| Current-project audit | Check source tree, commit, implementation, tests | Not verified |
| Architecture and decisions | Confirm approved scope and constraints | Documented plans; source unverified |
| Shared puzzle rules | `puzzle_rules.gd` integrated; reported edge-case checks and BFS minima 3, 7, 10, 11, 14 | Reported automated checks and owner-confirmed manual gameplay checks; independent source inspection pending |
| Level system | Deterministic level generation and solver validation | Further source verification still needed |
| Visuals and input | Original tube assets, pouring animation and input | Planned verification |
| Quality | UX, progression, performance, regression checks | Planned verification |
| Monetization | Optional rewarded help without blocking core play | Planned; not approved as implemented |
| Release | Mobile build and QA | Future; owner approval required |

## Handoff and dependencies
- Read [MASTER.md](MASTER.md), [DECISIONS.md](DECISIONS.md) and [ROADMAP.md](ROADMAP.md) first.
- Source code and implementation have **not** been independently checked in this vault session.
- **Next action:** inspect shared rules, the three refactored consumers and test evidence when source is accessible; manual gameplay checks were owner-confirmed passing.
- After confirmed decisions or verification, synchronize this blueprint and the existing living documents; preserve only the newest active owner decisions.
